<?php

namespace Tests\Feature;

use App\Models\Carrier;
use App\Models\Location;
use App\Models\Shipment;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class TrackingAndExceptionTest extends TestCase
{
    use RefreshDatabase;

    protected User $operator;
    protected User $customer;
    protected Shipment $shipment;
    protected Location $location;

    protected function setUp(): void
    {
        parent::setUp();

        $this->operator = User::factory()->create(['role' => 'operator']);
        $this->customer = User::factory()->create(['role' => 'customer']);

        $carrier = Carrier::create(['name' => 'MSC', 'code' => 'MSCU']);
        $origin = Location::create([
            'name' => 'Singapore', 'code' => 'SGSIN', 'type' => 'port',
            'city' => 'Singapore', 'country' => 'Singapore',
            'latitude' => 1.26, 'longitude' => 103.82,
        ]);
        $this->location = $origin;

        $this->shipment = Shipment::create([
            'shipment_number' => 'CT-TRACK-001',
            'customer_id' => $this->customer->id,
            'carrier_id' => $carrier->id,
            'origin_id' => $origin->id,
            'destination_id' => $origin->id,
            'cargo_type' => 'General',
            'weight' => 2000,
            'expected_departure' => now(),
            'expected_arrival' => now()->addDays(5),
            'current_status' => 'IN_TRANSIT',
        ]);
    }

    public function test_operator_can_record_tracking_checkpoint(): void
    {
        Sanctum::actingAs($this->operator);

        $response = $this->postJson("/api/shipments/{$this->shipment->id}/tracking", [
            'location_name' => 'Strait of Malacca',
            'latitude' => 2.50,
            'longitude' => 101.50,
            'description' => 'Vessel transiting westbound.',
            'event_time' => now()->toIso8601String(),
        ]);

        $response->assertStatus(201)
            ->assertJsonPath('data.location_name', 'Strait of Malacca');

        $this->assertDatabaseHas('tracking_events', [
            'shipment_id' => $this->shipment->id,
            'location_name' => 'Strait of Malacca',
        ]);

        // Verify shipment's current coordinates were updated
        $this->assertEquals(2.50, (float) $this->shipment->fresh()->current_latitude);
        $this->assertEquals(101.50, (float) $this->shipment->fresh()->current_longitude);
    }

    public function test_future_timestamp_tracking_event_is_rejected(): void
    {
        Sanctum::actingAs($this->operator);

        $response = $this->postJson("/api/shipments/{$this->shipment->id}/tracking", [
            'location_name' => 'Future Port',
            'description' => 'Cannot record future timestamp.',
            'event_time' => now()->addDays(3)->toIso8601String(),
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors('event_time');
    }

    public function test_logging_and_resolving_shipment_exception(): void
    {
        Sanctum::actingAs($this->operator);

        // Step 1: Log exception (CUSTOMS_HOLD)
        $logResponse = $this->postJson("/api/shipments/{$this->shipment->id}/exceptions", [
            'exception_type' => 'CUSTOMS_HOLD',
            'severity' => 'HIGH',
            'description' => 'Documentation missing export clearance seal.',
        ]);

        $logResponse->assertStatus(201)
            ->assertJsonPath('data.exception_type', 'CUSTOMS_HOLD')
            ->assertJsonPath('data.status', 'OPEN');

        $exceptionId = $logResponse->json('data.id');

        // Step 2: Resolve exception
        $resolveResponse = $this->patchJson("/api/exceptions/{$exceptionId}", [
            'status' => 'RESOLVED',
            'resolution_notes' => 'Export clearance seal presented and authenticated.',
        ]);

        $resolveResponse->assertStatus(200)
            ->assertJsonPath('data.status', 'RESOLVED')
            ->assertJsonPath('data.resolution_notes', 'Export clearance seal presented and authenticated.');
    }
}
