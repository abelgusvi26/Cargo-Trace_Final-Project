<?php

namespace Tests\Feature;

use App\Models\Carrier;
use App\Models\Location;
use App\Models\Shipment;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class ShipmentLifecycleTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;
    protected User $operator;
    protected User $customer1;
    protected User $customer2;
    protected Carrier $carrier;
    protected Location $origin;
    protected Location $destination;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->create(['role' => 'admin']);
        $this->operator = User::factory()->create(['role' => 'operator']);
        $this->customer1 = User::factory()->create(['role' => 'customer']);
        $this->customer2 = User::factory()->create(['role' => 'customer']);

        $this->carrier = Carrier::create([
            'name' => 'Maersk',
            'code' => 'MAEU',
            'is_active' => true,
        ]);

        $this->origin = Location::create([
            'name' => 'Jakarta Hub',
            'code' => 'IDTPP',
            'type' => 'port',
            'city' => 'Jakarta',
            'country' => 'Indonesia',
            'latitude' => -6.10,
            'longitude' => 106.88,
        ]);

        $this->destination = Location::create([
            'name' => 'Rotterdam Port',
            'code' => 'NLRTM',
            'type' => 'port',
            'city' => 'Rotterdam',
            'country' => 'Netherlands',
            'latitude' => 51.92,
            'longitude' => 4.47,
        ]);
    }

    public function test_operator_can_create_shipment_via_api(): void
    {
        Sanctum::actingAs($this->operator);

        $payload = [
            'customer_id' => $this->customer1->id,
            'carrier_id' => $this->carrier->id,
            'origin_id' => $this->origin->id,
            'destination_id' => $this->destination->id,
            'cargo_type' => 'Medical Equipment',
            'weight' => 2500.50,
            'volume' => 12.00,
            'expected_departure' => now()->addDays(1)->toIso8601String(),
            'expected_arrival' => now()->addDays(10)->toIso8601String(),
            'items' => [
                ['item_name' => 'Diagnostic Kits', 'quantity' => 50, 'weight' => 1200],
            ],
        ];

        $response = $this->postJson('/api/shipments', $payload);

        $response->assertStatus(201)
            ->assertJsonPath('data.cargo_type', 'Medical Equipment')
            ->assertJsonPath('data.current_status', 'CREATED');

        $this->assertDatabaseHas('shipments', [
            'customer_id' => $this->customer1->id,
            'carrier_id' => $this->carrier->id,
            'current_status' => 'CREATED',
        ]);
    }

    public function test_shipment_persists_transport_mode_air_correctly(): void
    {
        $airCarrier = Carrier::create([
            'name' => 'Garuda Cargo',
            'code' => 'GIA-TEST',
            'transport_mode' => 'AIR',
            'is_active' => true,
        ]);

        $payload = [
            'carrier_id' => $airCarrier->id,
            'origin_id' => $this->origin->id,
            'destination_id' => $this->destination->id,
            'transport_mode' => 'AIR',
            'cargo_type' => 'Perishable Goods',
            'weight' => 500,
            'expected_departure' => now()->addDay()->format('Y-m-d\TH:i'),
            'expected_arrival' => now()->addDays(2)->format('Y-m-d\TH:i'),
        ];

        $response = $this->actingAs($this->customer1)->post('/shipments', $payload);
        $response->assertRedirect();

        $shipment = Shipment::where('cargo_type', 'Perishable Goods')->first();
        $this->assertNotNull($shipment);
        $this->assertEquals('AIR', $shipment->transport_mode);
        $this->assertTrue($shipment->isAir());
        $this->assertFalse($shipment->isSea());
    }

    public function test_customer_order_automatically_calculates_departure_and_arrival_schedule_based_on_distance(): void
    {
        $payload = [
            'carrier_id' => $this->carrier->id,
            'origin_id' => $this->origin->id,
            'destination_id' => $this->destination->id,
            'transport_mode' => 'SEA',
            'cargo_type' => 'Automated Scheduled Cargo',
            'weight' => 200,
            // Customer does NOT submit expected_departure or expected_arrival
        ];

        $response = $this->actingAs($this->customer1)->post('/shipments', $payload);
        $response->assertRedirect();

        $shipment = Shipment::where('cargo_type', 'Automated Scheduled Cargo')->first();
        $this->assertNotNull($shipment);
        $this->assertNotNull($shipment->expected_departure);
        $this->assertNotNull($shipment->expected_arrival);
        $this->assertTrue($shipment->expected_arrival->gt($shipment->expected_departure));
    }

    public function test_customer_cannot_view_another_customers_shipment(): void
    {
        $shipment = Shipment::create([
            'shipment_number' => 'CT-SECRET-001',
            'customer_id' => $this->customer1->id,
            'carrier_id' => $this->carrier->id,
            'origin_id' => $this->origin->id,
            'destination_id' => $this->destination->id,
            'cargo_type' => 'Electronics',
            'weight' => 1000,
            'expected_departure' => now(),
            'expected_arrival' => now()->addDays(5),
            'current_status' => 'CREATED',
        ]);

        // Customer 2 tries to access Customer 1's shipment
        Sanctum::actingAs($this->customer2);
        $response = $this->getJson("/api/shipments/{$shipment->id}");

        $response->assertStatus(403);
    }

    public function test_customer_can_view_own_shipment(): void
    {
        $shipment = Shipment::create([
            'shipment_number' => 'CT-OWNED-001',
            'customer_id' => $this->customer1->id,
            'carrier_id' => $this->carrier->id,
            'origin_id' => $this->origin->id,
            'destination_id' => $this->destination->id,
            'cargo_type' => 'Electronics',
            'weight' => 1000,
            'expected_departure' => now(),
            'expected_arrival' => now()->addDays(5),
            'current_status' => 'CREATED',
        ]);

        Sanctum::actingAs($this->customer1);
        $response = $this->getJson("/api/shipments/{$shipment->id}");

        $response->assertStatus(200)
            ->assertJsonPath('data.shipment_number', 'CT-OWNED-001');
    }

    public function test_valid_shipment_status_transition_sequence(): void
    {
        Sanctum::actingAs($this->operator);

        $shipment = Shipment::create([
            'shipment_number' => 'CT-FLOW-001',
            'customer_id' => $this->customer1->id,
            'carrier_id' => $this->carrier->id,
            'origin_id' => $this->origin->id,
            'destination_id' => $this->destination->id,
            'cargo_type' => 'Commodities',
            'weight' => 5000,
            'expected_departure' => now(),
            'expected_arrival' => now()->addDays(5),
            'current_status' => 'CREATED',
        ]);

        // Step 1: CREATED -> BOOKED
        $res = $this->patchJson("/api/shipments/{$shipment->id}/status", [
            'status' => 'BOOKED',
            'description' => 'Vessel space booked.',
        ]);
        $res->assertStatus(200)->assertJsonPath('data.current_status', 'BOOKED');

        // Step 2: BOOKED -> PICKED_UP
        $res = $this->patchJson("/api/shipments/{$shipment->id}/status", [
            'status' => 'PICKED_UP',
            'description' => 'Cargo picked up from shipper.',
        ]);
        $res->assertStatus(200)->assertJsonPath('data.current_status', 'PICKED_UP');

        // Step 3: PICKED_UP -> IN_TRANSIT
        $res = $this->patchJson("/api/shipments/{$shipment->id}/status", [
            'status' => 'IN_TRANSIT',
            'description' => 'Vessel departed.',
        ]);
        $res->assertStatus(200)->assertJsonPath('data.current_status', 'IN_TRANSIT');

        // Step 4: IN_TRANSIT -> DELIVERED
        $res = $this->patchJson("/api/shipments/{$shipment->id}/status", [
            'status' => 'DELIVERED',
            'description' => 'Cargo discharged to consignee.',
        ]);
        $res->assertStatus(200)->assertJsonPath('data.current_status', 'DELIVERED');
    }

    public function test_invalid_status_transition_is_rejected(): void
    {
        Sanctum::actingAs($this->operator);

        $shipment = Shipment::create([
            'shipment_number' => 'CT-INVALID-001',
            'customer_id' => $this->customer1->id,
            'carrier_id' => $this->carrier->id,
            'origin_id' => $this->origin->id,
            'destination_id' => $this->destination->id,
            'cargo_type' => 'Commodities',
            'weight' => 5000,
            'expected_departure' => now(),
            'expected_arrival' => now()->addDays(5),
            'current_status' => 'CREATED',
        ]);

        // Try transitioning directly from CREATED to DELIVERED (invalid per Slide 6)
        $response = $this->patchJson("/api/shipments/{$shipment->id}/status", [
            'status' => 'DELIVERED',
            'description' => 'Direct jump not allowed.',
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors('status');
    }

    public function test_terminal_status_cannot_be_reverted(): void
    {
        Sanctum::actingAs($this->operator);

        $shipment = Shipment::create([
            'shipment_number' => 'CT-TERMINAL-001',
            'customer_id' => $this->customer1->id,
            'carrier_id' => $this->carrier->id,
            'origin_id' => $this->origin->id,
            'destination_id' => $this->destination->id,
            'cargo_type' => 'Finished Goods',
            'weight' => 1200,
            'expected_departure' => now()->subDays(5),
            'expected_arrival' => now()->subDay(),
            'current_status' => 'DELIVERED', // Terminal status
        ]);

        // Try to revert DELIVERED back to IN_TRANSIT
        $response = $this->patchJson("/api/shipments/{$shipment->id}/status", [
            'status' => 'IN_TRANSIT',
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors('status');
    }

    public function test_shipment_calculates_total_cost_from_weight_and_rate_per_kg(): void
    {
        // 1. Sea Freight: 20 kg * 25,000 = 500,000
        $seaShipment = Shipment::create([
            'shipment_number' => 'CT-PRICETEST-SEA',
            'customer_id' => $this->customer1->id,
            'carrier_id' => $this->carrier->id,
            'origin_id' => $this->origin->id,
            'destination_id' => $this->destination->id,
            'transport_mode' => 'SEA',
            'weight' => 20,
            'expected_departure' => now()->addDay(),
            'expected_arrival' => now()->addDays(3),
        ]);

        $this->assertEquals(25000, $seaShipment->rate_per_kg);
        $this->assertEquals(500000, $seaShipment->total_cost);
        $this->assertEquals('Rp 500.000', $seaShipment->formatted_total_cost);

        // 2. Air Freight: 10 kg * 85,000 = 850,000
        $airShipment = Shipment::create([
            'shipment_number' => 'CT-PRICETEST-AIR',
            'customer_id' => $this->customer1->id,
            'carrier_id' => $this->carrier->id,
            'origin_id' => $this->origin->id,
            'destination_id' => $this->destination->id,
            'transport_mode' => 'AIR',
            'weight' => 10,
            'expected_departure' => now()->addDay(),
            'expected_arrival' => now()->addDays(2),
        ]);

        $this->assertEquals(85000, $airShipment->rate_per_kg);
        $this->assertEquals(850000, $airShipment->total_cost);
        $this->assertEquals('Rp 850.000', $airShipment->formatted_total_cost);
    }
}
