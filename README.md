# 📷 Lensify — Aplikasi Galeri Foto Laravel + MySQL

Aplikasi galeri foto modern berbasis **Laravel 11 + MySQL** dengan fitur lengkap: autentikasi, album, like foto, dan visibilitas publik/privat.

---

## ✅ Fitur Lengkap

### 🔐 Autentikasi
- Register, Login, Logout
- Middleware `auth` & `guest`
- Hash password dengan bcrypt

### 📷 Foto
- Unggah foto (JPG, PNG, GIF, WEBP, max 5MB)
- Edit judul, deskripsi, album, visibilitas
- Hapus foto (file ikut terhapus dari storage)
- **Visibilitas Publik/Privat** — toggle kapan saja

### ❤️ Like
- Like/unlike foto via AJAX (tanpa reload halaman)
- Counter like realtime
- Hanya user login yang bisa like

### 📂 Album
- Buat, edit, hapus album
- Foto bisa dimasukkan ke album saat unggah / edit
- Filter galeri berdasarkan album
- Cover album otomatis dari foto terbaru

### 🌍 Explore (Galeri Publik)
- Halaman publik — semua foto dari semua user yang di-set Publik
- Bisa diakses tanpa login
- Pencarian foto publik
- Tampilkan nama fotografer

---

## 🗃️ Struktur Database

### `users`
| Kolom | Tipe | Keterangan |
|-------|------|------------|
| id | BIGINT PK | |
| name | VARCHAR(255) | |
| email | VARCHAR(255) UNIQUE | |
| password | VARCHAR(255) | bcrypt |
| role | ENUM('user','admin') | default: user |

### `albums`
| Kolom | Tipe | Keterangan |
|-------|------|------------|
| id | BIGINT PK | |
| user_id | FK → users | CASCADE DELETE |
| name | VARCHAR(255) | |
| description | TEXT NULLABLE | |

### `photos`
| Kolom | Tipe | Keterangan |
|-------|------|------------|
| id | BIGINT PK | |
| user_id | FK → users | CASCADE DELETE |
| album_id | FK → albums NULLABLE | SET NULL |
| title | VARCHAR(255) | |
| description | TEXT NULLABLE | |
| filename | VARCHAR(255) | UUID.ext |
| original_name | VARCHAR(255) | |
| mime_type | VARCHAR(255) | |
| file_size | BIGINT | bytes |
| is_public | BOOLEAN | default: false |

### `likes`
| Kolom | Tipe | Keterangan |
|-------|------|------------|
| id | BIGINT PK | |
| user_id | FK → users | CASCADE DELETE |
| photo_id | FK → photos | CASCADE DELETE |
| UNIQUE | (user_id, photo_id) | 1 like per user per foto |

---

## 🚀 Cara Setup

### Prasyarat
- PHP 8.2+
- Composer
- MySQL 8.0+
- Laravel 11

### Langkah Instalasi

```bash
# 1. Buat project Laravel baru
composer create-project laravel/laravel lensify

# 2. Copy semua file dari ZIP ini ke project:
#    - Timpa file di app/, database/, resources/, routes/

# 3. Konfigurasi .env
cp .env.example .env
php artisan key:generate
```

**Edit `.env`:**
```env
APP_NAME=Lensify
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=lensify
DB_USERNAME=root
DB_PASSWORD=
```

```bash
# 4. Buat database MySQL
mysql -u root -e "CREATE DATABASE lensify CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"

# 5. Migrasi + seeder
php artisan migrate --seed

# 6. Buat symlink storage (wajib untuk akses foto)
php artisan storage:link

# 7. Jalankan server
php artisan serve
```

Buka: **http://localhost:8000**

---

## 👤 Akun Default

| Role  | Email                | Password |
|-------|----------------------|----------|
| Admin | admin@lensify.com    | password |
| User  | user@lensify.com     | password |

---

## 📁 File yang Di-copy ke Project

```
app/
  Http/Controllers/
    AuthController.php
    PhotoController.php
    AlbumController.php
    LikeController.php
    ExploreController.php
  Models/
    User.php
    Photo.php
    Album.php
    Like.php
  Providers/
    AppServiceProvider.php

database/
  migrations/
    2024_01_01_000001_create_users_table.php
    2024_01_01_000002_create_albums_table.php
    2024_01_01_000003_create_photos_table.php
    2024_01_01_000004_create_likes_table.php
  seeders/
    DatabaseSeeder.php

resources/views/
  layouts/app.blade.php
  auth/
    login.blade.php
    register.blade.php
  photos/
    index.blade.php
    show.blade.php
    create.blade.php
    edit.blade.php
  albums/
    index.blade.php
    show.blade.php
    create.blade.php
    edit.blade.php
  explore/
    index.blade.php

routes/web.php
```

---

## 🔗 Semua Route

| Method | URL | Nama Route | Auth |
|--------|-----|------------|------|
| GET | /explore | explore.index | ❌ |
| GET | /photos/{id} | photos.show | ❌ (jika publik) |
| GET | /login | login | Guest |
| POST | /login | - | Guest |
| GET | /register | register | Guest |
| POST | /register | - | Guest |
| POST | /logout | logout | ✅ |
| GET | /photos | photos.index | ✅ |
| GET | /photos/create | photos.create | ✅ |
| POST | /photos | photos.store | ✅ |
| GET | /photos/{id}/edit | photos.edit | ✅ |
| PUT | /photos/{id} | photos.update | ✅ |
| DELETE | /photos/{id} | photos.destroy | ✅ |
| PATCH | /photos/{id}/visibility | photos.visibility | ✅ |
| POST | /photos/{id}/like | photos.like | ✅ |
| GET | /albums | albums.index | ✅ |
| GET | /albums/create | albums.create | ✅ |
| POST | /albums | albums.store | ✅ |
| GET | /albums/{id} | albums.show | ✅ |
| GET | /albums/{id}/edit | albums.edit | ✅ |
| PUT | /albums/{id} | albums.update | ✅ |
| DELETE | /albums/{id} | albums.destroy | ✅ |

---

## ⚠️ Catatan Penting

1. **`php artisan storage:link`** wajib dijalankan agar foto dapat diakses via URL
2. Foto disimpan di `storage/app/public/photos/`
3. Nama file menggunakan **UUID** untuk keamanan
4. Like menggunakan **AJAX** — pastikan `meta[name="csrf-token"]` ada di layout (sudah ada)
5. Foto **privat** hanya bisa dilihat oleh pemilik dan admin
6. Menghapus album **tidak menghapus foto** (album_id di foto di-set null)
