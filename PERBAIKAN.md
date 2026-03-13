# ⚠️ WAJIB DIBACA — Fix Upload 404

## Masalah
`GET /photos/create` → 404 Not Found

## Penyebab
Route `/photos/{photo}` (wildcard) menangkap request ke `/photos/create`
karena Laravel menganggap `create` sebagai ID foto.

## Fix yang diterapkan di versi ini
Semua route `/photos/*` dipindahkan ke **dalam satu auth group**:
```
/photos          → index
/photos/create   → create  ← HARUS sebelum wildcard
/photos/{photo}  → show    ← wildcard, setelah create
```

## Langkah WAJIB setelah replace file

```bash
# 1. Hapus route cache lama (PALING PENTING)
php artisan route:clear

# 2. Hapus cache lain
php artisan config:clear
php artisan view:clear

# 3. Pastikan storage link ada
php artisan storage:link
mkdir -p storage/app/public/photos

# 4. Jalankan server
php artisan serve
```

## Jika masih 404 setelah langkah di atas

Cek apakah file `routes/web.php` sudah ter-replace dengan benar:
```bash
php artisan route:list --path=photos
```

Harus muncul route `photos/create` dengan method GET.

## Akun
- Admin: admin@lensify.com / password
- Demo:  demo@lensify.com  / password
