# CargoTrace - System Architecture & Engineering Design

## 1. High-Level Architectural Flow (Slide 15)

CargoTrace enforces strict separation of concerns, decoupling HTTP routing, request authorization, domain business rules, external service integrations, and Eloquent persistence models.

```mermaid
flowchart LR
    Browser["Client Browser / Mobile / API Client"] --> Routes["Routes & Middleware\n(Web / Sanctum API / RBAC)"]
    Routes --> Controllers["Controllers\n(Shipment, Tracking, Exception, Auth)"]
    Controllers --> ServiceLayer["Service Layer (Business Logic)\n• ShipmentService\n• TrackingService\n• EtaService\n• ExceptionService\n• WeatherGeocodingService"]
    ServiceLayer --> Models["Eloquent Models\n(User, Carrier, Location, Shipment,\nTrackingEvent, ShipmentException, AuditLog)"]
    Models --> MySQL["MySQL 8+ / MariaDB Database"]
    ServiceLayer --> ExternalServices["External APIs\n• Open-Meteo (Weather)\n• Nominatim (Geocoding)"]
```

---

## 2. Layer Responsibilities

### 2.1 Presentation & Routing (`routes/web.php`, `routes/api.php`)
- **Web Interface**: Server-rendered Blade views paired with Tailwind CSS, Vanilla JavaScript, Leaflet.js interactive maps, and Chart.js operational analytics.
- **REST API**: Stateless RESTful endpoints secured via Laravel Sanctum Bearer tokens with standardized JSON responses and uniform HTTP status codes (`200`, `201`, `401`, `403`, `404`, `422`).

### 2.2 Security & Authorization Layer (`app/Policies/`, `app/Http/Requests/`)
- **Role-Based Access Control (RBAC)**:
  - `Administrator`: Full system governance, carrier and location registry, audit trail inspection, user management.
  - `Logistics Operator`: Shipment lifecycle dispatching, checkpoint updates, exception reporting, and resolution.
  - `Customer`: Scoped strictly to viewing self-owned consignments, real-time map waypoints, milestones, and relevant exceptions.
- **Data Integrity**: Enforced via Form Request validation classes preventing mass assignment vulnerabilities (`$fillable` whitelist) and SQL injection (Eloquent PDO parameter binding).

### 2.3 Service Layer (`app/Services/`)
- **`ShipmentService`**:
  - Enforces finite state machine status transitions: `CREATED` &rarr; `BOOKED` &rarr; `PICKED_UP` &rarr; `IN_TRANSIT` &rarr; `DELIVERED`.
  - Guarantees terminal status locking (consignments in `DELIVERED` or `CANCELLED` cannot be reverted arbitrarily).
  - Handles automated unique consignment numbering (`CT-{YEAR}{MONTH}-{RANDOM}`).
  - Wraps operations inside atomic database transactions (`DB::transaction`).
- **`TrackingService`**:
  - Validates historical timestamp chronology (prevents future checkpoints and back-dated corruptions).
  - Maintains immutable historical checkpoint records without overwriting past events.
  - Automatically updates active consignment coordinates (`current_latitude`, `current_longitude`).
- **`EtaService`**:
  - Deterministic evaluation comparing `estimated_arrival` against `expected_arrival`.
  - Severity classification:
    - Delay $\le$ 6 hours: **`LOW`**
    - Delay 6 to 24 hours: **`MEDIUM`**
    - Delay > 24 hours: **`HIGH`**
  - Fully configurable via `config/cargotrace.php` and `CARGOTRACE_DELAY_THRESHOLD_HOURS`.
- **`ExceptionService`**:
  - Categorizes disruptions (`CUSTOMS_HOLD`, `WEATHER_DELAY`, `PORT_CONGESTION`, `DAMAGED`, `MISROUTED`, `DOCUMENTATION_ISSUE`).
  - Automatically creates a visual exception checkpoint in the consignment's timeline with `is_exception = true`.
  - Dispatches notifications to customers and operations teams.
- **`WeatherGeocodingService`**:
  - Consumes external weather endpoints via Laravel HTTP Client with timeouts and fallback handling.

---

## 3. Database Persistence & Transactions
All state-modifying actions execute inside atomic database transactions:
```php
DB::transaction(function () use ($data, $actor) {
    // 1. Validate rules
    // 2. Persist state
    // 3. Record audit trail
    // 4. Dispatch notification
});
```
This guarantees complete consistency across shipments, tracking histories, exception records, and audit logs.
