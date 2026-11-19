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
    protected Carrier $carrier;
    protected Location $origin;
    protected Location $destination;
    protected Shipment $shipment;

    protected function setUp(): void
    {
        parent::setUp();

        $this->operator = User::factory()->create(['role' => 'operator']);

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
            'customer_id' => $this->operator->id,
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
        $response->assertSee($this->shipment->shipment_number);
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
}
