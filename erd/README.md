# Entity Relationship Diagram (ERD) - CargoTrace

Dokumentasi lengkap skema basis data dan Entity Relationship Diagram untuk platform **CargoTrace**.

---

## 1. Diagram Relasi Entitas (Mermaid ERD)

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
        text weather_note "Alasan cuaca (misal badai siklon / typhoon)"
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

---

## 2. Kamus Data & Penjelasan Tabel

### 1. `users`
Tabel pengguna multi-peran dengan 3 hak akses utama:
- `admin`: Pengelola master data, audit trail, carrier, dan lokasi.
- `operator`: Dispatcher yang memvalidasi resi, merekam checkpoint, memantau cuaca, dan menangani kendala teknis.
- `customer`: Pelanggan yang membuat pesanan kargo, membayar ongkir, dan melacak status paket.

### 2. `shipments`
Tabel sentral pengiriman kargo (hanya Jalur Laut dan Jalur Udara):
- `transport_mode`: Nilai ENUM `'SEA'` (Kapal Laut) atau `'AIR'` (Pesawat Kargo).
- `weather_safety_status`: `'CLEAR_TO_PROCEED'` (Perjalanan berlanjut) atau `'WEATHER_HOLD'` (Perjalanan ditunda sementara akibat cuaca buruk).
- `payment_status`: `'UNPAID'`, `'PAID'`, `'WAITING_VERIFICATION'`.
- `total_cost`: Nominal biaya kirim dalam Rupiah.

### 3. `locations`
Tabel pelabuhan (*seaport*) dan bandara (*airport*) internasional dan domestik lengkap dengan koordinat GPS (latitude & longitude) untuk visualisasi Globe 3D dan Peta 2D.

### 4. `carriers`
Perusahaan ekspedisi pengangkutan laut (Maersk, Evergreen, MSC) dan udara (Singapore Airlines Cargo, Garuda Indonesia Cargo, Emirates SkyCargo).

### 5. `tracking_events`
Riwayat kronologis pergerakan kargo dan checkpoint transit beserta timestamp dan posisi lintang-bujur.

### 6. `shipment_exceptions`
Pencatatan insiden atau kendala operasional (penahanan bea cukai, cuaca ekstrem, kerusakan armada).

### 7. `shipment_items`
Daftar manifes barang bawaan (nama barang, HS code, berat kg, volume m3).

### 8. `notifications`
Sistem notifikasi real-time yang langsung mengabarkan admin/operator saat ada pesanan baru atau pembayaran dari pelanggan.

### 9. `audit_logs`
Catatan rekaman keamanan siapa yang mengubah data kargo beserta IP address dan data lama vs baru.
