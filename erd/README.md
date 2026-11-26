# CargoTrace - Entity Relationship Diagram (ERD) & Database Schema

Dokumen ini berisi kode dan diagram **Entity Relationship Diagram (Mermaid ERD)**, relasi foreign key, kardinalitas, serta spesifikasi tabel dan kolom database sistem pelacakan kargo **CargoTrace**.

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
        string email UK "Unique indexed"
        enum role "admin, operator, customer"
        string password
        string phone
        string company
        timestamp created_at
    }

    carriers {
        bigint id PK
        string name
        string code UK "e.g. MAEU, GIA, SIA"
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
        string code UK "e.g. IDTPP, CGK, NLRTM, SIN"
        enum type "port, airport, warehouse, hub, customs"
        string city
        string country
        decimal latitude
        decimal longitude
        string timezone
    }

    shipments {
        bigint id PK
        string shipment_number UK "CT-YYYYMM-XXXXX (Indexed)"
        bigint customer_id FK "References users.id"
        bigint carrier_id FK "References carriers.id"
        bigint origin_id FK "References locations.id"
        bigint destination_id FK "References locations.id"
        bigint current_location_id FK "References locations.id"
        string cargo_type "General Cargo, Electronics, etc."
        string transport_mode "SEA (Jalur Laut), AIR (Jalur Udara)"
        decimal weight "Berat dalam kg"
        decimal volume "Volume dalam m3"
        decimal total_cost "Total biaya ongkir dalam IDR"
        string payment_status "UNPAID, PAID, WAITING_VERIFICATION"
        string payment_method "QRIS, VA_BCA, VA_MANDIRI, CREDIT_CARD"
        string payment_reference "Nomor referensi / VA transaksi"
        timestamp paid_at "Waktu verifikasi pembayaran"
        datetime expected_departure "Jadwal rencana berangkat"
        datetime expected_arrival "Jadwal rencana tiba"
        datetime actual_departure "Realisasi berangkat"
        datetime actual_arrival "Realisasi tiba"
        datetime estimated_arrival "Estimasi kedatangan dinamis (ETA)"
        string current_status "CREATED, BOOKED, PICKED_UP, IN_TRANSIT, DELIVERED, CANCELLED"
        string delay_status "ON_TIME, DELAYED, EARLY"
        string delay_severity "LOW, MEDIUM, HIGH"
        int delay_duration_minutes "Durasi keterlambatan (menit)"
        text delay_reason "Alasan analisa keterlambatan"
        string weather_safety_status "CLEAR_TO_PROCEED, WEATHER_HOLD"
        text weather_note "Catatan keselamatan sensor cuaca"
        decimal current_latitude "Koordinat lintang terkini"
        decimal current_longitude "Koordinat bujur terkini"
        text notes "Catatan manifest kargo"
        timestamp deleted_at "Soft deletes"
    }

    shipment_items {
        bigint id PK
        bigint shipment_id FK "References shipments.id"
        string item_name "Nama barang muatan"
        string hs_code "Harmonized System Code"
        int quantity "Jumlah unit"
        decimal weight "Berat barang (kg)"
        decimal volume "Volume barang (m3)"
        string dimensions "Dimensi PxLxT (cm)"
        text description "Keterangan spesifikasi"
    }

    tracking_events {
        bigint id PK
        bigint shipment_id FK "References shipments.id"
        string event_type "CREATED, PAYMENT_RECEIVED, STATUS_CHANGE, CHECKPOINT"
        string status "Status operasional saat event"
        datetime event_time "Waktu checkpoint tercatat"
        string location_name "Nama lokasi/hub checkpoint"
        bigint location_id FK "References locations.id"
        decimal latitude "Koordinat lintang checkpoint"
        decimal longitude "Koordinat bujur checkpoint"
        text description "Uraian kronologis"
        boolean is_exception "Penanda insiden operasional"
        bigint created_by FK "References users.id"
    }

    shipment_exceptions {
        bigint id PK
        bigint shipment_id FK "References shipments.id"
        string exception_type "WEATHER_DELAY, CUSTOMS_HOLD, PORT_CONGESTION, MECHANICAL_FAILURE"
        string severity "LOW, MEDIUM, HIGH, CRITICAL"
        string status "OPEN, INVESTIGATING, RESOLVED"
        text description "Rincian kendala rute"
        datetime detected_at "Waktu kendala terdeteksi"
        datetime resolved_at "Waktu kendala diselesaikan"
        text resolution_notes "Catatan penyelesaian kendala"
        bigint created_by FK "References users.id"
        bigint resolved_by FK "References users.id"
    }

    notifications {
        bigint id PK
        bigint user_id FK "References users.id"
        string title "Judul notifikasi"
        text message "Isi pesan notifikasi"
        string type "payment_received, shipment_created, exception_alert"
        string link "URL tujuan notifikasi"
        timestamp read_at "Waktu dibaca"
        timestamp created_at
    }

    audit_logs {
        bigint id PK
        bigint user_id FK "References users.id"
        string action "created_shipment, paid_shipment, transitioned_status"
        string auditable_type "Model target audit"
        bigint auditable_id "ID target audit"
        json old_values "Data sebelum diubah"
        json new_values "Data sesudah diubah"
        string ip_address "IP address pengguna"
        timestamp created_at
    }
