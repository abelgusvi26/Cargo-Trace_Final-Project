# CargoTrace - Global Shipment Visibility & Tracking Platform

[![Laravel](https://img.shields.io/badge/Laravel-11.x-FF2D20?style=for-the-badge&logo=laravel)](https://laravel.com)
[![PHP](https://img.shields.io/badge/PHP-8.2%2B-777BB4?style=for-the-badge&logo=php)](https://php.net)
[![MySQL](https://img.shields.io/badge/MySQL-8.x%2FMariaDB-4479A1?style=for-the-badge&logo=mysql)](https://mysql.com)
[![Leaflet](https://img.shields.io/badge/Leaflet-1.9.4-199900?style=for-the-badge&logo=leaflet)](https://leafletjs.com)
[![Globe.gl](https://img.shields.io/badge/Globe.gl-WebGL%203D-0284c7?style=for-the-badge)](https://globe.gl)
[![TailwindCSS](https://img.shields.io/badge/TailwindCSS-3.x-38B2AC?style=for-the-badge&logo=tailwind-css)](https://tailwindcss.com)
[![Tests](https://img.shields.io/badge/Tests-29%20Passed-brightgreen?style=for-the-badge)](tests)

> **Web Programming 2 • Final Project (UAS)**  
> *A software portfolio project demonstrating professional full-stack engineering, business rules enforcement, REST API architecture, and external telemetry integration—not just a basic CRUD website.*

---

## 1. Problem & Solution Overview

### The Problem
- **Fragmented Visibility**: Global logistics operations suffer from scattered shipment manifests, making monitoring tedious.
- **Customer Uncertainty**: Shippers and consignees lack real-time visibility into itinerary checkpoints and estimated arrival changes.
- **Untracked Bottlenecks**: Route delays, maritime congestions, and customs holds frequently go unmonitored until critical deadlines pass.
- **Reactive Operations**: Logistics dispatchers lack unified dashboards to prioritize urgent exception handling.

### The CargoTrace Solution
CargoTrace provides an end-to-end shipment visibility platform offering:
1. **Shipment Lifecycle State Machine**: Enforces strict status transitions (`CREATED` &rarr; `BOOKED` &rarr; `PICKED_UP` &rarr; `IN_TRANSIT` &rarr; `DELIVERED`) with backend validation and terminal status locking.
2. **Chronological Milestone Tracking**: Immutable checkpoint log with geographic coordinates rendered visually on interactive maps and 3D globe.
3. **Realistic 3D Interactive Rotating Earth Globe**: WebGL-powered 3D Earth globe (Globe.gl + Three.js) allowing 360-degree rotation, zoom, auto-rotation, animated 3D parabolic sea/flight trajectory arcs, and pulsating telemetry beacons.
4. **Deterministic ETA & Delay Evaluation**: Automated mathematical variance calculation classifying delay severity (`LOW`, `MEDIUM`, `HIGH`) against configurable threshold hours.
5. **Operational Exception Management**: Dedicated tracking and resolution workflows for `CUSTOMS_HOLD`, `WEATHER_DELAY`, `PORT_CONGESTION`, `DAMAGED`, `MISROUTED`, and `DOCUMENTATION_ISSUE`.
6. **Multi-Role Access Control (RBAC)**: Distinct permissions for System Administrators, Logistics Operators, and Customers.
7. **Full REST API with Token Auth**: Complete API contract powered by Laravel Sanctum with Postman collection included.
8. **External Maritime Telemetry Integration**: Real-time meteorological telemetry consumption from Open-Meteo & OpenStreetMap with timeout and fallback protection.
9. **Bilingual Localization (English & Bahasa Indonesia)**: Instant language switcher with dedicated dictionary sets (`lang/en` & `lang/id`) and session persistence.

---

## 2. Key Features Matrix

| Module | Features & Capabilities | Slide Reference |
|---|---|---|
| **Lifecycle Engine** | State machine validation (`CREATED` &rarr; `BOOKED` &rarr; `PICKED_UP` &rarr; `IN_TRANSIT` &rarr; `DELIVERED`), terminal status protection | Slide 6 |
| **Tracking Timeline** | Immutable chronological event log, waypoint coordinates, visual normal vs. exception badges | Slide 7 |
| **ETA & Delay Engine** | Deterministic ETA comparison, delay duration in minutes/hours, severity rules (0–6h `LOW`, >6–24h `MEDIUM`, >24h `HIGH`), configurable threshold | Slide 8 |
| **Exception Workflows** | 6 exception types, severity ranking, status lifecycle (`OPEN` &rarr; `INVESTIGATING` &rarr; `RESOLVED`), resolution notes | Slide 8 |
| **Interactive Map** | Leaflet.js + OpenStreetMap, custom color-coded markers (Origin, Checkpoints, Exceptions, Destination), polyline route connectors | Slide 9 |
| **External Weather API** | Live temperature, wind speed, and maritime conditions from Open-Meteo with safe network fallback | Slide 9 |
| **Operational Dashboard** | Total shipments, in-transit count, delivery count, delayed count, open exceptions, delay rate KPI, Chart.js graphs | Slide 10 |
| **Search & Filtering** | Server-side pagination, keyword search, status filter, carrier filter, origin/destination dropdowns, date sorting | Slide 10 |
| **Notifications & Audit** | In-app notification inbox, unread bell badges, full security audit trail recording actor, action, timestamp, and JSON delta | Slide 10 |
| **REST API & Postman** | Full RESTful endpoints with Laravel Sanctum token auth, proper HTTP codes (`200`, `201`, `401`, `403`, `404`, `422`), Postman JSON collection | Slide 12, 13 |

---

## 3. Demo Accounts & Seeded Scenarios

The database is pre-seeded with ready-to-test scenarios matching the evaluation requirements:

### Pre-Configured Demo Accounts (Password: `password`)
| Role | Email | Permissions |
|---|---|---|
| **Administrator** | `admin@cargotrace.test` | Full configuration, carrier/location registry, audit trail, user governance |
| **Logistics Operator** | `operator@cargotrace.test` | Create & update shipments, log checkpoints, report/resolve exceptions |
| **Customer 1** | `customer@cargotrace.test` | View own consignments (`CT-202611-A8912`, `CT-202611-C7733`), route maps, notifications |
| **Customer 2** | `customer2@cargotrace.test` | View own consignments (`CT-202611-B4421`, `CT-202611-D1099`) |

### Evaluated Scenarios (Slide 23)
- **Scenario A (Southeast Asia &rarr; Europe)**: `CT-202611-A8912`  
  *Route: Jakarta (IDTPP) &rarr; Rotterdam (NLRTM). High delay (+32h) caused by `CUSTOMS_HOLD` at Suez Canal transit corridor.*
- **Scenario B (Asia &rarr; North America)**: `CT-202611-B4421`  
  *Route: Shanghai (CNSHA) &rarr; Los Angeles (USLAX). Medium delay (+24h) under `INVESTIGATING` due to `WEATHER_DELAY` in East China Sea.*
- **Scenario C (Southeast Asia &rarr; Australia)**: `CT-202611-C7733`  
  *Route: Singapore (SGSIN) &rarr; Sydney (AUBOT). Status `DELIVERED`, resolved `DOCUMENTATION_ISSUE` biosecurity clearance.*

---

## 4. Technology Stack (Slide 14)

- **Backend**: PHP 8.2+ / Laravel 11.x
- **Database**: MySQL 8.x / MariaDB (XAMPP compatible)
- **Frontend**: Blade Templates + Tailwind CSS (responsive)
- **Mapping**: Leaflet.js 1.9.4 + OpenStreetMap Tiles
- **Data Visualizations**: Chart.js 4.x
- **API Security**: Laravel Sanctum (Bearer Token)
- **HTTP Client**: Guzzle / Laravel Http Facade
- **Testing**: PHPUnit 10.x / Laravel Testing Suite

---

## 5. Getting Started & Installation

### Prerequisites
- PHP 8.2 or 8.3 with extensions: `pdo_mysql`, `curl`, `mbstring`, `openssl`, `zip`, `xml`
- Composer 2.x
- MySQL 8.x or MariaDB 10.1+ (running on port 3306)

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
   Copy `.env.example` to `.env`:
   ```bash
   cp .env.example .env
   ```
   Ensure database settings match your local environment:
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
   php artisan serve
   ```
   Open your browser at **[http://localhost:8000](http://localhost:8000)**.

---

## 6. Automated Testing (Slide 16)

The project includes an automated test suite verifying authentication security, authorization boundaries, lifecycle business logic, and ETA calculation rules:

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

   PASS  Tests\Feature\ShipmentLifecycleTest
  ✓ operator can create shipment via api
  ✓ customer cannot view another customers shipment (403 Forbidden)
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
  ✓ api documentation and postman download accessible

  Tests:    29 passed (98 assertions)
  Duration: 4.83s
```

---

## 7. REST API Documentation & Interactive Explorer

CargoTrace provides an interactive web-based **API Explorer** accessible directly at [`/api-docs`](http://127.0.0.1:8000/api-docs) with live browser testing, timing metrics, and JSON response rendering.

A complete Postman Collection is located at the root directory: **[`postman_collection.json`](postman_collection.json)** or downloadable from the web UI at [`/api-docs/postman`](http://127.0.0.1:8000/api-docs/postman).

### Core Endpoints Overview
| Group | Method | Endpoint | Description | Auth Required |
|---|---|---|---|---|
| **Public** | `GET` | `/api/track/{number}` | Public consignment tracking lookup | No |
| **Auth** | `POST` | `/api/register` | Register customer account | No |
| **Auth** | `POST` | `/api/login` | Login and receive Sanctum Bearer token | No |
| **Auth** | `GET` | `/api/user` | Current authenticated profile | Bearer Token |
| **Shipments** | `GET` | `/api/shipments` | List shipments (paginated & filterable) | Bearer Token |
| **Shipments** | `POST` | `/api/shipments` | Create consignment + manifest items | Operator / Admin |
| **Shipments** | `GET` | `/api/shipments/{id}` | Full shipment details + waypoints | Bearer Token |
| **Shipments** | `PATCH` | `/api/shipments/{id}/status` | Lifecycle status transition | Operator / Admin |
| **Tracking** | `GET` | `/api/shipments/{id}/tracking` | Chronological tracking timeline | Bearer Token |
| **Tracking** | `POST` | `/api/shipments/{id}/tracking` | Record tracking checkpoint event | Operator / Admin |
| **Exceptions**| `GET` | `/api/shipments/{id}/exceptions`| List shipment exceptions | Bearer Token |
| **Exceptions**| `POST` | `/api/shipments/{id}/exceptions`| Report operational exception | Operator / Admin |
| **Exceptions**| `PATCH` | `/api/exceptions/{id}` | Update / resolve exception | Operator / Admin |
| **Locations** | `GET` | `/api/locations/{id}/weather` | Fetch live maritime weather telemetry | Bearer Token |

---

## 8. Technical Documentation Links

- **[System Architecture Diagram](docs/ARCHITECTURE.md)**: Layered flow from Browser/API &rarr; Middleware &rarr; Controllers &rarr; Service Layer &rarr; Eloquent Persistence.
- **[ERD & Data Dictionary](docs/ERD_DATA_DICTIONARY.md)**: Full Mermaid ERD schema, foreign keys, cardinality, and column specifications.

---

## 9. Known Limitations & Future Work (Slide 18)

### Known Limitations
- Real-world vessel GPS AIS signals are simulated via verified port and maritime waypoint coordinates.
- Meteorological conditions are retrieved live from Open-Meteo based on hub latitude/longitude, rather than dynamic oceanic satellite feeds.

### Future Work
- Integration with live commercial AIS telemetry providers (e.g. MarineTraffic or VesselFinder API).
- Automated SMS / WhatsApp webhook dispatching via Twilio.
- Automated PDF Waybill generation and digital customs manifest export.

---

## 10. Attribution & Third-Party Assets (Slide 2, 18, 20)

- **Framework**: Laravel 11 ([https://laravel.com](https://laravel.com))
- **CSS Framework**: Tailwind CSS via CDN ([https://tailwindcss.com](https://tailwindcss.com))
- **Interactive Mapping**: Leaflet.js ([https://leafletjs.com](https://leafletjs.com)) & OpenStreetMap tiles ([https://www.openstreetmap.org](https://www.openstreetmap.org))
- **Chart Engine**: Chart.js ([https://www.chartjs.org](https://www.chartjs.org))
- **External Weather Service**: Open-Meteo ([https://open-meteo.com](https://open-meteo.com))
- **Geocoding Service**: OpenStreetMap Nominatim ([https://nominatim.openstreetmap.org](https://nominatim.openstreetmap.org))
