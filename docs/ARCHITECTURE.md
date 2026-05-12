## Architecture

### Goal

Demonstrate production-style **Laravel API + Vue SPA** patterns:

- **Auth**: token auth using Sanctum (`/api/auth/login`, `Bearer <token>`)
- **CRUD**: Customers + Shipments + Invoices
- **Analytics**: aggregated SQL queries (group-by, joins, conditional sums)
- **State**: Pinia (primary) + small Vuex “legacy” module

---

## Data model (ERD)

```mermaid
erDiagram
  USERS ||--o{ PERSONAL_ACCESS_TOKENS : has
  CUSTOMERS ||--o{ SHIPMENTS : has
  VEHICLES ||--o{ SHIPMENTS : assigned
  CUSTOMERS ||--o{ INVOICES : has
  SHIPMENTS ||--o{ INVOICES : billed_for
  INVOICES ||--o{ PAYMENTS : has

  USERS {
    bigint id PK
    string name
    string email
  }
  CUSTOMERS {
    bigint id PK
    string name
    string status
  }
  VEHICLES {
    bigint id PK
    string unit_number
    string type
  }
  SHIPMENTS {
    bigint id PK
    bigint customer_id FK
    bigint vehicle_id FK
    string reference
    string status
    datetime scheduled_dropoff_at
    datetime delivered_at
  }
  INVOICES {
    bigint id PK
    bigint customer_id FK
    bigint shipment_id FK
    string number
    date issued_on
    bigint total_cents
    string status
  }
  PAYMENTS {
    bigint id PK
    bigint invoice_id FK
    date paid_on
    bigint amount_cents
  }
```

---

## “Complex SQL” highlights

- `backend/app/Http/Controllers/Api/AnalyticsController.php`
  - Revenue series: `DATE_FORMAT(...)`, `SUM(...)`, conditional sum with `CASE WHEN`
  - On-time performance: joins + group-by + `havingRaw` + computed percentages

