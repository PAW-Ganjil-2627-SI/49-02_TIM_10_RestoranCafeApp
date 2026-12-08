# Sistem Restoran & Cafe (Tim 10)

Aplikasi Laravel terintegrasi untuk Restoran & Cafe: web (Blade) dan API internal dalam satu project.

## Modul

| Modul | Fitur | Akses |
|---|---|---|
| Buku Menu | CRUD menu + upload foto, katalog publik `/katalog` | Katalog: publik. CRUD: Admin & Pegawai |
| Master Meja & Area | CRUD meja (status `tersedia` / `terisi`) | Admin & Pegawai |
| Staff & Pegawai | CRUD pegawai (Chef, Waiter, Kasir) + akun login | Admin. Pegawai hanya lihat `/profil` |

## Autentikasi & Middleware

- Web: session login (`guest`, `auth`) dan `role:admin` (`RoleMiddleware`, 403 jika bukan admin).
- API: Bearer token (`api.token` / `ApiTokenAuth`, token disimpan ter-hash sha256) dan `role:admin`.

## API Internal (prefix `/api`)

| Method | Endpoint | Akses |
|---|---|---|
| POST | `/login` | Publik, mengembalikan token |
| GET | `/menu`, `/menu/{id}` | Publik (filter `kategori`, `search`) |
| GET / POST | `/me`, `/logout` | Token |
| POST / PUT / DELETE | `/menu`, `/menu/{id}` | Token |
| GET / POST / PUT / DELETE | `/meja`, `/meja/{id}` | Token |
| GET / POST / PUT / DELETE | `/staff`, `/staff/{id}` | Token + Admin |

Header: `Authorization: Bearer <token>`. Update menu dengan foto: kirim `POST` multipart dengan field `_method=PUT`.

## Kebutuhan

- PHP 8.3+, Composer, MySQL (Laragon / XAMPP)

## Cara Menjalankan

```bash
git clone https://github.com/PAW-Ganjil-2627-SI/49-02_TIM_10_RestaurantCafeApp.git
cd 49-02_TIM_10_RestaurantCafeApp
composer install
cp .env.example .env
php artisan key:generate
```

Buat database kosong (nama sesuai `DB_DATABASE` di `.env`), lalu:

```bash
php artisan migrate --seed
php artisan serve
```

Buka http://localhost:8000

## Akun Demo

- Admin: `admin@resto.test` / `admin123`
- Pegawai (password `pegawai123`): `rora@resto.test`, `cantika@resto.test`, `qila@resto.test`, `moja@resto.test`, `daaniys@resto.test`, `villa@resto.test`

Akun ini hanya untuk tugas, jangan dipakai di server produksi.

## Cara Menguji Hak Akses

1. Login sebagai admin: bisa akses Menu, Meja, dan Staff (tambah, ubah, hapus).
2. Login sebagai pegawai: bisa Menu dan Meja, tapi `/staff` menghasilkan 403. Profil sendiri di `/profil`.
3. API: `POST /api/login` → pakai token untuk `GET /api/staff` (pegawai: 403, admin: 200).

## File Penting

- `routes/web.php`, `routes/api.php` : daftar route web dan API
- `app/Http/Middleware/` : `RoleMiddleware`, `ApiTokenAuth`
- `app/Http/Controllers/` : controller web (Auth, Menu, Meja, Staff)
- `app/Http/Controllers/Api/` : controller API
- `database/migrations/`, `database/seeders/` : struktur tabel dan data awal
- `resources/views/` : halaman Blade
