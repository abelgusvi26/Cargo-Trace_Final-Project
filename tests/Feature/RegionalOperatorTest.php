<?php

namespace Tests\Feature;

use App\Models\Shipment;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RegionalOperatorTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_malaysia_operator_only_sees_malaysia_connected_shipments_in_directory(): void
    {
        $malaysiaOperator = User::where('email', 'operator.my@cargotrace.test')->firstOrFail();

        $response = $this->actingAs($malaysiaOperator)->get('/shipments');

        $response->assertStatus(200);
        $response->assertSee('Portal Wilayah: Agen Destinasi Malaysia');
        $response->assertSee('CT-202611-TBYKLG');
        $response->assertSee('CT-202611-BIMKUL');

        // Shipments destined for Netherlands/Australia/UAE must be hidden from Malaysia agent
        $response->assertDontSee('CT-202611-A8912');
        $response->assertDontSee('CT-202611-B4421');
        $response->assertDontSee('CT-202611-C7733');
        $response->assertDontSee('CT-202611-D1099');
    }

    public function test_malaysia_operator_dashboard_only_aggregates_malaysia_shipments(): void
    {
        $malaysiaOperator = User::where('email', 'operator.my@cargotrace.test')->firstOrFail();

        $response = $this->actingAs($malaysiaOperator)->get('/dashboard');

        $response->assertStatus(200);
        $response->assertSee('Portal Wilayah: Agen Destinasi Malaysia');
        $response->assertSee('CT-202611-TBYKLG');
        $response->assertSee('CT-202611-BIMKUL');

        // Other non-Malaysia shipments must not appear in recent shipments
        $response->assertDontSee('CT-202611-A8912');
        $response->assertDontSee('CT-202611-C7733');
    }

    public function test_malaysia_operator_cannot_access_non_malaysia_shipment_detail_page(): void
    {
        $malaysiaOperator = User::where('email', 'operator.my@cargotrace.test')->firstOrFail();
        $rotterdamShipment = Shipment::where('shipment_number', 'CT-202611-A8912')->firstOrFail();

        $response = $this->actingAs($malaysiaOperator)->get("/shipments/{$rotterdamShipment->id}");

        // Access to consignments outside Malaysia jurisdiction must be rejected with 403 Forbidden
        $response->assertStatus(403);
    }

    public function test_malaysia_operator_can_access_and_add_checkpoint_to_malaysia_shipment(): void
    {
        $malaysiaOperator = User::where('email', 'operator.my@cargotrace.test')->firstOrFail();
        $portKlangShipment = Shipment::where('shipment_number', 'CT-202611-TBYKLG')->firstOrFail();

        $response = $this->actingAs($malaysiaOperator)->get("/shipments/{$portKlangShipment->id}");
        $response->assertStatus(200);
        $response->assertSee('CT-202611-TBYKLG');
        $response->assertSee('Port Klang');

        // Record tracking checkpoint as Malaysia agent
        $checkpointResponse = $this->actingAs($malaysiaOperator)->post("/shipments/{$portKlangShipment->id}/tracking", [
            'location_name' => 'Port Klang Northport Terminal',
            'latitude' => 3.0010,
            'longitude' => 101.3950,
            'event_type' => 'ARRIVED_PORT',
            'event_time' => now()->subMinute()->format('Y-m-d\TH:i'),
            'description' => 'Kapal peti kemas merapat di dermaga Port Klang, persiapan inspeksi bea cukai Malaysia.',
            'update_status' => 'IN_TRANSIT',
        ]);

        $checkpointResponse->assertRedirect("/shipments/{$portKlangShipment->id}");
        $this->assertDatabaseHas('tracking_events', [
            'shipment_id' => $portKlangShipment->id,
            'location_name' => 'Port Klang Northport Terminal',
            'created_by' => $malaysiaOperator->id,
        ]);
    }

    public function test_indonesia_operator_and_admin_retain_full_access(): void
    {
        $indonesiaOperator = User::where('email', 'operator@cargotrace.test')->firstOrFail();
        $admin = User::where('email', 'admin@cargotrace.test')->firstOrFail();

        // Domestic Hub Padang Operator sees both domestic & all international routes
        $operatorResponse = $this->actingAs($indonesiaOperator)->get('/shipments');
        $operatorResponse->assertStatus(200);
        $operatorResponse->assertSee('CT-202611-A8912');
        $operatorResponse->assertSee('CT-202611-TBYKLG');

        // Admin HQ has full global oversight
        $adminResponse = $this->actingAs($admin)->get('/shipments');
        $adminResponse->assertStatus(200);
        $adminResponse->assertSee('CT-202611-A8912');
        $adminResponse->assertSee('CT-202611-TBYKLG');
    }
}
