# Aplikasi Manajemen Tugas

Aplikasi web untuk mengelola tugas perkuliahan. Pengguna dapat memantau tenggat dan progres tugas, sedangkan admin dapat mengelola akun pengguna.

## Fitur

- Login dan akses berdasarkan peran: admin, dosen, dan mahasiswa.
- Membuat, mengubah, mencari, memfilter, dan menghapus tugas.
- Menyimpan informasi mata kuliah, deskripsi, sub-tugas, prioritas, status, dan tenggat.
- Memperbarui status tugas dan melihat ringkasan progres serta tenggat di dashboard.
- Admin dapat membuat dan menghapus akun pengguna.

## Teknologi

- PHP 8.2 atau lebih baru
- Laravel 12
- Composer
- Node.js dan npm
- MySQL

## Instalasi

1. Clone repository, lalu masuk ke folder proyek:

   ```bash
   git clone https://github.com/cardfrans/aplikasi_manajemen_tugas.git
   cd aplikasi_manajemen_tugas
   ```

2. Pasang dependency PHP dan siapkan file environment:

   ```bash
   composer install
   ```

   Salin `.env.example` menjadi `.env` jika belum dibuat oleh Composer:

   ```powershell
   Copy-Item .env.example .env
   ```

   Pada macOS/Linux, gunakan `cp .env.example .env`.

3. Buat application key:

   ```bash
   php artisan key:generate
   ```

4. Buat database MySQL kosong, misalnya:

   ```sql
   CREATE DATABASE db_aplikasi_manajemen
       CHARACTER SET utf8mb4
       COLLATE utf8mb4_unicode_ci;
   ```

   `.env.example` sudah menggunakan MySQL. Periksa dan sesuaikan `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, dan `DB_PASSWORD` dengan konfigurasi server MySQL Anda.

5. Atur kata sandi akun awal di `.env` sebelum menjalankan seeder:

   ```dotenv
   SEED_ADMIN_PASSWORD=
   SEED_LECTURER_PASSWORD=
   SEED_STUDENT_PASSWORD=
   ```

   Isi setiap nilai dengan kata sandi yang kuat. File `.env` tidak diunggah ke Git. Seeder melewati pembuatan akun jika kata sandi terkait belum diisi, dan tidak mengubah kata sandi akun yang sudah ada.

6. Jalankan migrasi dan seeder, lalu pasang serta build asset frontend:

   ```bash
   php artisan migrate --seed
   npm install
   npm run build
   ```

## Menjalankan aplikasi

Untuk pengembangan, jalankan:

```bash
composer run dev
```

Perintah tersebut menjalankan server Laravel, Vite, queue worker, dan log viewer. Buka URL yang ditampilkan oleh server (biasanya `http://127.0.0.1:8000`). Hentikan proses dengan `Ctrl+C`.

Jika ingin menjalankan server dan Vite secara terpisah, gunakan dua terminal:

```bash
php artisan serve
```

```bash
npm run dev
```

## Akun awal

Seeder menyediakan akun berikut:

| Peran | Email |
|---|---|
| Admin | `admin@uvers.ac.id` |
| Dosen | `Setiawan@uvers.ac.id` |
| Mahasiswa | `rickynoviandri@uvers.ac.id` |

Gunakan kata sandi yang diatur pada variabel `SEED_*_PASSWORD` di `.env`. Seeder tidak menghapus data pengguna yang sudah ada, sehingga aman dijalankan kembali.

## Pengujian

Tes otomatis menggunakan SQLite in-memory agar tidak mengubah database MySQL aplikasi.

Jalankan tes dengan:

```bash
php artisan test
```
