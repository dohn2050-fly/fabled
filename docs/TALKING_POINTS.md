## Interview talking points (mapped to the job post)

### Laravel / PHP (2+ years)

- **Token auth** with Sanctum: `backend/app/Http/Controllers/Api/AuthController.php`
- **Validation** via Form Requests: `backend/app/Http/Requests/*`
- **REST resources**: `Route::apiResource` + `JsonResource` serializers
- **Seeding + factories** for realistic demo data: `backend/database/*`

### Vue.js (v2 & v3), Vuex, Pinia

- **Vue 3 SPA** with Vue Router + Tailwind: `frontend/src/*`
- **Pinia**: `frontend/src/stores/auth.ts`
- **Vuex (legacy)**: toast notifications module: `frontend/src/store/index.ts`

### SQL / MySQL + complex queries

- **Aggregations + conditional sums**: revenue series endpoint
- **Joins + group-by + having + computed KPIs**: on-time performance endpoint
- See: `backend/app/Http/Controllers/Api/AnalyticsController.php`

### Tailwind / UI integration

- Tables, filters, empty states, navigation: `frontend/src/views/*`

### Bonus (DevOps flavor)

- Optional `docker-compose.yml` for MySQL + Adminer.

