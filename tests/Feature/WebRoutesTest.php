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
        // 1. Dashboard shows order button for customer
        $dashRes = $this->actingAs($this->customer)->get('/dashboard');
        $dashRes->assertStatus(200);
        $dashRes->assertSee('Pesan Pengiriman Baru');

        // 2. Operator does NOT see order shipment button
        $opDash = $this->actingAs($this->operator)->get('/dashboard');
        $opDash->assertStatus(200);
        $opDash->assertDontSee('Pesan Pengiriman Baru');

        // 3. Customer can open /shipments/create form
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

    public function test_distinct_login_portals_are_accessible_for_admin_operator_customer(): void
    {
        $adminPortal = $this->get('/login/admin');
        $adminPortal->assertStatus(200);
        $adminPortal->assertSee('Portal Otorisasi Administrator Sistem');
        $adminPortal->assertSee('name="email_admin"', false);
        $adminPortal->assertSee('name="password_admin"', false);
        $adminPortal->assertDontSee('customer@cargotrace.test');

        $operatorPortal = $this->get('/login/operator');
        $operatorPortal->assertStatus(200);
        $operatorPortal->assertSee('Portal Operasional & Dispatch Kargo');
        $operatorPortal->assertSee('name="email_operator"', false);
        $operatorPortal->assertSee('name="password_operator"', false);
        $operatorPortal->assertSee('operator@cargotrace.test');
        $operatorPortal->assertSee('operator.my@cargotrace.test');
        $operatorPortal->assertSee('Hub Padang / Indonesia');
        $operatorPortal->assertSee('Agen Port Klang / Malaysia');
        $operatorPortal->assertDontSee('customer@cargotrace.test');

        $customerPortal = $this->get('/login/customer');
        $customerPortal->assertStatus(200);
        $customerPortal->assertSee('Portal Pelanggan & Pemesanan Mandiri');
        $customerPortal->assertSee('name="email_customer"', false);
        $customerPortal->assertSee('name="password_customer"', false);
    }

    public function test_login_portal_enforces_matching_role(): void
    {
        $admin = User::factory()->create([
            'email' => 'superadmin@cargotrace.test',
            'password' => bcrypt('password123'),
            'role' => 'admin',
        ]);

        $customer = User::factory()->create([
            'email' => 'regular@cargotrace.test',
            'password' => bcrypt('password123'),
            'role' => 'customer',
        ]);

        // Customer trying to login through admin portal should be rejected
        $rejectRes = $this->post('/login/admin', [
            'email_admin' => 'regular@cargotrace.test',
            'password_admin' => 'password123',
        ]);
        $rejectRes->assertSessionHasErrors('email');
        $this->assertFalse(auth()->check());

        // Admin logging in through admin portal using portal-scoped fields should succeed
        $acceptRes = $this->post('/login/admin', [
            'email_admin' => 'superadmin@cargotrace.test',
            'password_admin' => 'password123',
        ]);
        $acceptRes->assertRedirect(route('dashboard'));
        $this->assertTrue(auth()->check());
        $this->assertEquals('admin', auth()->user()->role);
    }

    public function test_customer_can_pay_for_shipment_and_connects_to_operator_notification(): void
    {
        $shipment = Shipment::create([
            'shipment_number' => 'CT-202611-PAYTEST',
            'customer_id' => $this->customer->id,
            'carrier_id' => $this->carrier->id,
            'origin_id' => $this->origin->id,
            'destination_id' => $this->destination->id,
            'transport_mode' => 'AIR',
            'cargo_type' => 'Aviation Spares',
            'weight' => 10,
            'total_cost' => 850000,
            'payment_status' => 'UNPAID',
            'current_status' => 'CREATED',
            'expected_departure' => now()->addDay(),
            'expected_arrival' => now()->addDays(2),
        ]);

        $payRes = $this->actingAs($this->customer)->post("/shipments/{$shipment->id}/pay", [
            'payment_method' => 'QRIS',
        ]);

        $payRes->assertRedirect(route('shipments.show', $shipment->id));
        $payRes->assertSessionHas('success');

        // Verify shipment payment state
        $shipment->refresh();
        $this->assertEquals('PAID', $shipment->payment_status);
        $this->assertEquals('QRIS', $shipment->payment_method);
        $this->assertNotNull($shipment->paid_at);
        $this->assertNotNull($shipment->payment_reference);

        // Verify tracking checkpoint added
        $this->assertDatabaseHas('tracking_events', [
            'shipment_id' => $shipment->id,
            'event_type' => 'PAYMENT_RECEIVED',
        ]);

        // Verify notification sent to operator
        $this->assertDatabaseHas('notifications', [
            'user_id' => $this->operator->id,
            'type' => 'payment_received',
        ]);
    }

    public function test_customer_cannot_pay_for_another_customers_shipment(): void
    {
        $otherCustomer = User::factory()->create(['role' => 'customer']);

        $shipment = Shipment::create([
            'shipment_number' => 'CT-202611-OTHERPAY',
            'customer_id' => $otherCustomer->id,
            'carrier_id' => $this->carrier->id,
            'origin_id' => $this->origin->id,
            'destination_id' => $this->destination->id,
            'weight' => 20,
            'total_cost' => 500000,
            'payment_status' => 'UNPAID',
            'current_status' => 'CREATED',
            'expected_departure' => now()->addDay(),
            'expected_arrival' => now()->addDays(2),
        ]);

        $payRes = $this->actingAs($this->customer)->post("/shipments/{$shipment->id}/pay", [
            'payment_method' => 'QRIS',
        ]);

        $payRes->assertStatus(403);
        $this->assertEquals('UNPAID', $shipment->fresh()->payment_status);
    }

    public function test_customer_and_operator_can_view_printable_waybill(): void
    {
        // Operator can view waybill
        $resOp = $this->actingAs($this->operator)->get("/shipments/{$this->shipment->id}/print");
        $resOp->assertStatus(200);
        $resOp->assertSee($this->shipment->shipment_number);

        // Owner customer can view waybill
        $resCust = $this->actingAs($this->customer)->get("/shipments/{$this->shipment->id}/print");
        $resCust->assertStatus(200);
        $resCust->assertSee($this->shipment->shipment_number);
    }

    public function test_operator_and_customer_can_export_shipments_csv(): void
    {
        $resOp = $this->actingAs($this->operator)->get('/shipments/export/csv');
        $resOp->assertStatus(200);
        $resOp->assertHeader('Content-Type', 'text/csv; charset=utf-8');

        $resCust = $this->actingAs($this->customer)->get('/shipments/export/csv');
        $resCust->assertStatus(200);
        $resCust->assertHeader('Content-Type', 'text/csv; charset=utf-8');
    }

    public function test_dashboard_supports_date_period_filtering(): void
    {
        // 1. All time default
        $resAll = $this->actingAs($this->operator)->get('/dashboard');
        $resAll->assertStatus(200);
        $resAll->assertSee('Semua Waktu');

        // 2. Today filter
        $resToday = $this->actingAs($this->operator)->get('/dashboard?period=today');
        $resToday->assertStatus(200);
        $resToday->assertSee('Hari Ini');

        // 3. Last 7 Days filter
        $resWeek = $this->actingAs($this->operator)->get('/dashboard?period=week');
        $resWeek->assertStatus(200);
        $resWeek->assertSee('7 Hari Terakhir');

        // 4. Month filter
        $resMonth = $this->actingAs($this->operator)->get('/dashboard?period=month');
        $resMonth->assertStatus(200);
        $resMonth->assertSee('Bulan Ini');

        // 5. Custom range filter
        $resCustom = $this->actingAs($this->operator)->get('/dashboard?period=custom&start_date=2026-01-01&end_date=2026-12-31');
        $resCustom->assertStatus(200);
        $resCustom->assertSee('2026-01-01');
        $resCustom->assertSee('2026-12-31');
    }

    public function test_brand_name_is_talamau_logistic_cargo(): void
    {
        $response = $this->actingAs($this->customer)->get('/dashboard');
        $response->assertStatus(200);
        $response->assertSee('Talamau Logistic Cargo');
    }

    public function test_west_sumatra_and_malaysia_locations_and_shipments_are_accessible(): void
    {
        $this->seed(\Database\Seeders\DatabaseSeeder::class);

        // Check Teluk Bayur & Minangkabau in Locations list
        $locRes = $this->actingAs($this->operator)->get('/locations');
        $locRes->assertStatus(200);
        $locRes->assertSee('Pelabuhan Teluk Bayur');
        $locRes->assertSee('Bandara Internasional Minangkabau (BIM)');
        $locRes->assertSee('Port Klang (Pelabuhan Klang)');
        $locRes->assertSee('Kuala Lumpur International Airport (KLIA)');
    }
}
