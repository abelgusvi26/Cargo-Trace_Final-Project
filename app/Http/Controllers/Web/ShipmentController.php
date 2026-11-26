<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreShipmentRequest;
use App\Http\Requests\UpdateShipmentRequest;
use App\Models\Carrier;
use App\Models\Location;
use App\Models\Shipment;
use App\Models\User;
use App\Services\ShipmentService;
use App\Services\WeatherGeocodingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ShipmentController extends Controller
{
    public function __construct(
        protected ShipmentService $shipmentService,
        protected WeatherGeocodingService $weatherService
    ) {}

    public function index(Request $request): View
    {
        $user = $request->user();

        $query = Shipment::query()
            ->accessibleBy($user)
            ->with(['carrier', 'origin', 'destination', 'customer', 'currentLocation'])
            ->filter($request->only([
                'search', 'status', 'carrier_id', 'origin_id', 'destination_id',
                'delay_status', 'from_date', 'to_date'
            ]));

        $sortBy = $request->get('sort_by', 'created_at');
        $sortDir = $request->get('sort_dir', 'desc');
        $allowedSorts = ['created_at', 'expected_departure', 'expected_arrival', 'current_status', 'shipment_number'];

        if (in_array($sortBy, $allowedSorts, true)) {
            $query->orderBy($sortBy, $sortDir === 'asc' ? 'asc' : 'desc');
        } else {
            $query->latest();
        }

        $shipments = $query->paginate(12)->withQueryString();

        $carriers = Carrier::where('is_active', true)->orderBy('name')->get();
        $locations = Location::orderBy('name')->get();

        return view('shipments.index', compact('shipments', 'carriers', 'locations'));
    }

    /**
     * Export shipments report to CSV.
     */
    public function exportCsv(Request $request): StreamedResponse
    {
        $user = $request->user();
        $shipments = Shipment::query()
            ->accessibleBy($user)
            ->with(['customer', 'carrier', 'origin', 'destination'])
            ->latest('created_at')
            ->get();

        $headers = [
            'Content-Type' => 'text/csv; charset=utf-8',
            'Content-Disposition' => 'attachment; filename="cargotrace_shipments_' . date('Ymd_His') . '.csv"',
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0',
        ];

        return response()->stream(function () use ($shipments) {
            $handle = fopen('php://output', 'w');
            // UTF-8 BOM for proper Excel rendering
            fprintf($handle, chr(0xEF).chr(0xBB).chr(0xBF));

            fputcsv($handle, [
                'No Resi', 'Mode Jalur', 'Status', 'Customer', 'Carrier',
                'Hub Asal', 'Hub Tujuan', 'Total Bobot (kg)', 'Total Ongkir (IDR)',
                'Status Pembayaran', 'Metode Bayar', 'Status Cuaca', 'Tanggal Dibuat'
            ]);

            foreach ($shipments as $s) {
                fputcsv($handle, [
                    $s->shipment_number,
                    $s->transport_mode,
                    $s->current_status,
                    $s->customer->name ?? '-',
                    $s->carrier->name ?? '-',
                    $s->origin->name ?? '-',
                    $s->destination->name ?? '-',
                    $s->weight,
                    $s->total_cost,
                    $s->payment_status,
                    $s->payment_method ?? '-',
                    $s->weather_safety_status,
                    $s->created_at->format('Y-m-d H:i:s'),
                ]);
            }
            fclose($handle);
        }, 200, $headers);
    }

    public function create(Request $request): View
    {
        $this->authorize('create', Shipment::class);

        $carriers = Carrier::where('is_active', true)->orderBy('name')->get();
        $locations = Location::orderBy('name')->get();
        $customers = User::where('role', 'customer')->orderBy('name')->get();

        return view('shipments.create', compact('carriers', 'locations', 'customers'));
    }

    public function store(StoreShipmentRequest $request): RedirectResponse
    {
        $shipment = $this->shipmentService->createShipment(
            $request->validated(),
            $request->user(),
            $request->input('items', [])
        );

        return redirect()->route('shipments.show', $shipment->id)
            ->with('success', "Pengiriman {$shipment->shipment_number} berhasil didaftarkan dan masuk ke sistem pelacakan.");
    }

    public function show(Request $request, string $id): View
    {
        $shipment = Shipment::with([
            'customer', 'carrier', 'origin', 'destination', 'currentLocation',
            'items', 'trackingEvents.location', 'trackingEvents.creator',
            'exceptions.creator', 'exceptions.resolver'
        ])->findOrFail($id);

        $this->authorize('view', $shipment);

        $mapWaypoints = $shipment->getMapWaypoints();

        // Get weather for current location / hub (Slide 9)
        $currentLat = $shipment->current_latitude ?? ($shipment->origin ? $shipment->origin->latitude : null);
        $currentLng = $shipment->current_longitude ?? ($shipment->origin ? $shipment->origin->longitude : null);
        $weatherData = null;
        if ($currentLat && $currentLng) {
            $weatherData = $this->weatherService->getWeather((float)$currentLat, (float)$currentLng);
        }

        $weatherSafety = $this->weatherService->evaluateTravelSafety(
            $weatherData ?? ['condition' => 'Clear', 'windspeed_kmh' => 12, 'temperature_c' => 28],
            $shipment->transport_mode ?? 'SEA'
        );

        $allowedTransitions = config("cargotrace.allowed_transitions.{$shipment->current_status}", []);
        $locations = Location::orderBy('name')->get();

        return view('shipments.show', compact('shipment', 'mapWaypoints', 'weatherData', 'weatherSafety', 'allowedTransitions', 'locations'));
    }

    /**
     * Print official waybill / surat jalan for shipment.
     */
    public function printWaybill(Request $request, string $id): View
    {
        $shipment = Shipment::with([
            'customer', 'carrier', 'origin', 'destination', 'currentLocation',
            'items', 'trackingEvents'
        ])->findOrFail($id);

        $this->authorize('view', $shipment);

        return view('shipments.print', compact('shipment'));
    }

    /**
     * Update weather safety status (Hold / Proceed).
     */
    public function updateWeatherStatus(Request $request, string $id): RedirectResponse
    {
        $shipment = Shipment::findOrFail($id);
        $this->authorize('update', $shipment);

        $status = $request->input('weather_safety_status');
        if (in_array($status, ['CLEAR_TO_PROCEED', 'WEATHER_HOLD'], true)) {
            $shipment->update([
                'weather_safety_status' => $status,
                'weather_note' => $request->input('weather_note') ?? ($status === 'WEATHER_HOLD' 
                    ? 'Peringatan cuaca ekstrem: perjalanan ditunda sementara (weather hold).' 
                    : 'Kondisi cuaca aman: perjalanan dilanjutkan.'),
            ]);
        }

        return back()->with('success', 'Status keselamatan cuaca perjalanan berhasil diperbarui.');
    }

    public function edit(string $id): View
    {
        $shipment = Shipment::with('items')->findOrFail($id);
        $this->authorize('update', $shipment);

        $carriers = Carrier::where('is_active', true)->orderBy('name')->get();
        $locations = Location::orderBy('name')->get();
        $customers = User::where('role', 'customer')->orderBy('name')->get();

        return view('shipments.edit', compact('shipment', 'carriers', 'locations', 'customers'));
    }

    public function update(UpdateShipmentRequest $request, string $id): RedirectResponse
    {
        $shipment = Shipment::findOrFail($id);
        $this->authorize('update', $shipment);

        $this->shipmentService->updateShipment($shipment, $request->validated(), $request->user());

        return redirect()->route('shipments.show', $shipment->id)
            ->with('success', 'Shipment updated successfully.');
    }

    public function transitionStatus(Request $request, string $id): RedirectResponse
    {
        $shipment = Shipment::findOrFail($id);
        $this->authorize('update', $shipment);

        $validated = $request->validate([
            'status' => ['required', 'string'],
            'location_id' => ['nullable', 'exists:locations,id'],
            'location_name' => ['nullable', 'string', 'max:191'],
            'description' => ['nullable', 'string', 'max:1000'],
            'estimated_arrival' => ['nullable', 'date'],
        ]);

        if (!empty($validated['location_id']) && empty($validated['location_name'])) {
            $loc = Location::find($validated['location_id']);
            if ($loc) {
                $validated['location_name'] = $loc->name;
                $validated['latitude'] = $loc->latitude;
                $validated['longitude'] = $loc->longitude;
            }
        }

        $this->shipmentService->transitionStatus(
            $shipment,
            $validated['status'],
            $validated,
            $request->user()
        );

        return redirect()->route('shipments.show', $shipment->id)
            ->with('success', "Shipment status transitioned to {$validated['status']}.");
    }

    public function destroy(Request $request, string $id): RedirectResponse
    {
        $shipment = Shipment::findOrFail($id);
        $this->authorize('delete', $shipment);

        $this->shipmentService->deleteShipment($shipment, $request->user());

        return redirect()->route('shipments.index')
            ->with('success', "Shipment {$shipment->shipment_number} deleted successfully.");
    }

    /**
     * Process customer payment for shipment and connect directly to operator.
     */
    public function processPayment(Request $request, string $id): RedirectResponse
    {
        $shipment = Shipment::findOrFail($id);
        $user = $request->user();

        // Customer can only pay their own shipments; staff can process any
        if ($user->isCustomer() && (int) $shipment->customer_id !== (int) $user->id) {
            abort(403, 'Anda tidak memiliki hak akses untuk membayar pengiriman ini.');
        }

        $validated = $request->validate([
            'payment_method' => ['required', 'string', 'in:QRIS,VA_BCA,VA_MANDIRI,VA_BRI,CREDIT_CARD'],
        ]);

        $this->shipmentService->processPayment($shipment, $validated['payment_method'], $user);

        return redirect()->route('shipments.show', $shipment->id)
            ->with('success', 'Pembayaran sebesar ' . $shipment->formatted_total_cost . ' berhasil dikonfirmasi! Pesanan Anda telah terhubung langsung ke Operator Logistik untuk persiapan keberangkatan.');
    }
}
