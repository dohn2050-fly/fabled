## API quick reference

Base URL (local): `http://localhost:8000/api`

### Auth

- `POST /auth/login`

Request:

```json
{ "email": "admin@fabledops.test", "password": "password", "device_name": "frontend" }
```

Response:

```json
{ "token": "…", "user": { "id": 1, "name": "Admin User", "email": "admin@fabledops.test" } }
```

- `GET /auth/me` (requires `Authorization: Bearer <token>`)
- `POST /auth/logout` (requires token)

### Customers

- `GET /customers?per_page=15&search=acme&status=active`
- `POST /customers`
- `GET /customers/{id}`
- `PATCH /customers/{id}`
- `DELETE /customers/{id}`

### Shipments

- `GET /shipments?per_page=15&status=delivered&customer_id=1&from=2026-01-01&to=2026-12-31`
- `POST /shipments`
- `GET /shipments/{id}`
- `PATCH /shipments/{id}`
- `DELETE /shipments/{id}`

### Invoices

- `GET /invoices?status=paid&from=2026-01-01&to=2026-12-31`
- `GET /invoices/{id}`

### Analytics

- `GET /analytics/overview`
- `GET /analytics/revenue?months=12`
- `GET /analytics/on-time?days=90`