```

---

## 2. Kamus Data & Relasi Antar Tabel

| No | Nama Tabel | Primary Key | Foreign Keys | Deskripsi Fungsional & Bisnis |
|:---:|---|---|---|---|
| 1 | `users` | `id` | - | Menyimpan kredensial pengguna dan hak akses peran (*Role-Based Access Control*: `admin`, `operator`, `customer`). |
| 2 | `carriers` | `id` | - | Data master perusahaan pelayaran kapal kargo dan maskapai kargo udara dengan atribut `transport_mode` (`SEA` atau `AIR`). |
| 3 | `locations` | `id` | - | Data master pelabuhan laut internasional dan bandara internasional beserta titik koordinat geografis GIS (`latitude`, `longitude`). |
| 4 | `shipments` | `id` | `customer_id`, `carrier_id`, `origin_id`, `destination_id`, `current_location_id` | Tabel utama pengiriman kargo dengan atribut moda transport (`transport_mode`), total ongkir (`total_cost`), status pembayaran (`payment_status`), dan evaluasi cuaca (`weather_safety_status`). |
| 5 | `shipment_items` | `id` | `shipment_id` | Rincian manifes barang konsinyasi dalam peti kemas / kargo udara dengan kode HS, jumlah, berat, dan dimensi. |
| 6 | `tracking_events` | `id` | `shipment_id`, `location_id`, `created_by` | Catatan riwayat checkpoint telemetri dan perjalanan berurutan secara kronologis *immutable*. |
| 7 | `shipment_exceptions` | `id` | `shipment_id`, `created_by`, `resolved_by` | Pencatatan kendala dan insiden jalur kargo (cuaca buruk, kepabeanan bea cukai, kongesti pelabuhan) beserta status penyelesaiannya. |
| 8 | `notifications` | `id` | `user_id` | Notifikasi internal instan untuk operator saat pesanan dibayar pelanggan, dan pemberitahuan status untuk pelanggan. |
| 9 | `audit_logs` | `id` | `user_id` | Jejak audit keamanan kepatuhan (*governance*) yang mencatat setiap aksi kritis (pembuatan pesanan, pembayaran, transisi status). |

---

## 3. Aturan Integritas Relasional
1. **Pemisahan Jalur Angkutan**: Setiap pengiriman kargo memiliki `transport_mode` eksplisit (`SEA` atau `AIR`) yang menentukan armada carrier dan hub keberangkatan/tujuan (Pelabuhan untuk Laut, Bandara untuk Udara).
2. **Keterhubungan Pembayaran ke Operator**: Saat pelanggan menyelesaikan pembayaran (`payment_status = 'PAID'`), sistem otomatis membuat checkpoint event `PAYMENT_RECEIVED` dan menembakkan notifikasi instan langsung ke akun operator.
3. **Penyimpanan Jejak Riwayat (Soft Deletes)**: Tabel `shipments` menggunakan *soft deletes* (`deleted_at`) sehingga data historis pengiriman kargo tidak hilang secara permanen jika dihapus dari antarmuka.
