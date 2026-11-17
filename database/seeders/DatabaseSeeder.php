<?php

namespace Database\Seeders;

use App\Models\AuditLog;
use App\Models\Carrier;
use App\Models\Location;
use App\Models\Notification;
use App\Models\Shipment;
use App\Models\ShipmentException;
use App\Models\ShipmentItem;
use App\Models\TrackingEvent;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Create Standard Demo Users (Slide 5 & 18)
        $admin = User::firstOrCreate(
            ['email' => 'admin@cargotrace.test'],
            [
                'name' => 'System Administrator',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'company' => 'CargoTrace Global HQ',
                'phone' => '+62-811-000-001',
            ]
        );

        $operator = User::firstOrCreate(
            ['email' => 'operator@cargotrace.test'],
            [
                'name' => 'Logistics Dispatcher',
                'password' => Hash::make('password'),
                'role' => 'operator',
                'company' => 'CargoTrace Operations Hub',
                'phone' => '+62-811-000-002',
            ]
        );

        $customer1 = User::firstOrCreate(
            ['email' => 'customer@cargotrace.test'],
            [
                'name' => 'Alex Morgan (Customer)',
                'password' => Hash::make('password'),
                'role' => 'customer',
                'company' => 'EuroAsia Retail Corp',
                'phone' => '+31-20-555-0199',
            ]
        );

        $customer2 = User::firstOrCreate(
            ['email' => 'customer2@cargotrace.test'],
            [
                'name' => 'Sarah Jenkins (Customer)',
                'password' => Hash::make('password'),
                'role' => 'customer',
                'company' => 'Pacific Machinery Supplies',
                'phone' => '+1-415-555-0144',
            ]
        );

        // 2. Global Carriers (Slide 11)
        $maersk = Carrier::firstOrCreate(
            ['code' => 'MAEU'],
            [
                'name' => 'Maersk Line',
                'contact_email' => 'support@maersk.com',
                'contact_phone' => '+45 33 63 33 63',
                'website' => 'https://www.maersk.com',
                'is_active' => true,
            ]
        );

        $msc = Carrier::firstOrCreate(
            ['code' => 'MSCU'],
            [
                'name' => 'MSC Mediterranean Shipping',
                'contact_email' => 'info@msc.com',
                'contact_phone' => '+41 22 703 8888',
                'website' => 'https://www.msc.com',
                'is_active' => true,
            ]
        );

        $cma = Carrier::firstOrCreate(
            ['code' => 'CMACGM'],
            [
                'name' => 'CMA CGM Logistics',
                'contact_email' => 'operations@cma-cgm.com',
                'contact_phone' => '+33 4 88 91 90 00',
                'website' => 'https://www.cma-cgm.com',
                'is_active' => true,
            ]
        );

        $dhl = Carrier::firstOrCreate(
            ['code' => 'DHLGF'],
            [
                'name' => 'DHL Global Forwarding',
                'contact_email' => 'cargo@dhl.com',
                'contact_phone' => '+49 228 18 20',
                'website' => 'https://www.dhl.com',
                'is_active' => true,
            ]
        );

        // 3. Strategic Locations / Ports / Airports (Slide 9 & 11)
        $jakarta = Location::firstOrCreate(
            ['code' => 'IDTPP'],
            [
                'name' => 'Port of Tanjung Priok',
                'type' => 'port',
                'city' => 'Jakarta',
                'country' => 'Indonesia',
                'latitude' => -6.1038,
                'longitude' => 106.8824,
                'timezone' => 'Asia/Jakarta',
            ]
        );

        $singapore = Location::firstOrCreate(
            ['code' => 'SGSIN'],
            [
                'name' => 'Port of Singapore',
                'type' => 'port',
                'city' => 'Singapore',
                'country' => 'Singapore',
                'latitude' => 1.2644,
                'longitude' => 103.8228,
                'timezone' => 'Asia/Singapore',
            ]
        );

        $rotterdam = Location::firstOrCreate(
            ['code' => 'NLRTM'],
            [
                'name' => 'Port of Rotterdam',
                'type' => 'port',
                'city' => 'Rotterdam',
                'country' => 'Netherlands',
                'latitude' => 51.9244,
                'longitude' => 4.4777,
                'timezone' => 'Europe/Amsterdam',
            ]
        );

        $shanghai = Location::firstOrCreate(
            ['code' => 'CNSHA'],
            [
                'name' => 'Port of Shanghai',
                'type' => 'port',
                'city' => 'Shanghai',
                'country' => 'China',
                'latitude' => 31.2304,
                'longitude' => 121.4737,
                'timezone' => 'Asia/Shanghai',
            ]
        );

        $losAngeles = Location::firstOrCreate(
            ['code' => 'USLAX'],
            [
                'name' => 'Port of Los Angeles',
                'type' => 'port',
                'city' => 'Los Angeles',
                'country' => 'United States',
                'latitude' => 33.7432,
                'longitude' => -118.2673,
                'timezone' => 'America/Los_Angeles',
            ]
        );

        $sydney = Location::firstOrCreate(
            ['code' => 'AUBOT'],
            [
                'name' => 'Port Botany (Sydney)',
                'type' => 'port',
                'city' => 'Sydney',
                'country' => 'Australia',
                'latitude' => -33.9786,
                'longitude' => 151.2215,
                'timezone' => 'Australia/Sydney',
            ]
        );

        // Intermediate waypoints for realistic route map polyline
        $suezCanal = Location::firstOrCreate(
            ['code' => 'EGSUZ'],
            [
                'name' => 'Suez Canal Transit Corridor',
                'type' => 'hub',
                'city' => 'Port Said',
                'country' => 'Egypt',
                'latitude' => 31.2653,
                'longitude' => 32.3019,
                'timezone' => 'Africa/Cairo',
            ]
        );

        // 4. Seed Scenarios (Slide 23 & 6-8)

        // Scenario 1: Group A (Southeast Asia -> Europe: Jakarta -> Rotterdam)
        // With Customs Hold exception and delay threshold evaluation
        $shipment1 = Shipment::firstOrCreate(
            ['shipment_number' => 'CT-202611-A8912'],
            [
                'customer_id' => $customer1->id,
                'carrier_id' => $maersk->id,
                'origin_id' => $jakarta->id,
                'destination_id' => $rotterdam->id,
                'current_location_id' => $suezCanal->id,
                'cargo_type' => 'Industrial Electronics & Sensor Kits',
                'weight' => 14250.00,
                'volume' => 48.50,
                'expected_departure' => Carbon::now()->subDays(10),
                'expected_arrival' => Carbon::now()->addDays(4),
                'actual_departure' => Carbon::now()->subDays(10)->addHours(2),
                'estimated_arrival' => Carbon::now()->addDays(5)->addHours(8), // Exceeds expected by 32 hours -> HIGH delay
                'current_status' => 'IN_TRANSIT',
                'delay_status' => 'DELAYED',
                'delay_severity' => 'HIGH',
                'delay_duration_minutes' => 1920, // 32 hours
                'delay_reason' => 'Estimated arrival exceeds expected arrival by 32.0 hours (Delay severity: HIGH, threshold: 12h).',
                'current_latitude' => 31.2653,
                'current_longitude' => 32.3019,
                'notes' => 'Priority semiconductor and automation freight.',
            ]
        );

        ShipmentItem::firstOrCreate(
            ['shipment_id' => $shipment1->id, 'item_name' => 'Industrial PLC Controllers'],
            ['quantity' => 120, 'weight' => 2400.00, 'volume' => 8.2, 'dimensions' => '60x40x40 cm']
        );
        ShipmentItem::firstOrCreate(
            ['shipment_id' => $shipment1->id, 'item_name' => 'Microcontroller Sub-assemblies'],
            ['quantity' => 450, 'weight' => 11850.00, 'volume' => 40.3, 'dimensions' => '120x80x100 cm']
        );

        // Checkpoints for Shipment 1
        TrackingEvent::firstOrCreate(
            ['shipment_id' => $shipment1->id, 'event_type' => 'CREATED'],
            [
                'status' => 'CREATED',
                'event_time' => Carbon::now()->subDays(11),
                'location_name' => $jakarta->name,
                'location_id' => $jakarta->id,
                'latitude' => $jakarta->latitude,
                'longitude' => $jakarta->longitude,
                'description' => 'Shipment booking confirmed and consignment prepared.',
                'created_by' => $operator->id,
            ]
        );
        TrackingEvent::firstOrCreate(
            ['shipment_id' => $shipment1->id, 'event_type' => 'BOOKED'],
            [
                'status' => 'BOOKED',
                'event_time' => Carbon::now()->subDays(10)->subHours(12),
                'location_name' => $jakarta->name,
                'location_id' => $jakarta->id,
                'latitude' => $jakarta->latitude,
                'longitude' => $jakarta->longitude,
                'description' => 'Vessel space allocated on Maersk Mc-Kinney Moller.',
                'created_by' => $operator->id,
            ]
        );
        TrackingEvent::firstOrCreate(
            ['shipment_id' => $shipment1->id, 'event_type' => 'PICKED_UP'],
            [
                'status' => 'PICKED_UP',
                'event_time' => Carbon::now()->subDays(10),
                'location_name' => $jakarta->name,
                'location_id' => $jakarta->id,
                'latitude' => $jakarta->latitude,
                'longitude' => $jakarta->longitude,
                'description' => 'Container loaded at terminal gate.',
                'created_by' => $operator->id,
            ]
        );
        TrackingEvent::firstOrCreate(
            ['shipment_id' => $shipment1->id, 'event_type' => 'IN_TRANSIT'],
            [
                'status' => 'IN_TRANSIT',
                'event_time' => Carbon::now()->subDays(9),
                'location_name' => 'Strait of Malacca Checkpoint',
                'latitude' => 2.5000,
                'longitude' => 101.5000,
                'description' => 'Vessel underway westbound towards Red Sea corridor.',
                'created_by' => $operator->id,
            ]
        );
        TrackingEvent::firstOrCreate(
            ['shipment_id' => $shipment1->id, 'event_type' => 'CHECKPOINT_SUEZ'],
            [
                'status' => 'IN_TRANSIT',
                'event_time' => Carbon::now()->subHours(18),
                'location_name' => $suezCanal->name,
                'location_id' => $suezCanal->id,
                'latitude' => $suezCanal->latitude,
                'longitude' => $suezCanal->longitude,
                'description' => 'Vessel queued at south entrance of Suez Canal.',
                'created_by' => $operator->id,
            ]
        );

        // Exception for Group A: CUSTOMS_HOLD
        ShipmentException::firstOrCreate(
            ['shipment_id' => $shipment1->id, 'exception_type' => 'CUSTOMS_HOLD'],
            [
                'severity' => 'HIGH',
                'status' => 'OPEN',
                'description' => 'Suez maritime authority requested supplemental manifest verification regarding dual-use electronic sub-assemblies.',
                'detected_at' => Carbon::now()->subHours(14),
                'created_by' => $operator->id,
            ]
        );

        // Scenario 2: Group B (Asia -> North America: Shanghai -> Los Angeles)
        // With Weather Delay exception (typhoon in East China Sea)
        $shipment2 = Shipment::firstOrCreate(
            ['shipment_number' => 'CT-202611-B4421'],
            [
                'customer_id' => $customer2->id,
                'carrier_id' => $msc->id,
                'origin_id' => $shanghai->id,
                'destination_id' => $losAngeles->id,
                'current_location_id' => $shanghai->id,
                'cargo_type' => 'Solar Panels & Inverters',
                'weight' => 22000.00,
                'volume' => 64.00,
                'expected_departure' => Carbon::now()->subDays(3),
                'expected_arrival' => Carbon::now()->addDays(9),
                'actual_departure' => Carbon::now()->subDays(2),
                'estimated_arrival' => Carbon::now()->addDays(10), // 24h delay -> MEDIUM
                'current_status' => 'IN_TRANSIT',
                'delay_status' => 'DELAYED',
                'delay_severity' => 'MEDIUM',
                'delay_duration_minutes' => 1440, // 24 hours
                'delay_reason' => 'Estimated arrival exceeds expected arrival by 24.0 hours (Delay severity: MEDIUM, threshold: 12h).',
                'current_latitude' => 31.8500,
                'current_longitude' => 125.4000,
                'notes' => 'Fragile photovoltaic cells, avoid moisture exposure.',
            ]
        );

        ShipmentItem::firstOrCreate(
            ['shipment_id' => $shipment2->id, 'item_name' => 'High-Efficiency Monocrystalline Panels'],
            ['quantity' => 800, 'weight' => 18000.00, 'volume' => 52.0, 'dimensions' => '200x100x4 cm']
        );

        TrackingEvent::firstOrCreate(
            ['shipment_id' => $shipment2->id, 'event_type' => 'CREATED'],
            [
                'status' => 'CREATED',
                'event_time' => Carbon::now()->subDays(5),
                'location_name' => $shanghai->name,
                'location_id' => $shanghai->id,
                'latitude' => $shanghai->latitude,
                'longitude' => $shanghai->longitude,
                'description' => 'Shipment booked at Yangshan Deepwater Terminal.',
                'created_by' => $operator->id,
            ]
        );
        TrackingEvent::firstOrCreate(
            ['shipment_id' => $shipment2->id, 'event_type' => 'PICKED_UP'],
            [
                'status' => 'PICKED_UP',
                'event_time' => Carbon::now()->subDays(3),
                'location_name' => $shanghai->name,
                'location_id' => $shanghai->id,
                'latitude' => $shanghai->latitude,
                'longitude' => $shanghai->longitude,
                'description' => 'Container sealed and loaded aboard MSC Aries.',
                'created_by' => $operator->id,
            ]
        );
        TrackingEvent::firstOrCreate(
            ['shipment_id' => $shipment2->id, 'event_type' => 'IN_TRANSIT'],
            [
                'status' => 'IN_TRANSIT',
                'event_time' => Carbon::now()->subDays(2),
                'location_name' => 'East China Sea Checkpoint',
                'latitude' => 31.8500,
                'longitude' => 125.4000,
                'description' => 'Vessel slowed down due to regional storm and high swell warning.',
                'created_by' => $operator->id,
            ]
        );

        ShipmentException::firstOrCreate(
            ['shipment_id' => $shipment2->id, 'exception_type' => 'WEATHER_DELAY'],
            [
                'severity' => 'MEDIUM',
                'status' => 'INVESTIGATING',
                'description' => 'Tropical depression in Northwest Pacific forced vessel to adjust nautical route 180 nm south, adding ~24h to transit time.',
                'detected_at' => Carbon::now()->subDays(1),
                'created_by' => $operator->id,
            ]
        );

        // Scenario 3: Group C (Southeast Asia -> Australia: Singapore -> Sydney)
        // With resolved DOCUMENTATION_ISSUE exception
        $shipment3 = Shipment::firstOrCreate(
            ['shipment_number' => 'CT-202611-C7733'],
            [
                'customer_id' => $customer1->id,
                'carrier_id' => $cma->id,
                'origin_id' => $singapore->id,
                'destination_id' => $sydney->id,
                'current_location_id' => $sydney->id,
                'cargo_type' => 'Medical Diagnostic Equipment',
                'weight' => 5800.00,
                'volume' => 18.20,
                'expected_departure' => Carbon::now()->subDays(12),
                'expected_arrival' => Carbon::now()->subDays(1),
                'actual_departure' => Carbon::now()->subDays(12),
                'actual_arrival' => Carbon::now()->subDays(1)->subHours(3),
                'estimated_arrival' => Carbon::now()->subDays(1)->subHours(3),
                'current_status' => 'DELIVERED',
                'delay_status' => 'ON_TIME',
                'delay_severity' => null,
                'delay_duration_minutes' => 0,
                'delay_reason' => 'Shipment delivered within expected schedule.',
                'current_latitude' => $sydney->latitude,
                'current_longitude' => $sydney->longitude,
                'notes' => 'Temperature-controlled container. Deliver to Sydney General Hospital.',
            ]
        );

        ShipmentItem::firstOrCreate(
            ['shipment_id' => $shipment3->id, 'item_name' => 'MRI Calibration Sensors'],
            ['quantity' => 14, 'weight' => 2800.00, 'volume' => 9.0, 'dimensions' => '150x80x120 cm']
        );
        ShipmentItem::firstOrCreate(
            ['shipment_id' => $shipment3->id, 'item_name' => 'Laboratory Centrifuges'],
            ['quantity' => 30, 'weight' => 3000.00, 'volume' => 9.2, 'dimensions' => '80x80x80 cm']
        );

        // Tracking for completed Shipment 3
        TrackingEvent::firstOrCreate(
            ['shipment_id' => $shipment3->id, 'event_type' => 'CREATED'],
            [
                'status' => 'CREATED',
                'event_time' => Carbon::now()->subDays(14),
                'location_name' => $singapore->name,
                'location_id' => $singapore->id,
                'latitude' => $singapore->latitude,
                'longitude' => $singapore->longitude,
                'description' => 'Consignment cleared Singapore export checks.',
                'created_by' => $operator->id,
            ]
        );
        TrackingEvent::firstOrCreate(
            ['shipment_id' => $shipment3->id, 'event_type' => 'PICKED_UP'],
            [
                'status' => 'PICKED_UP',
                'event_time' => Carbon::now()->subDays(12),
                'location_name' => $singapore->name,
                'location_id' => $singapore->id,
                'latitude' => $singapore->latitude,
                'longitude' => $singapore->longitude,
                'description' => 'Loaded onto CMA CGM Coral Sea.',
                'created_by' => $operator->id,
            ]
        );
        TrackingEvent::firstOrCreate(
            ['shipment_id' => $shipment3->id, 'event_type' => 'IN_TRANSIT'],
            [
                'status' => 'IN_TRANSIT',
                'event_time' => Carbon::now()->subDays(7),
                'location_name' => 'Coral Sea Waypoint',
                'latitude' => -18.0000,
                'longitude' => 152.0000,
                'description' => 'Transiting east of Great Barrier Reef.',
                'created_by' => $operator->id,
            ]
        );
        TrackingEvent::firstOrCreate(
            ['shipment_id' => $shipment3->id, 'event_type' => 'DELIVERED'],
            [
                'status' => 'DELIVERED',
                'event_time' => Carbon::now()->subDays(1)->subHours(3),
                'location_name' => $sydney->name,
                'location_id' => $sydney->id,
                'latitude' => $sydney->latitude,
                'longitude' => $sydney->longitude,
                'description' => 'Container discharged and handed over to consignee agent.',
                'created_by' => $operator->id,
            ]
        );

        // Resolved exception for Shipment 3
        ShipmentException::firstOrCreate(
            ['shipment_id' => $shipment3->id, 'exception_type' => 'DOCUMENTATION_ISSUE'],
            [
                'severity' => 'LOW',
                'status' => 'RESOLVED',
                'description' => 'Australian biosecurity declaration required updated fumigation certificate timestamp.',
                'detected_at' => Carbon::now()->subDays(10),
                'resolved_at' => Carbon::now()->subDays(9),
                'resolution_notes' => 'Updated fumigation e-certificate provided by Singapore certifier and verified by border control.',
                'created_by' => $operator->id,
                'resolved_by' => $operator->id,
            ]
        );

        // Scenario 4: A freshly created shipment
        Shipment::firstOrCreate(
            ['shipment_number' => 'CT-202611-D1099'],
            [
                'customer_id' => $customer2->id,
                'carrier_id' => $dhl->id,
                'origin_id' => $jakarta->id,
                'destination_id' => $singapore->id,
                'current_location_id' => $jakarta->id,
                'cargo_type' => 'Specialty Coffee Beans & Cocoa',
                'weight' => 4500.00,
                'volume' => 12.00,
                'expected_departure' => Carbon::now()->addDays(2),
                'expected_arrival' => Carbon::now()->addDays(5),
                'estimated_arrival' => Carbon::now()->addDays(5),
                'current_status' => 'CREATED',
                'delay_status' => 'ON_TIME',
                'delay_severity' => null,
                'delay_duration_minutes' => 0,
                'delay_reason' => 'Shipment is operating on schedule.',
                'current_latitude' => $jakarta->latitude,
                'current_longitude' => $jakarta->longitude,
                'notes' => 'FCL dry container, moisture absorbers included.',
            ]
        );

        // Notifications (Slide 10)
        Notification::firstOrCreate(
            ['title' => 'Shipment Alert: CUSTOMS_HOLD', 'user_id' => $customer1->id],
            [
                'message' => 'An operational exception was flagged on shipment CT-202611-A8912: Suez maritime authority verification.',
                'type' => 'exception_alert',
                'link' => '/shipments/' . $shipment1->id,
            ]
        );
        Notification::firstOrCreate(
            ['title' => 'Shipment Delivered: CT-202611-C7733', 'user_id' => $customer1->id],
            [
                'message' => 'Your shipment CT-202611-C7733 has been successfully delivered at Port Botany (Sydney).',
                'type' => 'shipment_status',
                'link' => '/shipments/' . $shipment3->id,
                'read_at' => Carbon::now()->subHours(6),
            ]
        );
        Notification::firstOrCreate(
            ['title' => 'Severe Weather Alert: CT-202611-B4421', 'user_id' => $customer2->id],
            [
                'message' => 'Delay detected on shipment CT-202611-B4421 due to tropical depression in Northwest Pacific.',
                'type' => 'delay_alert',
                'link' => '/shipments/' . $shipment2->id,
            ]
        );

        // Audit Logs (Slide 10)
        AuditLog::create([
            'user_id' => $operator->id,
            'action' => 'created_shipment',
            'auditable_type' => Shipment::class,
            'auditable_id' => $shipment1->id,
            'old_values' => null,
            'new_values' => ['shipment_number' => $shipment1->shipment_number, 'status' => 'CREATED'],
            'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64)',
            'created_at' => Carbon::now()->subDays(11),
        ]);
        AuditLog::create([
            'user_id' => $operator->id,
            'action' => 'logged_shipment_exception',
            'auditable_type' => ShipmentException::class,
            'auditable_id' => 1,
            'old_values' => null,
            'new_values' => ['exception_type' => 'CUSTOMS_HOLD', 'severity' => 'HIGH'],
            'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64)',
            'created_at' => Carbon::now()->subHours(14),
        ]);
    }
}
