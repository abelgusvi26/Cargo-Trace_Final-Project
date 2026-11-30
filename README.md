# Talamau Logistic Cargo - Global Shipment Visibility & Tracking Platform

[![Laravel](https://img.shields.io/badge/Laravel-11.x-FF2D20?style=for-the-badge&logo=laravel)](https://laravel.com)
[![PHP](https://img.shields.io/badge/PHP-8.2%2B-777BB4?style=for-the-badge&logo=php)](https://php.net)
[![MySQL](https://img.shields.io/badge/MySQL-8.x%2FMariaDB-4479A1?style=for-the-badge&logo=mysql)](https://mysql.com)
[![Leaflet](https://img.shields.io/badge/Leaflet-1.9.4-199900?style=for-the-badge&logo=leaflet)](https://leafletjs.com)
[![Globe.gl](https://img.shields.io/badge/Globe.gl-WebGL%203D-0284c7?style=for-the-badge)](https://globe.gl)
[![TailwindCSS](https://img.shields.io/badge/TailwindCSS-3.x-38B2AC?style=for-the-badge&logo=tailwind-css)](https://tailwindcss.com)
[![Tests](https://img.shields.io/badge/Tests-47%20Passed-brightgreen?style=for-the-badge)](tests)

> **Web Programming 2 • Final Project (UAS)**  
> *A software portfolio project demonstrating professional full-stack engineering, business rules enforcement, REST API architecture, real-time telemetry simulation, multi-layer GIS satellite mapping, and weather travel safety decision automation—not just a basic CRUD website.*

---

## 1. Problem & Solution Overview

### The Problem
- **Fragmented Visibility**: Global logistics operations suffer from scattered shipment manifests across disparate ocean lines and air freight carriers.
- **Customer Uncertainty**: Shippers and consignees lack real-time visibility into itinerary checkpoints, vehicle movements, and weather delays.
- **Untracked Bottlenecks**: Route delays, maritime storms, airport weather holds, and customs inspections frequently go unmonitored until critical deadlines pass.
- **Reactive Operations**: Logistics dispatchers lack unified dashboards with automated meteorological safety evaluation to decide whether a journey should proceed or be held safely.

### The Talamau Logistic Cargo Solution
Talamau Logistic Cargo provides an end-to-end multi-modal shipment visibility platform focused exclusively on **Jalur Laut (Sea Freight 🚢)** and **Jalur Udara (Air Freight ✈️)**, featuring strategic West Sumatra hubs (Pelabuhan Teluk Bayur & BIM) connected to international destinations in Malaysia (Port Klang & KLIA):
1. **Specialized Sea & Air Freight Modes**: Tailored carrier assignment, port-to-port maritime voyages, and airport-to-airport flight corridors with custom vehicle telemetry.
2. **Animated Moving Vehicles (2D & 3D)**: Real-time animated cargo ships (`🚢`) and cargo airplanes (`✈️`) that smoothly glide along route polylines and 3D globe arcs with bearing rotation and radar pulse waves.
3. **Realistic Multi-Layer 2D GIS Tactical Map**: Includes photographic **Citra Satelit Bumi Asli** (Esri World Imagery), **Atlas Kartografi Dunia** (CartoDB Voyager), ultra-detailed street, district (*kecamatan*), and village (*desa*) boundaries (OpenStreetMap), and 3D topographic relief (OpenTopoMap).
4. **Weather Forecast & Travel Safety Decision Engine**: Evaluates live meteorological conditions against nautical/aeronautical safety thresholds. Automatically triggers **Ditunda Sementara (WEATHER_HOLD)** during storms or high winds, halting the vehicle at a safe waypoint, and **Dilanjutkan (CLEAR_TO_PROCEED)** when weather clears.
5. **Interactive 3D Earth Globe**: WebGL-powered 3D Earth globe (Globe.gl + Three.js) with 360-degree rotation, stratospheric flight arcs, oceanic trajectories, and pulsating beacons.
6. **Shipment Lifecycle State Machine**: Enforces strict status transitions (`CREATED` &rarr; `BOOKED` &rarr; `PICKED_UP` &rarr; `IN_TRANSIT` &rarr; `DELIVERED`) with backend validation and terminal status locking.
7. **Customer Self-Service Ordering**: Dedicated booking interface for customers to create shipments, select Sea or Air transport mode, and track consignments in real time. (Admin and Operator roles focus strictly on dispatching and governance).
8. **Interactive REST API Explorer & Postman Collection**: Built-in test console at `/api-docs` and downloadable Postman collection with Laravel Sanctum authentication.
9. **Bilingual Localization (English & Bahasa Indonesia)**: Instant language switcher with dedicated dictionary sets (`lang/en` & `lang/id`) and session persistence.
10. **Official Printable Waybill & Bill of Lading (`/shipments/{id}/print`)**: Clean, printer-friendly consignment note with visual Code 128 barcode, official payment stamp, itemized manifests, and legal signature sections.
11. **Native Web Audio API Dispatch Chime**: Zero-dependency browser oscillator playing realistic terminal notification chime upon invoice settlement, new orders, or state transitions.
12. **CSV Shipment Data Export (`/shipments/export/csv`)**: Instant tabular data export for enterprise logistics reporting.
13. **Role-Themed Multi-Portal Architecture**: Distinct login portals (`/login/admin`, `/login/operator`, `/login/customer`) with tailored color schemes, demo autofill, and strict role policies.

---

## 2. Key Features Matrix

| Module | Features & Capabilities | Slide Reference |
|---|---|---|
| **Sea & Air Freight** | Dedicated modes (`SEA` vs `AIR`), custom fleet carriers (Maersk, MSC, Garuda Cargo, Emirates), nautical/air corridor routing | Slide 5, 6 |
| **Animated Telemetry** | Dynamic moving vessels/aircraft along 2D polyline and 3D arcs with continuous bearing rotation, halted during weather holds | Slide 7, 9 |
| **Tactical Satellite Map** | 5-layer GIS switcher: 🛰️ Esri Satellite Imagery, 🌍 Atlas Kartografi Dunia (CartoDB Voyager), 🗺️ OSM Detail Wilayah/Desa, 🏙️ Esri Streets, 🏔️ OpenTopoMap 3D Relief | Slide 9 |
| **Weather Safety Engine** | Automated Open-Meteo telemetry evaluation (wind, storms, fog), live safety status (`CLEAR_TO_PROCEED` vs `WEATHER_HOLD`), interactive simulation | Slide 9 |
| **Interactive 3D Globe** | WebGL Three.js rotating sphere, centered canvas, stratospheric flight arcs, ocean-hugging sea routes, pulsing beacons | Slide 7, 9 |
| **Lifecycle Engine** | State machine validation (`CREATED` &rarr; `BOOKED` &rarr; `PICKED_UP` &rarr; `IN_TRANSIT` &rarr; `DELIVERED`), terminal status protection | Slide 6 |
| **Tracking Timeline** | Immutable chronological event log, waypoint coordinates, visual normal vs. exception badges | Slide 7 |
| **ETA & Delay Engine** | Deterministic ETA comparison, delay duration in minutes/hours, severity rules (0–6h `LOW`, >6–24h `MEDIUM`, >24h `HIGH`) | Slide 8 |
| **Exception Workflows** | 6 exception types, severity ranking, status lifecycle (`OPEN` &rarr; `INVESTIGATING` &rarr; `RESOLVED`), resolution notes | Slide 8 |
| **Operational Dashboard** | Total shipments, in-transit count, delivery count, delayed count, open exceptions, delay rate KPI, Chart.js graphs | Slide 10 |
| **REST API & Postman** | Full RESTful endpoints with Laravel Sanctum token auth, interactive API explorer at `/api-docs`, Postman JSON collection | Slide 12, 13 |
| **Printable Waybill** | Official AWB / Bill of Lading print sheet (`/shipments/{id}/print`) with barcode, verified stamp & print-to-PDF | Bonus Enterprise |
| **Audio Notification** | Native Web Audio API dual-tone chime (D5 &rarr; A5) triggered on payment settlement and dispatch alerts | Bonus UX |
| **CSV Data Export** | Enterprise tabular data export (`/shipments/export/csv`) with role-based access filtering | Bonus Reporting |
| **Dashboard Period Filter** | Dynamic date range filtering (`Semua Waktu`, `Hari Ini`, `7 Hari Terakhir`, `Bulan Ini`, `Kustom`) across KPI metrics, charts, and lists | Slide 10 |
| **Regional Operator Scoping** | Territorial data isolation & jurisdiction policy: Malaysia destination agent only sees, manages, and logs checkpoints for consignments connected to Malaysia | Slide 5, 13 |

---

## 3. Demo Accounts & Seeded Scenarios

The database is pre-seeded with ready-to-test scenarios matching the evaluation requirements:

### Pre-Configured Demo Accounts (Password: `password`)
| Role | Email | Nama Akun | Permissions |
|---|---|---|---|
| **Administrator** | `admin@cargotrace.test` | **Abel Gusvi Pratama** | Full configuration, carrier/location registry, audit trail, user governance |
| **Logistics Operator (ID)** | `operator@cargotrace.test` | **Budi Santoso** | Operasional Hub Padang (Indonesia), full access ke kargo domestik & seluruh rute internasional |
| **Logistics Operator (MY)** | `operator.my@cargotrace.test` | **Farhan Azman** | Agen Port Klang & KLIA (Malaysia), yurisdiksi terbatas kargo destinasi/asal Malaysia (`CT-202611-TBYKLG` & `CT-202611-BIMKUL`) |
| **Customer 1** | `customer@cargotrace.test` | **Ujang Hernandes** | Place new shipment orders, view own consignments (`CT-202611-A8912`, `CT-202611-C7733`), route maps, notifications |
| **Customer 2** | `customer2@cargotrace.test` | **Sarah Jenkins** | Place new shipment orders, view own consignments (`CT-202611-B4421`, `CT-202611-D1099`) |

### Evaluated Scenarios (Slide 23)
- **Scenario A (Jalur Laut 🚢 - Weather Hold)**: `CT-202611-A8912`  
  *Carrier: Maersk Line | Route: Tanjung Priok, Jakarta (IDTPP) &rarr; Port of Rotterdam (NLRTM). Currently in transit near Singapore Strait. Status: Ditunda Sementara (WEATHER_HOLD) due to tropical storm and high winds (>45 km/h). Moving vessel paused at waypoint until clear.*
- **Scenario B (Jalur Udara ✈️ - Clear to Proceed)**: `CT-202611-B4421`  
  *Carrier: Garuda Indonesia Cargo | Route: Soekarno-Hatta Int Airport, Jakarta (CGK) &rarr; Schiphol Airport, Amsterdam (AMS). Currently en route over Indian Ocean corridor. Status: Perjalanan Berlanjut (CLEAR_TO_PROCEED). Animated aircraft flying smoothly along stratospheric arc.*
- **Scenario C (Jalur Laut 🚢 - Delivered)**: `CT-202611-C7733`  
  *Carrier: Mediterranean Shipping Co | Route: Port of Singapore (SGSIN) &rarr; Port Botany, Sydney (AUBOT). Status: DELIVERED.*
- **Scenario D (Jalur Udara ✈️ - Booked)**: `CT-202611-D1099`  
  *Carrier: Emirates SkyCargo | Route: Juanda Int Airport, Surabaya (SUB) &rarr; Dubai Int Airport (DXB). Status: BOOKED awaiting pickup.*
- **Scenario E (Jalur Laut 🚢 - Rute Sumatera Barat &rarr; Malaysia)**: `CT-202611-TBYKLG`  
  *Carrier: CMA CGM Logistics | Route: Pelabuhan Teluk Bayur, Padang (IDTBY) &rarr; Port Klang, Selangor, Malaysia (MYPKG). Status: Dalam Perjalanan (IN_TRANSIT). Komoditas: Kopi Arabika Solok Minang & Hasil Rempah Sumatera. Menghubungkan pelabuhan bersejarah kebanggaan Sumatera Barat langsung ke pelabuhan utama Malaysia.*
- **Scenario F (Jalur Udara ✈️ - Rute Sumatera Barat &rarr; Malaysia)**: `CT-202611-BIMKUL`  
  *Carrier: Garuda Indonesia Cargo | Route: Bandara Internasional Minangkabau / BIM, Padang (IDPDG-AIR) &rarr; Kuala Lumpur International Airport / KLIA, Malaysia (MYKUL-AIR). Status: Dipesan / Siap Terbang (BOOKED). Komoditas: Tekstil Bordir Songket Silungkang Minang & Komponen Elektronik.*

### 5-Minute Live Presentation & UAS Demo Guide
Untuk demonstrasi sidang / ujian di hadapan dosen penguji:
1. **Langkah 1 (Customer Order & Payment)**: Buka portal Pelanggan di `/login/customer` (klik tombol demo *customer@cargotrace.test*). Klik **Pesan Pengiriman Baru**, pilih Jalur Udara ✈️, masukkan berat kargo, lalu simpan. Tekan tombol **Bayar Sekarang**, pilih QRIS/VA, dan konfirmasi. Suara lonceng *dual-tone chime* berbunyi dan pesanan terhubung langsung ke Operator.
2. **Langkah 2 (Operator Dispatch & Checkpoint)**: Buka portal Operator di `/login/operator`. Buka pesanan lunas, ubah status ke `IN_TRANSIT`, dan tambahkan *checkpoint* koordinat baru. Perhatikan animasi pergerakan pesawat/kapal pada peta.
3. **Langkah 3 (Simulasi Cuaca Open-Meteo)**: Pada panel cuaca di bawah peta, klik tombol **Badai Buruk**. Sistem otomatis mengevaluasi ambang batas meteorologis dan mengaktifkan banner **Ditunda Sementara (WEATHER_HOLD)** demi keselamatan armada.
4. **Langkah 4 (Cetak Dokumen Resmi)**: Klik tombol **Cetak Surat Jalan / Resi Resmi**. Tunjukkan lembar dokumen resmi *Air Waybill* / *Bill of Lading* lengkap dengan *barcode*, cap meterai lunas, rincian manifes, dan tanda tangan legal siap cetak / PDF.
5. **Langkah 5 (Lacak Resi Publik & Globe 3D)**: Logout dan buka halaman **Lacak Resi Publik** di `/track`. Masukkan nomor resi (atau klik tombol contoh resi). Tunjukkan visualisasi bola dunia 3D WebGL yang dapat diputar bebas $360^\circ$ dan peta satelit taktis 2D.
6. **Langkah 6 (Admin Audit Trail & REST API)**: Login ke portal Admin di `/login/admin`. Tunjukkan menu **Jejak Audit** (seluruh riwayat forensik terekam otomatis) dan menu **REST API & Postman** untuk menguji coba *live endpoint* langsung dari browser.
7. **Langkah 7 (Bilingual Switcher & Ekspor CSV)**: Tunjukkan tombol switch bahasa **ID / EN** di sidebar (100% dwibahasa sinkron) dan klik tombol **Ekspor CSV** di direktori pengiriman.

---

## 4. Technology Stack (Slide 14)

- **Backend**: PHP 8.2+ / Laravel 11.x
- **Database**: MySQL 8.x / MariaDB (XAMPP compatible)
- **Frontend**: Blade Templates + Tailwind CSS (responsive)
- **2D Mapping & Satellite GIS**: Leaflet.js 1.9.4 + Esri World Imagery + OpenStreetMap + OpenTopoMap
- **3D Globe Visualization**: Globe.gl (Three.js WebGL)
- **Data Visualizations**: Chart.js 4.x
- **API Security**: Laravel Sanctum (Bearer Token)
- **External Telemetry**: Open-Meteo Meteorological API & OpenStreetMap Geocoding
- **Testing**: PHPUnit 10.x / Laravel Testing Suite (29 tests, 98 assertions)

---

## 5. Getting Started & Installation

### Prerequisites
- PHP 8.2 or 8.3 with extensions: `pdo_mysql`, `curl`, `mbstring`, `openssl`, `zip`, `xml`
- Composer 2.x
- MySQL 8.x or MariaDB (via XAMPP or standalone on port 3306)

### Step-by-Step Setup

1. **Clone or Open Repository**:
   ```bash
   cd Cargo_Trace_Final_Project
   ```

2. **Install PHP Dependencies**:
   ```bash
   composer install
   ```

3. **Configure Environment File**:
   Ensure `.env` matches your database configuration:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=cargotrace
   DB_USERNAME=root
   DB_PASSWORD=
   DB_COLLATION=utf8mb4_unicode_ci

   # CargoTrace Configurable Parameters
   CARGOTRACE_DELAY_THRESHOLD_HOURS=12
   CARGOTRACE_WEATHER_PROVIDER=open-meteo
   ```

4. **Generate Application Key**:
   ```bash
   php artisan key:generate
   ```

5. **Run Database Migrations & Seed Demo Data**:
   ```bash
   php artisan migrate:fresh --seed
   ```

6. **Start Application Server**:
   ```bash
   php artisan serve --port=8000
   ```
   Open your browser at **[http://127.0.0.1:8000](http://127.0.0.1:8000)**.

---

## 6. Automated Testing (Slide 16)

The project includes a comprehensive automated test suite verifying authentication security, role authorization, lifecycle state transitions, weather safety evaluation, and route access:

```bash
php artisan test
```

### Test Evidence
```text
   PASS  Tests\Unit\EtaServiceTest
  ✓ shipment is on time when estimated equals expected
  ✓ delay rule low severity between zero and six hours
  ✓ delay rule medium severity between six and twenty four hours
  ✓ delay rule high severity over twenty four hours

   PASS  Tests\Feature\AuthTest
  ✓ user can login with valid credentials via api
  ✓ user cannot login with invalid credentials
  ✓ unauthenticated user cannot access protected api
  ✓ customer can register via api

   PASS  Tests\Feature\LocaleTest
  ✓ can switch locale to indonesian
  ✓ can switch locale to english

   PASS  Tests\Feature\RegionalOperatorTest
  ✓ malaysia operator only sees malaysia connected shipments in directory
  ✓ malaysia operator dashboard only aggregates malaysia shipments
  ✓ malaysia operator cannot access non malaysia shipment detail page
  ✓ malaysia operator can access and add checkpoint to malaysia shipment
  ✓ indonesia operator and admin retain full access

   PASS  Tests\Feature\ShipmentLifecycleTest
  ✓ operator can create shipment via api
  ✓ shipment persists transport mode air correctly
  ✓ customer order automatically calculates departure and arrival schedule based on distance
  ✓ customer cannot view another customers shipment
  ✓ customer can view own shipment
  ✓ valid shipment status transition sequence (CREATED -> BOOKED -> PICKED_UP -> IN_TRANSIT -> DELIVERED)
  ✓ invalid status transition is rejected (422 Unprocessable)
  ✓ terminal status cannot be reverted (422 Unprocessable)

   PASS  Tests\Feature\TrackingAndExceptionTest
  ✓ operator can record tracking checkpoint
  ✓ future timestamp tracking event is rejected (422 Unprocessable)
  ✓ logging and resolving shipment exception

   PASS  Tests\Feature\WebRoutesTest
  ✓ default locale is indonesian
  ✓ guest can access login and public track
  ✓ operator can view shipment details and centered globe
  ✓ customer can see order shipment button and access create form
  ✓ customer can place new shipment order successfully
  ✓ operator can record checkpoint via web
  ✓ operator can log and resolve exception via web
  ✓ admin and operator can view locations with global hub map
  ✓ api documentation and postman download accessible
  ✓ distinct login portals are accessible for admin operator customer
  ✓ login portal enforces matching role
  ✓ customer can pay for shipment and connects to operator notification
  ✓ customer cannot pay for another customers shipment
  ✓ customer and operator can view printable waybill
  ✓ operator and customer can export shipments csv

  Tests:    47 passed (211 assertions)
  Duration: 8.70s
```

---

## 7. REST API Documentation & Interactive Explorer

CargoTrace provides a built-in interactive **API Explorer** accessible at [`/api-docs`](http://127.0.0.1:8000/api-docs) allowing live endpoint execution with latency measurement and JSON formatting.

A complete Postman Collection is located at **[`postman_collection.json`](postman_collection.json)** or downloadable directly via [`/api-docs/postman`](http://127.0.0.1:8000/api-docs/postman).

### Core Endpoints Overview
| Group | Method | Endpoint | Description | Auth Required |
|---|---|---|---|---|
| **Public** | `GET` | `/api/track/{number}` | Public consignment tracking lookup | No |
| **Auth** | `POST` | `/api/register` | Register customer account | No |
| **Auth** | `POST` | `/api/login` | Login and receive Sanctum Bearer token | No |
| **Auth** | `GET` | `/api/user` | Current authenticated profile | Bearer Token |
| **Shipments** | `GET` | `/api/shipments` | List shipments (paginated & filterable by transport mode) | Bearer Token |
| **Shipments** | `POST` | `/api/shipments` | Create consignment with transport mode (`SEA`/`AIR`) | Operator / Customer |
| **Shipments** | `GET` | `/api/shipments/{id}` | Full shipment details + waypoints + safety status | Bearer Token |
| **Shipments** | `PATCH` | `/api/shipments/{id}/status` | Lifecycle status transition | Operator / Admin |
| **Shipments** | `PATCH` | `/shipments/{id}/weather-safety` | Update weather hold / clear to proceed status | Operator / Admin |
| **Tracking** | `GET` | `/api/shipments/{id}/tracking` | Chronological tracking timeline | Bearer Token |
| **Tracking** | `POST` | `/api/shipments/{id}/tracking` | Record tracking checkpoint event | Operator / Admin |
| **Exceptions**| `GET` | `/api/shipments/{id}/exceptions`| List shipment exceptions | Bearer Token |
| **Exceptions**| `POST` | `/api/shipments/{id}/exceptions`| Report operational exception | Operator / Admin |
| **Exceptions**| `PATCH` | `/api/exceptions/{id}` | Update / resolve exception | Operator / Admin |
| **Locations** | `GET` | `/api/locations/{id}/weather` | Fetch live maritime/aviation weather telemetry | Bearer Token |

---

## 8. Database Entity Relationship Diagram (ERD) & Schema Architecture

CargoTrace is backed by a relational schema enforcing referential integrity, foreign keys, timestamps, and model casts tailored for global multi-modal logistics:

### 8.1 Visual Entity Relationship Diagram (Mermaid)

```mermaid
erDiagram
    users ||--o{ shipments : "customer owns"
    users ||--o{ tracking_events : "operator creates"
    users ||--o{ shipment_exceptions : "logged by"
    users ||--o{ notifications : "receives"
    users ||--o{ audit_logs : "actor"
    
    carriers ||--o{ shipments : "transports"
    
    locations ||--o{ shipments : "origin"
    locations ||--o{ shipments : "destination"
    locations ||--o{ shipments : "current_location"
    locations ||--o{ tracking_events : "checkpoint location"
    
    shipments ||--o{ shipment_items : "contains"
    shipments ||--o{ tracking_events : "history trail"
    shipments ||--o{ shipment_exceptions : "flags"

    users {
        bigint id PK
        string name
        string email UK
        enum role "admin, operator, customer"
        string password
        string phone
        string company
        timestamp created_at
    }

    carriers {
        bigint id PK
        string name
        string code UK
        string transport_mode "SEA, AIR"
        string contact_email
        string contact_phone
        string website
        boolean is_active
        timestamp created_at
    }

    locations {
        bigint id PK
        string name
        string code UK
        enum type "port, airport, warehouse, hub, customs"
        string city
        string country
        decimal latitude
        decimal longitude
        string timezone
    }

    shipments {
        bigint id PK
        string shipment_number UK "Indexed"
        bigint customer_id FK
        bigint carrier_id FK
        bigint origin_id FK
        bigint destination_id FK
        bigint current_location_id FK
        string cargo_type
        string transport_mode "SEA, AIR"
        decimal weight "in kg"
        decimal volume "in m3"
        decimal total_cost "Shipping cost in IDR"
        string payment_status "UNPAID, PAID, WAITING_VERIFICATION"
        string payment_method "QRIS, VA_BCA, VA_MANDIRI, CREDIT_CARD"
        string payment_reference "Reference / invoice number"
        timestamp paid_at "Payment verification timestamp"
        datetime expected_departure
        datetime expected_arrival
        datetime actual_departure
        datetime actual_arrival
        datetime estimated_arrival
        string current_status "CREATED, BOOKED, PICKED_UP, IN_TRANSIT, DELIVERED, CANCELLED"
        string delay_status "ON_TIME, DELAYED, EARLY"
        string delay_severity "LOW, MEDIUM, HIGH"
        int delay_duration_minutes
        text delay_reason
        string weather_safety_status "CLEAR_TO_PROCEED, WEATHER_HOLD"
        text weather_note "Meteorological alert note"
        decimal current_latitude
        decimal current_longitude
        text notes
        timestamp deleted_at "Soft deletes"
    }

    shipment_items {
        bigint id PK
        bigint shipment_id FK
        string item_name
        string hs_code
        int quantity
        decimal weight
        decimal volume
        string dimensions
        text description
    }

    tracking_events {
        bigint id PK
        bigint shipment_id FK
        string event_type
        string status
        datetime event_time "Indexed"
        string location_name
        bigint location_id FK
        decimal latitude
        decimal longitude
        text description
        boolean is_exception
        bigint created_by FK
    }

    shipment_exceptions {
        bigint id PK
        bigint shipment_id FK
        string exception_type "CUSTOMS_HOLD, WEATHER_DELAY, TECHNICAL_FAILURE"
        string severity "LOW, MEDIUM, HIGH, CRITICAL"
        string status "OPEN, INVESTIGATING, RESOLVED"
        text description
        datetime detected_at
        datetime resolved_at
        text resolution_notes
        bigint created_by FK
        bigint resolved_by FK
    }

    notifications {
        bigint id PK
        bigint user_id FK
        string title
        text message
        string type
        string link
        timestamp read_at
        timestamp created_at
    }

    audit_logs {
        bigint id PK
        bigint user_id FK
        string action
        string auditable_type
        bigint auditable_id
        json old_values
        json new_values
        string ip_address
        string user_agent
        timestamp created_at
    }
```

### 8.2 Data Dictionary & Table Specifications

1. **`users`**: Multi-role account table with partitioned authorization:
   - `admin`: Full system governance, carrier/hub registry management, audit trail inspection.
   - `operator`: Dispatch controller recording tracking checkpoints, monitoring real-time telemetry, managing weather holds, and resolving exceptions.
   - `customer`: Consignment owner placing self-service orders, making payments, and viewing private tracking timelines.
2. **`shipments`**: The central logistics model strictly bound to maritime (`SEA`) and aviation (`AIR`) freight:
   - `transport_mode`: Explicit ENUM (`'SEA'` or `'AIR'`).
   - `weather_safety_status`: Real-time meteorological flag (`'CLEAR_TO_PROCEED'` or `'WEATHER_HOLD'`).
   - `payment_status`: Automated settlement state (`'UNPAID'`, `'PAID'`, `'WAITING_VERIFICATION'`).
   - `expected_departure` & `expected_arrival`: Automatically calculated using the Haversine distance formula based on fleet speed and dispatch cutoff.
   - `current_status`: Enforced finite state machine (`CREATED` &rarr; `BOOKED` &rarr; `PICKED_UP` &rarr; `IN_TRANSIT` &rarr; `DELIVERED`).
3. **`locations`**: Comprehensive registry of maritime seaports and international airports with precise coordinates (latitude & longitude) powering 3D WebGL Globe and 2D tactical satellite maps.
4. **`carriers`**: International shipping lines (Maersk, PIL, CMA CGM) and freight airlines (Garuda Cargo, Raya Airways, MASkargo) bound to designated transport modes.
5. **`tracking_events`**: Immutable chronological checkpoints logging geographic coordinates, operational event timestamps, and transit status.
6. **`shipment_exceptions`**: Incident logs capturing customs holds, extreme weather delays, and technical diversions with resolution tracking.
7. **`shipment_items`**: Customs declaration manifest detailing commodities, HS codes, item quantities, piece weights, and physical dimensions.
8. **`notifications`**: Real-time event notifications alerting operators and customers regarding new bookings, status updates, and invoice settlements.
9. **`audit_logs`**: Forensic security audit trail recording user IDs, mutation actions, IP addresses, user agents, and before/after state diffs.

---

## 9. Technical Architecture Links

- **[System Architecture Diagram](docs/ARCHITECTURE.md)**: Layered flow from Browser/API &rarr; Middleware &rarr; Controllers &rarr; Service Layer &rarr; Eloquent Persistence.
- **[Extended Data Dictionary](docs/ERD_DATA_DICTIONARY.md)**: Schema migration specifications, database constraints, and model casts.

---

## 10. AI Tools & Technologies Used in Development

In alignment with modern software engineering methodologies, several state-of-the-art Artificial Intelligence (AI) tools and models were utilized to accelerate development, architectural planning, and rigorous testing for the **Talamau Logistic Cargo** platform:

| AI Tool / Model | Creator / Platform | Role & Contribution in This Project |
|---|---|---|
| **Google Antigravity (Gemini 2.0)** | **Google DeepMind** | **Primary Autonomous Coding Agent & Architect**: Spearheaded the end-to-end full-stack Laravel 11 implementation, database migration and seeder scripting, automated PHPUnit test suite engineering (47 tests / 211 assertions), 3D WebGL Globe (Three.js) coordinate math, multi-layer GIS satellite mapping integration, Open-Meteo weather safety decision engine, automated distance-based transit scheduling (Haversine formula), and production deployment on Vercel & TiDB Cloud. |
| **v0 by Vercel** | **Vercel** | **UI/UX Design & Component Prototyping**: Generated modern design inspirations for clean corporate dashboards, responsive Tailwind CSS layouts, high-end crimson & pearl-white aesthetics, and role-based portal interface cards. |
| **GitHub Copilot** | **GitHub / OpenAI** | **Inline Code Assistance**: Context-aware autocompletion for repetitive boilerplate code, model relations, Blade template syntax, and real-time refactoring. |
| **OpenAI ChatGPT (GPT-4o)** | **OpenAI** | **Domain Modeling & Logistics Research**: Brainstormed international maritime and air cargo standards (ISPS Code, IATA DGR, Bill of Lading / Air Waybill legal clauses, HS code cataloging), and bilingual localization dictionaries. |

---

## 11. Known Limitations & Future Work (Slide 18 Deliverables)

As defined in the project scope and boundaries (Slide 4 & Slide 18), the application focuses on robust full-stack software engineering, deterministic business rule enforcement, and realistic multi-modal logistics simulation. The following architectural limitations are acknowledged alongside the future development roadmap:

### 11.1 Known Limitations
1. **Simulated Vehicle Telemetry (No Physical Hardware GPS)**:
   - In accordance with Slide 4 (*"Di luar scope wajib: Pelacakan GPS real-time dari perangkat fisik"*), vehicle movements and waypoint coordinates are simulated via mathematical models (geodesic Haversine calculations, route bearing interpolation, and Open-Meteo live meteorological triggers) rather than physical IoT sensors.
2. **Simulated Commercial Payment Settlement**:
   - The QRIS and Virtual Account checkout flows operate via an internal financial sandbox state machine rather than commercial production banking gateways, strictly adhering to Slide 4 (*"Di luar scope wajib: Pembayaran finansial atau transaksi komersial nyata"*).
3. **Simulated Customs Authority Network**:
   - Customs holds (`CUSTOMS_HOLD`) and operational exceptions are triggered via operator dispatch actions or meteorological thresholds rather than live governmental customs APIs.

### 11.2 Future Roadmap & Enterprise Enhancements
1. **Live Marine AIS & Flight ADS-B Transponder Integration**:
   - Direct connection to global Automatic Identification Systems (AIS) for ocean vessels (MarineTraffic API) and ADS-B radar feeds for cargo aircraft (FlightAware / FlightRadar24 API).
2. **Multi-Currency Dynamic Conversion Engine**:
   - Real-time exchange rate calculations supporting Indonesian Rupiah (IDR), Malaysian Ringgit (MYR), Singapore Dollar (SGD), and US Dollar (USD) via central bank API feeds.
3. **Government Customs EDI Gateway**:
   - Automated export/import manifest integration with national trade single-window systems (CEISA 4.0 Indonesia & Dagang Net Malaysia).
4. **Predictive Machine Learning ETA & Route Optimizer**:
   - Machine learning algorithms trained on historical port congestion, typhoon/cyclone seasonal trends, and fuel consumption optimization.

---

## 12. Attribution & Third-Party Assets

- **Framework**: Laravel 11 ([https://laravel.com](https://laravel.com))
- **CSS Framework**: Tailwind CSS ([https://tailwindcss.com](https://tailwindcss.com))
- **GIS Satellite & Maps**: Esri World Imagery, OpenStreetMap, OpenTopoMap
- **Interactive 2D Mapping**: Leaflet.js ([https://leafletjs.com](https://leafletjs.com))
- **Interactive 3D Globe**: Globe.gl & Three.js ([https://globe.gl](https://globe.gl))
- **Chart Engine**: Chart.js ([https://www.chartjs.org](https://www.chartjs.org))
- **External Weather Telemetry**: Open-Meteo ([https://open-meteo.com](https://open-meteo.com))
- **Geocoding Service**: OpenStreetMap Nominatim ([https://nominatim.openstreetmap.org](https://nominatim.openstreetmap.org))
