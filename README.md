# ChordVerse

Aplikasi web pencarian dan koleksi chord gitar. Pengguna dapat mencari chord berdasarkan judul lagu atau nama artis, menjelajah lagu per genre, menyimpan lagu favorit, serta mengunggah chord miliknya sendiri. Dibuat dengan Laravel 10 + PHP 8.1, MySQL, Blade, dan Bootstrap 5.3 sebagai tugas akhir mata kuliah pemrograman lanjut, dengan penerapan OOP, MVC, Eloquent, Policy, dan desain database.

## Kompatibilitas

- PHP 8.1.x
- Laravel 10.x
- MySQL / MariaDB
- Node.js + npm (untuk build aset Vite)
- Laragon 6.0 (opsional, Windows)
- Blade + Bootstrap 5.3 (CDN)

## Instalasi

```bash
git clone https://github.com/filadlv/chordverse.git
cd chordverse
composer install
cp .env.example .env
php artisan key:generate
```

Buat database MySQL:

```sql
CREATE DATABASE chordverse
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;
```

Sesuaikan bagian database pada `.env`, misalnya:

```env
APP_NAME=ChordVerse
APP_ENV=local
APP_DEBUG=true
APP_URL=http://127.0.0.1:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=chordverse
DB_USERNAME=root
DB_PASSWORD=
```

Lalu siapkan storage, skema, data awal, dan aset frontend:

```bash
php artisan storage:link
php artisan migrate --seed
npm install
npm run build
```

Jalankan aplikasinya, lalu buka `http://127.0.0.1:8000`:

```bash
php artisan serve
```

Jika memakai Laragon, letakkan folder di `C:\laragon\www\chordverse`, sesuaikan `APP_URL` di `.env` (misalnya `http://chordverse.test`), klik **Reload** pada Laragon, lalu buka domain tersebut.

`vendor/`, `node_modules/`, dan `public/build` tidak disertakan di repo karena dibuat oleh `composer install`, `npm install`, dan `npm run build`. Ketiga langkah itu wajib dijalankan sekali setelah clone.

Aset CSS/JS dikompilasi dengan Vite dari `resources/css/app.css` dan `resources/js/app.js`. Saat mengembangkan tampilan, jalankan `npm run dev` di terminal terpisah agar perubahan langsung ter-rebuild.

## Akun demo

Admin:

```text
email    : admin@chordverse.test
username : admin
password : Admin12345!
```

User:

```text
email    : user@chordverse.test
username : demouser
password : User12345!
```

## Fitur

- Home
- Search semua genre
- Search khusus genre
- Genre Pop, Rock, K-Pop, Indie dan genre lain
- Lagu populer berdasarkan views
- Detail chord
- Copy chord
- Auto scroll chord dengan tiga pilihan kecepatan
- Register
- Login dengan email atau username
- Logout
- Tambah chord
- Edit chord milik sendiri
- Hapus chord milik sendiri
- Admin dapat mengelola chord melalui Policy
- Bookmark
- Profil
- Lagu Saya
- Bookmark
- Pengaturan akun
- Ganti password
- Upload cover
- Default cover
- Foto profil (avatar) dengan fallback inisial
- Validasi server-side
- Migration
- Seeder
- Relasi Eloquent
- OOP MVC
- Policy Laravel
- Komponen Blade reusable: `song-card`, `genre-card`, `avatar`, `empty-state`

## Struktur database

```text
users
  └── songs
       └── genres

users
  └── bookmarks
       └── songs
```

### Kontrak data

Field dan aturan yang dipakai bersama antar modul:

| Tabel | Kolom | Aturan |
| --- | --- | --- |
| `users` | `name`, `username`, `email`, `password` | `username` dan `email` unik; login boleh memakai salah satunya; password disimpan dalam bentuk hash. |
| `users` | `role` | Hanya `user` atau `admin`, default `user`. |
| `users` | `avatar` | Nullable, berisi path relatif pada disk `public`. |
| `genres` | `name`, `slug` | Keduanya unik; `slug` dipakai untuk URL `/genre/{slug}`. |
| `genres` | `is_featured` | Boolean, menentukan genre yang tampil lebih dulu di beranda. |
| `songs` | `user_id` | Pemilik chord, `cascadeOnDelete` saat user dihapus. |
| `songs` | `genre_id` | Wajib ada, `restrictOnDelete` sehingga genre tidak bisa dihapus selama masih dipakai lagu. |
| `songs` | `title`, `artist` | Maksimal 150 karakter, dipakai untuk pencarian `LIKE`. |
| `songs` | `chord` | Wajib, teks bebas berisi chord dan lirik dengan penanda bagian `[Intro]`, `[Verse]`, `[Chorus]`, `[Outro]`. |
| `songs` | `notes`, `cover` | Nullable; `cover` menyimpan path relatif disk `public` (contoh `covers/lagu.jpg`) dan dibaca lewat `cover_url`. |
| `songs` | `views` | Unsigned integer, default 0, bertambah setiap halaman detail dibuka. |
| `bookmarks` | `user_id` + `song_id` | Primary key gabungan tanpa kolom `id`, `cascadeOnDelete` saat user atau lagu dihapus. |

Perubahan kolom dilakukan lewat migration baru, bukan dengan mengubah migration yang sudah dijalankan, agar instalasi bersih dan database tim tetap sinkron.

## Aset frontend

```text
resources/css/app.css     sistem visual (warna, tipografi, card, chord box, avatar)
resources/js/app.js       interaksi: copy chord, auto scroll, inisialisasi axios
resources/views/components/  komponen Blade reusable
```

Bootstrap 5.3 dimuat lewat CDN, sedangkan styling kustom dan interaksi dikompilasi oleh Vite.

## Penerapan OOP

Model:

```text
User
Genre
Song
```

Controller:

```text
HomeController
AuthController
GenreController
SongController
BookmarkController
ProfileController
```

Validasi:

```text
RegisterRequest
SongRequest
ProfileUpdateRequest
```

Policy:

```text
SongPolicy
```

Relasi:

```text
User hasMany Song
Genre hasMany Song
Song belongsTo User
Song belongsTo Genre
User belongsToMany Song
```

Aturan kepemilikan chord diperiksa oleh Policy di server sehingga user tidak dapat mengedit/menghapus chord milik user lain hanya dengan mengubah ID URL.
