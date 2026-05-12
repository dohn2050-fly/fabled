## Project layout

- `backend/`: Laravel API (Sanctum token auth)
- `frontend/`: Vue 3 + Vite + Tailwind (SPA)
- `docs/`: ERD + architecture notes + API examples

---

## Quick start (when you’re ready to install deps)

### MySQL (optional via Docker)

If you want a quick local MySQL without installing it:

```bash
docker compose up -d
```

Then set backend `.env`:

- `DB_HOST=127.0.0.1`
- `DB_DATABASE=fabledops`
- `DB_USERNAME=root`
- `DB_PASSWORD=root`

### Backend (Laravel)

```bash
cd backend
cp .env.example .env
composer install
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

### Frontend (Vue)

```bash
cd frontend
cp .env.example .env
npm install
npm run dev
```

---

## Default accounts (after seeding)

- Email: `admin@fabledops.test`
- Password: `password`

---

## Tech stack

- **Backend**: Laravel 11, Sanctum, MySQL, PHPUnit
- **Frontend**: Vue 3, Vite, TypeScript, Pinia, Vuex (legacy module), Tailwind

