# Quran Laravel App

## MySQL setup

1. Create a MySQL database:
```sql
CREATE DATABASE quran_app CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```
2. Update `.env`:
```dotenv
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=quran_app
DB_USERNAME=root
DB_PASSWORD=your_password
```
3. Run migrations and seeders:
```bash
php artisan migrate --seed
```

## Database tables and data

- `users`
  - Default Laravel authentication users.
  - Seeded admin: `admin@quran.local` / `password123`.
- `surahs`
  - `id`, `number`, `name_ar`, `name_en`, `ayahs_count`, timestamps.
  - Stores Surah metadata.
- `ayahs`
  - `id`, `surah_id`, `ayah_number`, `text_ar`, `text_en`, timestamps.
  - Stores Ayah text and translation; linked to `surahs`.
- `reciters`
  - `id`, `name`, `stream_url`, `is_live`, timestamps.
  - Stores active stream/reciter for the live page.

## User CRUD

- List users: `GET /users`
- Create user: `GET /users/create`, `POST /users`
- Edit user: `GET /users/{user}/edit`, `PUT /users/{user}`
- Delete user: `DELETE /users/{user}`

## Roles and personal features

- Roles:
  - `admin`: can access `/users` and manage all accounts.
  - `member`: cannot access `/users`; can only access `/me`.
- Personal account page: `GET /me`
  - Save favorite surahs
  - Save favorite ayahs
  - Bookmark ayahs with personal notes
  - Save default reciter + prayer method + location
  - View recently played recitation history

## Quran features

- Home: `GET /`
- AJAX Search page: `GET /search`
- Search API: `GET /api/quran/search?q=...`
- Suggestions API: `GET /api/quran/suggest?q=...`
- Live stream page: `GET /live`
- Reciters API: `GET /api/quran/reciters`
- Surah catalog API: `GET /api/quran/surah-catalog`
- Surah audio API: `GET /api/quran/surah-audio?edition=...&surah=...`

## Mobile and Hardware API feature

- The live page uses browser `navigator.geolocation` to retrieve user coordinates.
- Coordinates are sent to `GET /api/prayer/timings` to fetch nearby prayer times.
- Last selected reciter/surah and last location are persisted using `localStorage`.
