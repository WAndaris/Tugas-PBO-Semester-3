# UTS Praktik PBO - Pengelolaan Jadwal BAAK

Nama: Muhammad Farrid Andaris
NIM: 20251020022
Prodi: TI 1/3

## Tentang aplikasi

Aplikasi sederhana buat ngelola jadwal kuliah di BAAK, dibikin pakai Laravel 13 dengan pola Route -> Controller -> Blade. Fiturnya CRUD lengkap: lihat daftar, lihat detail, tambah, edit, dan hapus jadwal. Nggak pakai database, semua datanya disimpan di session (driver file).

## Cara menjalankan

1. Clone repo ini, terus masuk ke foldernya
2. Jalankan `composer install`
3. Salin `.env.example` jadi `.env` (di Windows: `copy .env.example .env`)
4. Jalankan `php artisan key:generate`
5. Cek di `.env`, pastikan ada baris `SESSION_DRIVER=file`
6. Jalankan `php artisan serve`
7. Buka `http://127.0.0.1:8000/jadwal`

Nggak perlu `php artisan migrate` karena aplikasinya nggak pakai database.

## Daftar route

- GET `/jadwal` -> `jadwal.index`
- GET `/jadwal/create` -> `jadwal.create`
- POST `/jadwal` -> `jadwal.store`
- GET `/jadwal/{kode}` -> `jadwal.show`
- GET `/jadwal/{kode}/edit` -> `jadwal.edit`
- PUT/PATCH `/jadwal/{kode}` -> `jadwal.update`
- DELETE `/jadwal/{kode}` -> `jadwal.destroy`

Semuanya diarahin ke `JadwalKuliahController`. Route `/jadwal/create` sengaja ditulis sebelum `/jadwal/{kode}` biar kata "create" nggak dianggap sebagai kode jadwal.

## File utama

- `routes/web.php` untuk definisi route
- `app/Http/Controllers/JadwalKuliahController.php` untuk logika CRUD
- `resources/views/layouts/app.blade.php` untuk layout utama
- `resources/views/jadwal/` isinya `index`, `show`, `create`, `edit`, dan `_form` (form yang dipakai bareng sama create dan edit)

## Catatan

Pas halaman pertama dibuka, ada 3 jadwal contoh yang otomatis dimasukin ke session. Karena disimpan di session, datanya bakal balik ke awal kalau cookie session dihapus atau session-nya habis. Kode jadwal otomatis diubah jadi huruf besar dan nggak boleh sama dengan kode yang udah ada. Kalau semua jadwal dihapus, halaman daftar nampilin pesan kalau datanya masih kosong.