<?php

namespace Tests\Feature;

use App\Models\Carrier;
use App\Models\Location;
use App\Models\Shipment;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WebRoutesTest extends TestCase
{
    use RefreshDatabase;

    protected User $operator;
    protected User $customer;
    protected Carrier $carrier;
    protected Location $origin;
    protected Location $destination;
    protected Shipment $shipment;

    protected function setUp(): void
    {
        parent::setUp();

        $this->operator = User::factory()->create(['role' => 'operator']);
        $this->customer = User::factory()->create([
            'role' => 'customer',
            'name' => 'PT Megah Nusantara',
            'company' => 'Megah Corp',
        ]);

        $this->carrier = Carrier::create([
            'name' => 'Maersk Line',
            'code' => 'MAEU',
            'is_active' => true,
        ]);

        $this->origin = Location::create([
            'name' => 'Tanjung Priok Port',
            'code' => 'IDTPP',
            'type' => 'port',
            'city' => 'Jakarta',
            'country' => 'Indonesia',
            'latitude' => -6.1019,
            'longitude' => 106.8837,
        ]);

        $this->destination = Location::create([
            'name' => 'Port of Rotterdam',
            'code' => 'NLRTM',
            'type' => 'port',
            'city' => 'Rotterdam',
            'country' => 'Netherlands',
            'latitude' => 51.9244,
            'longitude' => 4.4777,
        ]);

        $this->shipment = Shipment::create([
            'shipment_number' => 'CT-202611-TEST1',
            'customer_id' => $this->customer->id,
            'carrier_id' => $this->carrier->id,
            'origin_id' => $this->origin->id,
            'destination_id' => $this->destination->id,
            'cargo_type' => 'Industrial Equipment',
            'weight' => 5000,
            'current_status' => 'IN_TRANSIT',
            'expected_departure' => now()->subDays(2),
            'expected_arrival' => now()->addDays(5),
            'delay_threshold_hours' => 6,
        ]);
    }

    public function test_default_locale_is_indonesian(): void
    {
        $response = $this->get('/');
        $this->assertEquals('id', app()->getLocale());
    }

    public function test_guest_can_access_login_and_public_track(): void
    {
        $loginRes = $this->get('/login');
        $loginRes->assertStatus(200);

        $trackRes = $this->get('/track?number=' . $this->shipment->shipment_number);
        $trackRes->assertStatus(200);
        $trackRes->assertSee($this->shipment->shipment_number);
    }

    public function test_operator_can_view_shipment_details_and_centered_globe(): void
    {
        $response = $this->actingAs($this->operator)->get("/shipments/{$this->shipment->id}");
        $response->assertStatus(200);
        $response->assertSee('globe3DContainer');
        $response->assertSee('globeViz');
        $response->assertSee('initLeafletMap');
        $response->assertSee($this->shipment->shipment_number);
    }

    public function test_customer_can_see_order_shipment_button_and_access_create_form(): void
    {
        // 1. Dashboard shows order button
        $dashRes = $this->actingAs($this->customer)->get('/dashboard');
        $dashRes->assertStatus(200);
        $dashRes->assertSee('Pesan Pengiriman Baru');

        // 2. Customer can open /shipments/create form
        $createRes = $this->actingAs($this->customer)->get('/shipments/create');
        $createRes->assertStatus(200);
        $createRes->assertSee($this->customer->name);
    }

    public function test_customer_can_place_new_shipment_order_successfully(): void
    {
        $postData = [
            'carrier_id' => $this->carrier->id,
            'origin_id' => $this->origin->id,
            'destination_id' => $this->destination->id,
            'cargo_type' => 'Consumer Electronics',
            'weight' => 1200.50,
            'expected_departure' => now()->addDays(1)->format('Y-m-d\TH:i'),
            'expected_arrival' => now()->addDays(6)->format('Y-m-d\TH:i'),
            'items' => [
                [
                    'item_name' => 'LED Display Panels',
                    'hs_code' => '8528.52',
                    'quantity' => 100,
                ],
            ],
        ];

        $response = $this->actingAs($this->customer)->post('/shipments', $postData);
        $response->assertRedirect();
        $response->assertSessionHas('success');

        $createdShipment = Shipment::where('customer_id', $this->customer->id)
            ->where('cargo_type', 'Consumer Electronics')
            ->first();

        $this->assertNotNull($createdShipment);
        $this->assertEquals($this->customer->id, $createdShipment->customer_id);
        $this->assertEquals('CREATED', $createdShipment->current_status);
        $this->assertEquals(1, $createdShipment->items()->count());

        // 3. Verify Operator & Admin immediately receive connected notification
        $operatorNotification = $this->operator->notifications()->where('type', 'new_order')->first();
        $this->assertNotNull($operatorNotification);
        $this->assertStringContainsString($createdShipment->shipment_number, $operatorNotification->title);

        // 4. Verify Operator Dashboard immediately shows the new order and alert banner
        $opDash = $this->actingAs($this->operator)->get('/dashboard');
        $opDash->assertStatus(200);
        $opDash->assertSee($createdShipment->shipment_number);
        $opDash->assertSee('Pesanan Baru dari Pelanggan Menunggu Konfirmasi');
    }

    public function test_operator_can_record_checkpoint_via_web(): void
    {
        $response = $this->actingAs($this->operator)->post("/shipments/{$this->shipment->id}/tracking", [
            'location_id' => $this->origin->id,
            'location_name' => 'Transit Hub Alpha',
            'latitude' => 12.345,
            'longitude' => 67.890,
            'description' => 'Container inspected and cleared customs',
            'event_time' => now()->subMinute()->format('Y-m-d\TH:i'),
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('success');
    }

    public function test_operator_can_log_and_resolve_exception_via_web(): void
    {
        // 1. Store exception
        $storeRes = $this->actingAs($this->operator)->post("/shipments/{$this->shipment->id}/exceptions", [
            'exception_type' => 'WEATHER_DELAY',
            'severity' => 'MEDIUM',
            'description' => 'Tropical cyclone warning in Philippine Sea',
        ]);
        $storeRes->assertRedirect();

        $exception = $this->shipment->exceptions()->latest()->first();
        $this->assertNotNull($exception);

        // 2. Resolve exception
        $resolveRes = $this->actingAs($this->operator)->patch("/exceptions/{$exception->id}", [
            'status' => 'RESOLVED',
            'resolution_notes' => 'Vessel rerouted via southern corridor; cleared danger zone.',
        ]);
        $resolveRes->assertRedirect();
        $this->assertEquals('RESOLVED', $exception->fresh()->status);
    }

    public function test_admin_and_operator_can_view_locations_with_global_hub_map(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $response = $this->actingAs($admin)->get('/locations');
        $response->assertStatus(200);
        $response->assertSee('locGlobe3DContainer');
        $response->assertSee('allLocationsMap');
        $response->assertSee($this->origin->name);

        $detailRes = $this->actingAs($admin)->get("/locations/{$this->origin->id}");
        $detailRes->assertStatus(200);
        $detailRes->assertSee('singleLocationMap');
        $detailRes->assertSee($this->origin->name);
    }

    public function test_api_documentation_and_postman_download_accessible(): void
    {
        $docRes = $this->get('/api-docs');
        $docRes->assertStatus(200);
        $docRes->assertSee('REST API');
        $docRes->assertSee('/api/track');

        $downloadRes = $this->get('/api-docs/postman');
        $downloadRes->assertStatus(200);
    }
}
