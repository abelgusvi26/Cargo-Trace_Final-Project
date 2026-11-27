<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreShipmentExceptionRequest;
use App\Http\Requests\UpdateShipmentExceptionRequest;
use App\Models\Shipment;
use App\Models\ShipmentException;
use App\Services\ExceptionService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ExceptionController extends Controller
{
    public function __construct(
        protected ExceptionService $exceptionService
    ) {}

    public function index(Request $request): View
    {
        $user = $request->user();

        $query = ShipmentException::with(['shipment.carrier', 'shipment.customer', 'creator', 'resolver']);

        if ($user->isCustomer()) {
            $query->whereHas('shipment', function ($q) use ($user) {
                $q->where('customer_id', $user->id);
            });
        } elseif ($user->isRegionalOperator()) {
            $query->whereHas('shipment', function ($q) use ($user) {
                $q->accessibleBy($user);
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('type')) {
            $query->where('exception_type', $request->type);
        }

        if ($request->filled('severity')) {
            $query->where('severity', $request->severity);
        }

        $exceptions = $query->latest('detected_at')->paginate(15)->withQueryString();
        $exceptionTypes = config('cargotrace.exception_types', []);
        $severities = config('cargotrace.exception_severities', []);
        $statuses = config('cargotrace.exception_statuses', []);

        return view('exceptions.index', compact('exceptions', 'exceptionTypes', 'severities', 'statuses'));
    }

    public function store(StoreShipmentExceptionRequest $request, string $shipmentId): RedirectResponse
    {
        $shipment = Shipment::findOrFail($shipmentId);
        $this->authorize('logException', $shipment);

        $this->exceptionService->logException(
            $shipment,
            $request->validated(),
            $request->user()
        );

        return redirect()->route('shipments.show', $shipment->id)
            ->with('warning', 'Operational exception logged and alerted to relevant parties.');
    }

    public function update(UpdateShipmentExceptionRequest $request, string $id): RedirectResponse
    {
        $exception = ShipmentException::findOrFail($id);
        $this->authorize('update', $exception);

        $this->exceptionService->updateExceptionStatus(
            $exception,
            $request->validated(),
            $request->user()
        );

        return back()->with('success', 'Exception status updated successfully.');
    }
}
