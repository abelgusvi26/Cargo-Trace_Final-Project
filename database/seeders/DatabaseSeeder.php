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
        $admin = User::updateOrCreate(
            ['email' => 'admin@cargotrace.test'],
            [
                'name' => 'Abel Gusvi Pratama',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'company' => 'Talamau Logistic Global HQ',
                'phone' => '+62-811-000-001',
            ]
        );

        $operator = User::updateOrCreate(
            ['email' => 'operator@cargotrace.test'],
            [
                'name' => 'Budi Santoso',
                'password' => Hash::make('password'),
                'role' => 'operator',
                'company' => 'Talamau Logistic Hub Padang',
                'phone' => '+62-811-000-002',
            ]
        );

        $operatorMy = User::updateOrCreate(
            ['email' => 'operator.my@cargotrace.test'],
            [
                'name' => 'Farhan Azman (Malaysia Agent)',
                'password' => Hash::make('password'),
                'role' => 'operator',
                'company' => 'Talamau Logistics (M) Sdn. Bhd. (Port Klang Hub)',
                'phone' => '+60-3-3168-8888',
            ]
        );

        $customer1 = User::updateOrCreate(
            ['email' => 'customer@cargotrace.test'],
            [
                'name' => 'Ujang Hernandes',
                'password' => Hash::make('password'),
                'role' => 'customer',
                'company' => 'PT Hernandes Minang Niaga',
                'phone' => '+62-812-345-6789',
            ]
        );

        $customer2 = User::updateOrCreate(
            ['email' => 'customer2@cargotrace.test'],
            [
                'name' => 'Sarah Jenkins (Customer)',
                'password' => Hash::make('password'),
                'role' => 'customer',
                'company' => 'Pacific Machinery Supplies',
                'phone' => '+1-415-555-0144',
            ]
        );

        // 2. Global Carriers (Sea & Air)
        $maersk = Carrier::updateOrCreate(
            ['code' => 'MAEU'],
            [
                'name' => 'Maersk Line',
                'transport_mode' => 'SEA',
                'contact_email' => 'support@maersk.com',
                'contact_phone' => '+45 33 63 33 63',
                'website' => 'https://www.maersk.com',
                'is_active' => true,
            ]
        );

        $msc = Carrier::updateOrCreate(
            ['code' => 'MSCU'],
            [
                'name' => 'MSC Mediterranean Shipping',
                'transport_mode' => 'SEA',
                'contact_email' => 'info@msc.com',
                'contact_phone' => '+41 22 703 8888',
                'website' => 'https://www.msc.com',
                'is_active' => true,
            ]
        );

        $cma = Carrier::updateOrCreate(
            ['code' => 'CMACGM'],
            [
                'name' => 'CMA CGM Logistics',
                'transport_mode' => 'SEA',
                'contact_email' => 'operations@cma-cgm.com',
                'contact_phone' => '+33 4 88 91 90 00',
                'website' => 'https://www.cma-cgm.com',
                'is_active' => true,
            ]
        );

        $garudaCargo = Carrier::updateOrCreate(
            ['code' => 'GIA-CARGO'],
            [
                'name' => 'Garuda Indonesia Cargo',
                'transport_mode' => 'AIR',
                'contact_email' => 'cargo@garuda-indonesia.com',
                'contact_phone' => '+62 21 2351 9999',
                'website' => 'https://cargo.garuda-indonesia.com',
                'is_active' => true,
            ]
        );

        $emiratesSky = Carrier::updateOrCreate(
            ['code' => 'UAE-SKY'],
            [
                'name' => 'Emirates SkyCargo',
                'transport_mode' => 'AIR',
                'contact_email' => 'skycargo@emirates.com',
                'contact_phone' => '+971 600 555555',
                'website' => 'https://www.skycargo.com',
                'is_active' => true,
            ]
        );

        $singaporeCargo = Carrier::updateOrCreate(
            ['code' => 'SQC'],
            [
                'name' => 'Singapore Airlines Cargo',
                'transport_mode' => 'AIR',
                'contact_email' => 'cargo@singaporeair.com.sg',
                'contact_phone' => '+65 6542 5588',
                'website' => 'https://www.siacargo.com',
                'is_active' => true,
            ]
        );

        // 3. Strategic Locations: Ports (Laut) & International Airports (Udara)
        $jakartaPort = Location::updateOrCreate(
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

        $surabayaPort = Location::updateOrCreate(
            ['code' => 'IDSUB-PRT'],
            [
                'name' => 'Port of Tanjung Perak',
                'type' => 'port',
                'city' => 'Surabaya',
                'country' => 'Indonesia',
                'latitude' => -7.1983,
                'longitude' => 112.7328,
                'timezone' => 'Asia/Jakarta',
            ]
        );

        $singaporePort = Location::updateOrCreate(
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

        $rotterdamPort = Location::updateOrCreate(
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

        $shanghaiPort = Location::updateOrCreate(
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

        $suezCanal = Location::updateOrCreate(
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

        $sydneyPort = Location::updateOrCreate(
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

        // Airports (Air Cargo Hubs)
        $jakartaAirport = Location::updateOrCreate(
            ['code' => 'IDCGK'],
            [
                'name' => 'Soekarno-Hatta Int Airport',
                'type' => 'airport',
                'city' => 'Tangerang / Jakarta',
                'country' => 'Indonesia',
                'latitude' => -6.1256,
                'longitude' => 106.6559,
                'timezone' => 'Asia/Jakarta',
            ]
        );

        $singaporeAirport = Location::updateOrCreate(
            ['code' => 'SGSIN-AIR'],
            [
                'name' => 'Singapore Changi Airport',
                'type' => 'airport',
                'city' => 'Singapore',
                'country' => 'Singapore',
                'latitude' => 1.3644,
                'longitude' => 103.9915,
                'timezone' => 'Asia/Singapore',
            ]
        );

        $dubaiAirport = Location::updateOrCreate(
            ['code' => 'AEDXB'],
            [
                'name' => 'Dubai Int Airport Cargo Mega Terminal',
                'type' => 'airport',
                'city' => 'Dubai',
                'country' => 'United Arab Emirates',
                'latitude' => 25.2532,
                'longitude' => 55.3657,
                'timezone' => 'Asia/Dubai',
            ]
        );

        $amsterdamAirport = Location::updateOrCreate(
            ['code' => 'NLAMS'],
            [
                'name' => 'Amsterdam Airport Schiphol',
                'type' => 'airport',
                'city' => 'Amsterdam',
                'country' => 'Netherlands',
                'latitude' => 52.3105,
                'longitude' => 4.7683,
                'timezone' => 'Europe/Amsterdam',
            ]
        );

        $incheonAirport = Location::updateOrCreate(
            ['code' => 'KRICN'],
            [
                'name' => 'Incheon Int Airport Air Cargo Center',
                'type' => 'airport',
                'city' => 'Incheon / Seoul',
                'country' => 'South Korea',
                'latitude' => 37.4602,
                'longitude' => 126.4407,
                'timezone' => 'Asia/Seoul',
            ]
        );

        // Sumatera Barat & Malaysia Hubs (Talamau Logistic Cargo Strategic Network)
        $telukBayurPort = Location::updateOrCreate(
            ['code' => 'IDTBY'],
            [
                'name' => 'Pelabuhan Teluk Bayur',
                'type' => 'port',
                'city' => 'Padang, Sumatera Barat',
                'country' => 'Indonesia',
                'latitude' => -0.9994,
                'longitude' => 100.3789,
                'timezone' => 'Asia/Jakarta',
            ]
        );

        $minangkabauAirport = Location::updateOrCreate(
            ['code' => 'IDPDG-AIR'],
            [
                'name' => 'Bandara Internasional Minangkabau (BIM)',
                'type' => 'airport',
                'city' => 'Padang Pariaman, Sumatera Barat',
                'country' => 'Indonesia',
                'latitude' => -0.7872,
                'longitude' => 100.2806,
                'timezone' => 'Asia/Jakarta',
            ]
        );

        $portKlang = Location::updateOrCreate(
            ['code' => 'MYPKG'],
            [
                'name' => 'Port Klang (Pelabuhan Klang)',
                'type' => 'port',
                'city' => 'Selangor / Kuala Lumpur',
                'country' => 'Malaysia',
                'latitude' => 2.9999,
                'longitude' => 101.3928,
                'timezone' => 'Asia/Kuala_Lumpur',
            ]
        );

        $kliaAirport = Location::updateOrCreate(
            ['code' => 'MYKUL-AIR'],
            [
                'name' => 'Kuala Lumpur International Airport (KLIA)',
                'type' => 'airport',
                'city' => 'Sepang / Kuala Lumpur',
                'country' => 'Malaysia',
                'latitude' => 2.7456,
                'longitude' => 101.7099,
                'timezone' => 'Asia/Kuala_Lumpur',
            ]
        );

        // 4. Seed Scenarios (Laut & Udara)

        // Scenario 1: JALUR LAUT (Sea Freight 🚢) - Jakarta Port -> Rotterdam Port via Suez
        // Status: IN_TRANSIT with WEATHER_HOLD (Peringatan Cuaca Buruk -> Ditunda Sementara)
        $shipment1 = Shipment::updateOrCreate(
            ['shipment_number' => 'CT-202611-A8912'],
            [
                'customer_id' => $customer1->id,
                'carrier_id' => $maersk->id,
                'origin_id' => $jakartaPort->id,
                'destination_id' => $rotterdamPort->id,
                'current_location_id' => $suezCanal->id,
                'cargo_type' => 'Industrial Electronics & Sensor Kits',
                'transport_mode' => 'SEA',
                'weight' => 14250.00,
                'volume' => 48.50,
                'total_cost' => 14250.00 * 25000,
                'expected_departure' => Carbon::now()->subDays(10),
                'expected_arrival' => Carbon::now()->addDays(4),
                'actual_departure' => Carbon::now()->subDays(10)->addHours(2),
                'estimated_arrival' => Carbon::now()->addDays(5)->addHours(8),
                'current_status' => 'IN_TRANSIT',
                'delay_status' => 'DELAYED',
                'delay_severity' => 'HIGH',
                'delay_duration_minutes' => 1920,
                'delay_reason' => 'Estimated arrival exceeds expected arrival by 32.0 hours (Delay severity: HIGH, threshold: 12h).',
                'weather_safety_status' => 'WEATHER_HOLD',
                'weather_note' => 'Peringatan badai laut di Terusan Suez & Laut Merah (angin kencang 54 km/jam). Kapal berlabuh sementara di koridor Port Said demi keselamatan.',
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
                'location_name' => $jakartaPort->name,
                'location_id' => $jakartaPort->id,
                'latitude' => $jakartaPort->latitude,
                'longitude' => $jakartaPort->longitude,
                'description' => 'Shipment booking confirmed and container prepared.',
                'created_by' => $operator->id,
            ]
        );
        TrackingEvent::firstOrCreate(
            ['shipment_id' => $shipment1->id, 'event_type' => 'BOOKED'],
            [
                'status' => 'BOOKED',
                'event_time' => Carbon::now()->subDays(10)->subHours(12),
                'location_name' => $jakartaPort->name,
                'location_id' => $jakartaPort->id,
                'latitude' => $jakartaPort->latitude,
                'longitude' => $jakartaPort->longitude,
                'description' => 'Vessel space allocated on Maersk Mc-Kinney Moller.',
                'created_by' => $operator->id,
            ]
        );
        TrackingEvent::firstOrCreate(
            ['shipment_id' => $shipment1->id, 'event_type' => 'PICKED_UP'],
            [
                'status' => 'PICKED_UP',
                'event_time' => Carbon::now()->subDays(10),
                'location_name' => $jakartaPort->name,
                'location_id' => $jakartaPort->id,
                'latitude' => $jakartaPort->latitude,
                'longitude' => $jakartaPort->longitude,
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
                'description' => 'Vessel queued at south entrance of Suez Canal (Weather Hold applied).',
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

        // Scenario 2: JALUR UDARA (Air Freight ✈️) - Soekarno-Hatta (CGK) -> Amsterdam Schiphol (AMS) via Dubai
        // Status: IN_TRANSIT with CLEAR_TO_PROCEED (Cuaca Aman -> Perjalanan Dilanjutkan)
        $shipment2 = Shipment::updateOrCreate(
            ['shipment_number' => 'CT-202611-B4421'],
            [
                'customer_id' => $customer2->id,
                'carrier_id' => $emiratesSky->id,
                'origin_id' => $jakartaAirport->id,
                'destination_id' => $amsterdamAirport->id,
                'current_location_id' => $dubaiAirport->id,
                'cargo_type' => 'Pharmaceutical Vaccines & Precision Avionics',
                'transport_mode' => 'AIR',
                'weight' => 4500.00,
                'volume' => 18.20,
                'total_cost' => 4500.00 * 85000,
                'expected_departure' => Carbon::now()->subDays(2),
                'expected_arrival' => Carbon::now()->addDays(2),
                'actual_departure' => Carbon::now()->subDays(2),
                'estimated_arrival' => Carbon::now()->addDays(2),
                'current_status' => 'IN_TRANSIT',
                'delay_status' => 'ON_TIME',
                'delay_severity' => null,
                'delay_duration_minutes' => 0,
                'delay_reason' => 'Air cargo on-track according to schedule.',
                'weather_safety_status' => 'CLEAR_TO_PROCEED',
                'weather_note' => 'Kondisi cuaca penerbangan aman & cerah (kecepatan angin 15 km/jam, jarak pandang optimal > 10 km). Pesawat kargo melaju aktif.',
                'current_latitude' => 25.2532,
                'current_longitude' => 55.3657,
                'notes' => 'Temperature-controlled ULD containers (+2C to +8C). Deliver to Schiphol Pharma Zone.',
            ]
        );

        ShipmentItem::firstOrCreate(
            ['shipment_id' => $shipment2->id, 'item_name' => 'Cold-Chain Vaccine Vials'],
            ['quantity' => 1500, 'weight' => 2500.00, 'volume' => 10.0, 'dimensions' => '120x80x100 cm']
        );
        ShipmentItem::firstOrCreate(
            ['shipment_id' => $shipment2->id, 'item_name' => 'Avionics Navigation Sensors'],
            ['quantity' => 40, 'weight' => 2000.00, 'volume' => 8.2, 'dimensions' => '60x60x60 cm']
        );

        TrackingEvent::firstOrCreate(
            ['shipment_id' => $shipment2->id, 'event_type' => 'CREATED'],
            [
                'status' => 'CREATED',
                'event_time' => Carbon::now()->subDays(3),
                'location_name' => $jakartaAirport->name,
                'location_id' => $jakartaAirport->id,
                'latitude' => $jakartaAirport->latitude,
                'longitude' => $jakartaAirport->longitude,
                'description' => 'Airway Bill issued and temperature validation completed.',
                'created_by' => $operator->id,
            ]
        );
        TrackingEvent::firstOrCreate(
            ['shipment_id' => $shipment2->id, 'event_type' => 'PICKED_UP'],
            [
                'status' => 'PICKED_UP',
                'event_time' => Carbon::now()->subDays(2),
                'location_name' => $jakartaAirport->name,
                'location_id' => $jakartaAirport->id,
                'latitude' => $jakartaAirport->latitude,
                'longitude' => $jakartaAirport->longitude,
                'description' => 'ULD containers loaded onto Emirates SkyCargo Boeing 777-200F (Flight EK9234).',
                'created_by' => $operator->id,
            ]
        );
        TrackingEvent::firstOrCreate(
            ['shipment_id' => $shipment2->id, 'event_type' => 'IN_TRANSIT'],
            [
                'status' => 'IN_TRANSIT',
                'event_time' => Carbon::now()->subHours(12),
                'location_name' => $dubaiAirport->name,
                'location_id' => $dubaiAirport->id,
                'latitude' => $dubaiAirport->latitude,
                'longitude' => $dubaiAirport->longitude,
                'description' => 'Transit cargo processing and refueling at Dubai Mega Terminal. Cleared to proceed to Schiphol.',
                'created_by' => $operator->id,
            ]
        );

        // Scenario 3: JALUR LAUT (Sea Freight 🚢) - Singapore -> Sydney
        $shipment3 = Shipment::updateOrCreate(
            ['shipment_number' => 'CT-202611-C7733'],
            [
                'customer_id' => $customer1->id,
                'carrier_id' => $cma->id,
                'origin_id' => $singaporePort->id,
                'destination_id' => $sydneyPort->id,
                'current_location_id' => $sydneyPort->id,
                'cargo_type' => 'Medical Diagnostic Equipment',
                'transport_mode' => 'SEA',
                'weight' => 5800.00,
                'volume' => 18.20,
                'total_cost' => 5800.00 * 25000,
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
                'weather_safety_status' => 'CLEAR_TO_PROCEED',
                'weather_note' => 'Kondisi laut tenang (angin 12 km/jam). Kargo telah tiba dengan selamat di pelabuhan tujuan.',
                'current_latitude' => $sydneyPort->latitude,
                'current_longitude' => $sydneyPort->longitude,
                'notes' => 'Temperature-controlled container. Deliver to Sydney General Hospital.',
            ]
        );

        // Scenario 4: JALUR UDARA (Air Freight ✈️) - Jakarta Airport -> Incheon Airport
        $shipment4 = Shipment::updateOrCreate(
            ['shipment_number' => 'CT-202611-D1099'],
            [
                'customer_id' => $customer2->id,
                'carrier_id' => $garudaCargo->id,
                'origin_id' => $jakartaAirport->id,
                'destination_id' => $incheonAirport->id,
                'current_location_id' => $jakartaAirport->id,
                'cargo_type' => 'Consumer Electronics & Display Units',
                'transport_mode' => 'AIR',
                'weight' => 2800.00,
                'volume' => 12.00,
                'total_cost' => 2800.00 * 85000,
                'expected_departure' => Carbon::now()->addDays(1),
                'expected_arrival' => Carbon::now()->addDays(2),
                'current_status' => 'BOOKED',
                'delay_status' => 'ON_TIME',
                'weather_safety_status' => 'CLEAR_TO_PROCEED',
                'weather_note' => 'Prakiraan cuaca rute udara Pasifik Barat aman. Pesawat kargo siap lepas landas sesuai jadwal.',
                'current_latitude' => $jakartaAirport->latitude,
                'current_longitude' => $jakartaAirport->longitude,
                'notes' => 'Direct cargo flight GA-878.',
            ]
        );

        // Scenario 5: JALUR LAUT (Sea Freight 🚢) - Pelabuhan Teluk Bayur (Padang, Sumbar) -> Port Klang (Malaysia)
        $shipment5 = Shipment::updateOrCreate(
            ['shipment_number' => 'CT-202611-TBYKLG'],
            [
                'customer_id' => $customer1->id,
                'carrier_id' => $cma->id,
                'origin_id' => $telukBayurPort->id,
                'destination_id' => $portKlang->id,
                'current_location_id' => $portKlang->id,
                'cargo_type' => 'Komoditas Kopi Arabika Solok Minang & Hasil Rempah Sumatera',
                'transport_mode' => 'SEA',
                'weight' => 18500.00,
                'volume' => 42.50,
                'total_cost' => 18500.00 * 25000,
                'payment_status' => 'PAID',
                'payment_method' => 'VA_MANDIRI',
                'payment_reference' => 'PAY-20261127-TBY01',
                'paid_at' => Carbon::now()->subDays(2),
                'expected_departure' => Carbon::now()->subDays(3),
                'expected_arrival' => Carbon::now()->addDays(1),
                'actual_departure' => Carbon::now()->subDays(3)->addHours(1),
                'estimated_arrival' => Carbon::now()->addDays(1),
                'current_status' => 'IN_TRANSIT',
                'delay_status' => 'ON_TIME',
                'delay_severity' => null,
                'delay_duration_minutes' => 0,
                'delay_reason' => 'Pelayaran kapal kargo kontainer beroperasi tepat waktu.',
                'weather_safety_status' => 'CLEAR_TO_PROCEED',
                'weather_note' => 'Prakiraan cuaca perairan pesisir barat Sumatera & Selat Malaka aman terkendali (angin 14 km/jam). Kapal berlayar lancar menuju Port Klang.',
                'current_latitude' => 1.8500,
                'current_longitude' => 101.9000,
                'notes' => 'Rute ekspor maritim strategis: Pelabuhan Teluk Bayur (Padang, Sumbar) menuju Port Klang (Malaysia) via Selat Malaka.',
            ]
        );

        TrackingEvent::firstOrCreate(
            ['shipment_id' => $shipment5->id, 'event_type' => 'CREATED'],
            [
                'status' => 'CREATED',
                'event_time' => Carbon::now()->subDays(4),
                'location_name' => $telukBayurPort->name,
                'location_id' => $telukBayurPort->id,
                'latitude' => $telukBayurPort->latitude,
                'longitude' => $telukBayurPort->longitude,
                'description' => 'Booking kargo ekspor rempah & kopi diterbitkan di Pelabuhan Teluk Bayur, Padang.',
                'created_by' => $operator->id,
            ]
        );
        TrackingEvent::firstOrCreate(
            ['shipment_id' => $shipment5->id, 'event_type' => 'PICKED_UP'],
            [
                'status' => 'PICKED_UP',
                'event_time' => Carbon::now()->subDays(3)->addHours(1),
                'location_name' => $telukBayurPort->name,
                'location_id' => $telukBayurPort->id,
                'latitude' => $telukBayurPort->latitude,
                'longitude' => $telukBayurPort->longitude,
                'description' => 'Kontainer dimuat ke kapal kargo di dermaga Teluk Bayur dan lepas tali jangkar.',
                'created_by' => $operator->id,
            ]
        );
        TrackingEvent::firstOrCreate(
            ['shipment_id' => $shipment5->id, 'event_type' => 'IN_TRANSIT'],
            [
                'status' => 'IN_TRANSIT',
                'event_time' => Carbon::now()->subDays(1),
                'location_name' => 'Selat Malaka - Waypoint Maritim Port Klang',
                'latitude' => 1.8500,
                'longitude' => 101.9000,
                'description' => 'Kapal sedang melintasi jalur laut Selat Malaka mendekati perairan Port Klang Selangor Malaysia.',
                'created_by' => $operator->id,
            ]
        );

        // Scenario 6: JALUR UDARA (Air Freight ✈️) - Bandara Internasional Minangkabau (Padang) -> Kuala Lumpur Int Airport (KLIA)
        $shipment6 = Shipment::updateOrCreate(
            ['shipment_number' => 'CT-202611-BIMKUL'],
            [
                'customer_id' => $customer1->id,
                'carrier_id' => $garudaCargo->id,
                'origin_id' => $minangkabauAirport->id,
                'destination_id' => $kliaAirport->id,
                'current_location_id' => $minangkabauAirport->id,
                'cargo_type' => 'Tekstil Bordir Songket Silungkang Minang & Komponen Elektronik',
                'transport_mode' => 'AIR',
                'weight' => 1250.00,
                'volume' => 6.80,
                'total_cost' => 1250.00 * 85000,
                'payment_status' => 'PAID',
                'payment_method' => 'QRIS',
                'payment_reference' => 'PAY-20261127-BIM02',
                'paid_at' => Carbon::now()->subHours(6),
                'expected_departure' => Carbon::now()->subHours(1),
                'expected_arrival' => Carbon::now()->addHours(2),
                'actual_departure' => Carbon::now()->subHours(1),
                'estimated_arrival' => Carbon::now()->addHours(2),
                'current_status' => 'IN_TRANSIT',
                'delay_status' => 'ON_TIME',
                'weather_safety_status' => 'CLEAR_TO_PROCEED',
                'weather_note' => 'Koridor udara rute Padang (BIM) ke Kuala Lumpur (KLIA) cerah berawan, kecepatan angin 16 km/jam, visibilitas 10 km. Pesawat kargo melaju aktif di ketinggian jelajah FL280.',
                'current_latitude' => 1.0500,
                'current_longitude' => 101.1000,
                'notes' => 'Penerbangan kargo internasional langsung: BIM Padang menuju KLIA Sepang Malaysia.',
            ]
        );

        TrackingEvent::firstOrCreate(
            ['shipment_id' => $shipment6->id, 'event_type' => 'CREATED'],
            [
                'status' => 'CREATED',
                'event_time' => Carbon::now()->subHours(8),
                'location_name' => $minangkabauAirport->name,
                'location_id' => $minangkabauAirport->id,
                'latitude' => $minangkabauAirport->latitude,
                'longitude' => $minangkabauAirport->longitude,
                'description' => 'Air Waybill resmi diterbitkan di Terminal Kargo Bandara Minangkabau Padang.',
                'created_by' => $operator->id,
            ]
        );
        TrackingEvent::firstOrCreate(
            ['shipment_id' => $shipment6->id, 'event_type' => 'BOOKED'],
            [
                'status' => 'BOOKED',
                'event_time' => Carbon::now()->subHours(6),
                'location_name' => $minangkabauAirport->name,
                'location_id' => $minangkabauAirport->id,
                'latitude' => $minangkabauAirport->latitude,
                'longitude' => $minangkabauAirport->longitude,
                'description' => 'Palet kargo telah lolos x-ray pabean bandara dan siap dimuat ke pesawat kargo.',
                'created_by' => $operator->id,
            ]
        );
        TrackingEvent::firstOrCreate(
            ['shipment_id' => $shipment6->id, 'event_type' => 'IN_TRANSIT'],
            [
                'status' => 'IN_TRANSIT',
                'event_time' => Carbon::now()->subHours(1),
                'location_name' => 'Koridor Udara Selat Malaka (Cruising FL280)',
                'latitude' => 1.0500,
                'longitude' => 101.1000,
                'description' => 'Pesawat kargo Boeing 737-800F Garuda Cargo terbang di jalur udara internasional menuju KLIA Sepang.',
                'created_by' => $operator->id,
            ]
        );

        // Checkpoints for Shipment 3 (Laut 🚢 - Singapore to Sydney)
        TrackingEvent::firstOrCreate(
            ['shipment_id' => $shipment3->id, 'event_type' => 'CREATED'],
            [
                'status' => 'CREATED',
                'event_time' => Carbon::now()->subDays(14),
                'location_name' => $singaporePort->name,
                'location_id' => $singaporePort->id,
                'latitude' => $singaporePort->latitude,
                'longitude' => $singaporePort->longitude,
                'description' => 'Consignment cleared Singapore export checks.',
                'created_by' => $operator->id,
            ]
        );
        TrackingEvent::firstOrCreate(
            ['shipment_id' => $shipment3->id, 'event_type' => 'PICKED_UP'],
            [
                'status' => 'PICKED_UP',
                'event_time' => Carbon::now()->subDays(12),
                'location_name' => $singaporePort->name,
                'location_id' => $singaporePort->id,
                'latitude' => $singaporePort->latitude,
                'longitude' => $singaporePort->longitude,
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
                'location_name' => $sydneyPort->name,
                'location_id' => $sydneyPort->id,
                'latitude' => $sydneyPort->latitude,
                'longitude' => $sydneyPort->longitude,
                'description' => 'Container discharged and handed over to consignee agent at Port Botany.',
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
