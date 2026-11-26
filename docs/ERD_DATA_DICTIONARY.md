# CargoTrace - Entity Relationship Diagram & Data Dictionary

## 1. Entity Relationship Diagram (Mermaid)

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
        decimal total_cost "Biaya ongkir IDR"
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
        text weather_note "Reason for weather delay"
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
        string exception_type "CUSTOMS_HOLD, WEATHER_DELAY, etc."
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
        text old_values "JSON"
        text new_values "JSON"
        string ip_address
        text user_agent
        timestamp created_at
    }
```

---

## 2. Data Dictionary

### 2.1 `users`
Represents application accounts and authorization roles.
| Column | Type | Nullable | Description |
|---|---|---|---|
| `id` | BIGINT UNSIGNED | No | Primary Key |
| `name` | VARCHAR(191) | No | Full user name |
| `email` | VARCHAR(191) | No | Unique login email |
| `role` | ENUM('admin', 'operator', 'customer') | No | Authorization role (default: customer) |
| `phone` | VARCHAR(50) | Yes | Contact phone number |
| `company` | VARCHAR(191) | Yes | Organization name |
| `password` | VARCHAR(255) | No | Bcrypt hashed password |

### 2.2 `carriers`
Logistics and maritime transport lines.
| Column | Type | Nullable | Description |
|---|---|---|---|
| `id` | BIGINT UNSIGNED | No | Primary Key |
| `name` | VARCHAR(191) | No | Carrier commercial name (e.g. Maersk Line) |
| `code` | VARCHAR(20) | No | Standard carrier alpha code (e.g. MAEU) |
| `is_active` | BOOLEAN | No | Active operating flag (default: true) |

### 2.3 `locations`
Origin, destination, and transit waypoint hubs.
| Column | Type | Nullable | Description |
|---|---|---|---|
| `id` | BIGINT UNSIGNED | No | Primary Key |
| `name` | VARCHAR(191) | No | Facility name (e.g. Port of Rotterdam) |
| `code` | VARCHAR(20) | No | UN/LOCODE or airport code (e.g. NLRTM) |
| `type` | ENUM('port', 'airport', 'warehouse', 'hub', 'customs') | No | Facility category |
| `city` | VARCHAR(100) | No | City location |
| `country` | VARCHAR(100) | No | Country name |
| `latitude` | DECIMAL(10, 7) | No | WGS84 geographic latitude |
| `longitude` | DECIMAL(10, 7) | No | WGS84 geographic longitude |

### 2.4 `shipments`
Master shipment entity with lifecycle, schedule, and delay state.
| Column | Type | Nullable | Description |
|---|---|---|---|
| `id` | BIGINT UNSIGNED | No | Primary Key |
| `shipment_number` | VARCHAR(50) | No | Unique tracking number (e.g. CT-202611-A8912) |
| `customer_id` | BIGINT UNSIGNED | No | FK referencing `users.id` |
| `carrier_id` | BIGINT UNSIGNED | No | FK referencing `carriers.id` |
| `origin_id` | BIGINT UNSIGNED | No | FK referencing `locations.id` |
| `destination_id` | BIGINT UNSIGNED | No | FK referencing `locations.id` |
| `current_status` | VARCHAR(30) | No | CREATED, BOOKED, PICKED_UP, IN_TRANSIT, DELIVERED, CANCELLED |
| `delay_status` | VARCHAR(20) | No | ON_TIME, DELAYED, EARLY |
| `delay_severity` | VARCHAR(20) | Yes | LOW ($\le$ 6h), MEDIUM (6–24h), HIGH (> 24h) |
| `delay_duration_minutes` | INT | No | Calculated difference in minutes |
| `delay_reason` | TEXT | Yes | Explanation generated by ETA service |
| `expected_departure` | DATETIME | No | Scheduled departure date |
| `expected_arrival` | DATETIME | No | Contracted delivery schedule |
| `estimated_arrival` | DATETIME | Yes | Dynamic calculated ETA |

### 2.5 `tracking_events`
Immutable historical checkpoints forming the chronological timeline.
| Column | Type | Nullable | Description |
|---|---|---|---|
| `id` | BIGINT UNSIGNED | No | Primary Key |
| `shipment_id` | BIGINT UNSIGNED | No | FK referencing `shipments.id` |
| `event_type` | VARCHAR(50) | No | Status / milestone category |
| `event_time` | DATETIME | No | Checkpoint occurrence time |
| `location_name` | VARCHAR(191) | No | Name of checkpoint place |
| `latitude` | DECIMAL(10, 7) | Yes | Checkpoint coordinate |
| `longitude` | DECIMAL(10, 7) | Yes | Checkpoint coordinate |
| `description` | TEXT | No | Milestone narrative |
| `is_exception` | BOOLEAN | No | True if milestone marks an exception |
| `created_by` | BIGINT UNSIGNED | No | FK referencing `users.id` |

### 2.6 `shipment_exceptions`
Disruption records and investigative resolutions.
| Column | Type | Nullable | Description |
|---|---|---|---|
| `id` | BIGINT UNSIGNED | No | Primary Key |
| `shipment_id` | BIGINT UNSIGNED | No | FK referencing `shipments.id` |
| `exception_type` | VARCHAR(50) | No | CUSTOMS_HOLD, WEATHER_DELAY, etc. |
| `severity` | VARCHAR(20) | No | LOW, MEDIUM, HIGH, CRITICAL |
| `status` | VARCHAR(20) | No | OPEN, INVESTIGATING, RESOLVED |
| `description` | TEXT | No | Root cause description |
| `detected_at` | DATETIME | No | Occurrence detection time |
| `resolved_at` | DATETIME | Yes | Timestamp of resolution |
| `resolution_notes` | TEXT | Yes | Corrective action notes |
| `created_by` | BIGINT UNSIGNED | No | FK referencing operator `users.id` |
| `resolved_by` | BIGINT UNSIGNED | Yes | FK referencing resolver `users.id` |
