# SIMRS Arunika Medika

Sistem Informasi Manajemen Rumah Sakit (SIMRS) Arunika Medika adalah aplikasi
berbasis web untuk mengelola data master rumah sakit dan akses pengguna.
Aplikasi ini dibangun dengan Laravel dan antarmuka Blade.

> **Status pengembangan:** fitur yang sudah aktif dan yang masih direncanakan
> dibedakan di bawah. Modul yang berstatus **BELUM TERSEDIA** belum dapat
> digunakan melalui aplikasi.

## Fitur yang tersedia

- Login, logout, dan pembatasan percobaan login.
- Dashboard statistik dan grafik.
- Pengelolaan data poli, pasien, dokter, perawat, spesialisasi, kamar, tempat
  tidur, dan obat.
- Pengelolaan pengguna serta role dan permission.
- Navigasi yang menyesuaikan permission pengguna.
- Antarmuka responsif dengan dukungan dark mode.

### BELUM TERSEDIA

Modul berikut belum memiliki alur aplikasi aktif:

- Jadwal dokter.
- Kunjungan atau pendaftaran pasien.
- Pemeriksaan awal dan rekam medis.
- Resep dan alur farmasi.
- Rawat inap.
- Tagihan, pembayaran, dan laporan.
- Registrasi serta reset password.

## Teknologi

- PHP 8.2+
- Laravel 12
- Spatie Laravel Permission
- Blade, Tailwind CSS 4, Alpine.js, Chart.js, dan Vite
- PHPUnit untuk pengujian

## Persiapan lokal

Pastikan PHP, Composer, Node.js/npm, dan database yang dikonfigurasi untuk
aplikasi telah tersedia.

1. Clone repository dan masuk ke direktori proyek:

   ```bash
   git clone https://github.com/gilanggemilang-cmd/Project-SIMRS-Arunika-Medika.git
   cd Project-SIMRS-Arunika-Medika
   ```

2. Pasang dependency:

   ```bash
   composer install
   npm install
   ```

3. Buat konfigurasi lokal. Jangan unggah `.env` atau memasukkan kredensial ke
   repository:

   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

   Di Windows PowerShell, salin file dengan
   `Copy-Item .env.example .env`; di Command Prompt gunakan
   `copy .env.example .env`. Sesuaikan koneksi database di `.env` untuk
   lingkungan lokal Anda.

4. Jalankan migration dan build frontend:

   ```bash
   php artisan migrate
   npm run build
   ```

5. Jalankan aplikasi:

   ```bash
   php artisan serve
   ```

   Buka alamat lokal yang ditampilkan Artisan di browser.

Untuk pengembangan frontend interaktif, jalankan `npm run dev` di terminal
terpisah.

## Seeder dan data pengembangan

Seeder proyek menambahkan data master, role/permission, dan akun pengembangan.
Tinjau `database/seeders/` sebelum menjalankan `php artisan db:seed`; gunakan
hanya pada database lokal/pengembangan yang sesuai. Jangan menggunakan akun
atau data seed sebagai kredensial produksi.

## Pengujian

Jalankan test dengan:

```bash
php artisan test
```

Build asset frontend dapat diverifikasi dengan:

```bash
npm run build
```

## Keamanan

- Jangan commit `.env`, password, token, API key, atau kredensial lainnya.
- Jangan gunakan data maupun akun pengembangan di lingkungan produksi.
- Sebelum deployment, tinjau konfigurasi environment, seeder, dan kesiapan
  modul yang diperlukan.

## Dokumentasi proyek

Blueprint arsitektur, status fitur, dan dokumentasi modul tersedia di direktori
`.agent/`.
