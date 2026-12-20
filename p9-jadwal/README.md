# Praktikum PBO Pertemuan 9 - Validation, Search, Filter & Pagination

Nama: Muhammad Farrid Andaris
NIM: 20251020022
Prodi: TI 1/3

## Tentang aplikasi

Lanjutan dari project jadwal BAAK yang sebelumnya. Kali ini datanya udah pindah dari session ke database MySQL (pakai Eloquent), terus ditambah validasi lewat Form Request, fitur cari dan filter, pagination, sama penanganan error. Pola yang dipakai tetap Route -> Controller -> Blade.

Kalau dibandingin sama contoh di modul (Inventaris Lab), padanannya begini:
- Category -> Ruang
- Equipment -> Jadwal (kode, mata kuliah, kategori, dosen, waktu, jumlah peserta, kondisi)

## Cara menjalankan

1. Clone repo ini, masuk ke foldernya
2. `composer install`
3. Salin `.env.example` jadi `.env` (Windows: `copy .env.example .env`), terus `php artisan key:generate`
4. Buat database kosong bernama `pbo_jadwal` di MySQL
5. Cek isi `.env`, harus kayak gini:
   ```
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=pbo_jadwal
   DB_USERNAME=root
   DB_PASSWORD=
   SESSION_DRIVER=file
   ```
6. `php artisan migrate`
7. `php artisan db:seed --class=JadwalSeeder` (isinya 15 jadwal dan 4 ruang contoh)
8. `php artisan serve`, terus buka `http://127.0.0.1:8000/jadwal`

Tampilannya pakai Bootstrap dari CDN, jadi browsernya butuh internet.

## Yang ditambahin di pertemuan ini

- Form Request: `StoreJadwalRequest` dan `UpdateJadwalRequest`. Kode jadwal otomatis dirapihin (spasi dibuang, jadi huruf besar) sebelum divalidasi. Di versi update, aturan unique pakai `ignore()` supaya jadwal yang lagi diedit nggak dianggap duplikat sama dirinya sendiri.
- Pesan error per kolom di Blade pakai `@error`, dan isian lama tetap kepakai lewat `old()`.
- Search (kode, mata kuliah, dosen), filter ruang, dan filter kondisi. Kondisi OR di pencarian dibungkus closure biar filter lainnya nggak ikut kebuang.
- Pagination 10 data per halaman, pakai `withQueryString()` biar filter nggak hilang pas pindah ke halaman 2.
- Error handling: hapus ruang yang masih dipakai jadwal ditangkap pakai `try-catch QueryException` (pesan ramah buat user, detailnya tetap masuk `storage/logs/laravel.log`), dan ada halaman 404 sendiri di `resources/views/errors/404.blade.php`.

## File utama

- `app/Http/Requests/StoreJadwalRequest.php` dan `UpdateJadwalRequest.php`
- `app/Http/Controllers/JadwalKuliahController.php` dan `RuangController.php`
- `app/Models/Jadwal.php` dan `Ruang.php`
- `database/migrations/` (tabel `ruang` dan `jadwal`) dan `database/seeders/JadwalSeeder.php`
- `routes/web.php`
- `resources/views/` (layout, `jadwal/`, `ruang/`, `errors/404.blade.php`)

## Catatan

Ruang yang masih punya jadwal nggak bisa dihapus (foreign key `restrictOnDelete`). Ruang Seminar sengaja dibiarkan kosong biar bisa dipakai nyoba hapus yang berhasil. Hasil pengujian 8 skenario ada di laporan terpisah.
