# Modul Dashboard

> Status: **SELESAI**
> Sumber kebenaran: source code aktual `C:\xampp\htdocs\management-rumah_sakit`.
> Induk: [`blueprint.md`](../blueprint.md) · Indeks: [`index.md`](index.md).
> Widget aktif dan terverifikasi, tetapi memakai periode hardcoded dan membaca
> data lintas modul tanpa pemeriksaan permission per widget.

## 1. Deskripsi & Tujuan

Satu halaman ringkasan operasional: kartu statistik, insight pendapatan/
okupansi/stok, dua grafik Chart.js, antrean kunjungan hari ini, dan aktivitas
kunjungan terakhir. Tidak ada filter periode dari request dan tidak ada modul
laporan terpisah. Bukti: `app/Http/Controllers/DashboardController.php:23-135`,
`resources/views/pages/dashboard.blade.php:1-312`.

## 2. Aktor & Hak Akses

| Role | Akses | Bukti |
|---|---|---|
| Semua 7 role | `dashboard.view` → `GET /` | `RolePermissionSeeder.php:28,47-80` |
| Middleware | `auth` (grup) + `permission:dashboard.view` (controller) | `routes/web.php:22`, `DashboardController.php:18-21` |

Tidak ada `@can` per widget di `dashboard.blade.php`. Notifikasi lonceng stok
obat di header juga tampil global tanpa `obat.view`
(`AppServiceProvider.php:25-33`, `layouts/app.blade.php:240-262`).

## 3. Bisnis Proses (Activity Diagram)

```mermaid
flowchart TD
    A[User login] --> B[GET / · auth + permission dashboard.view]
    B --> C[DashboardController::index]
    C --> D[Query: Pasien, Dokter, Perawat, Kunjungan, Kamar, TempatTidur, Obat, Pembayaran]
    D --> E[Zero-fill grafik 7 hari & 6 bulan]
    E --> F[compact data → pages.dashboard]
    F --> G[Render kartu, insight, chart, antrean, aktivitas]
    G --> H{Filter periode?}
    H -- Tidak ada --> I[Periode hardcoded di controller]
```

## 4. Use Case Diagram

```mermaid
flowchart LR
    A[Super Admin / Admin] --> UC1[Lihat statistik & grafik]
    B[Dokter / Perawat] --> UC1
    C[Petugas Pendaftaran] --> UC1
    D[Farmasi] --> UC1
    E[Kasir] --> UC1
    UC1 --> UC2[Lihat antrean kunjungan hari ini]
    UC1 --> UC3[Lihat pendapatan bulan ini]
    UC1 --> UC4[Lihat stok obat menipis]
```

## 5. Sequence Diagram

```mermaid
sequenceDiagram
    participant U as Petugas
    participant R as GET /
    participant C as DashboardController
    participant M as Eloquent Models
    participant V as dashboard.blade.php
    U->>R: Buka dashboard
    R->>C: index()
    C->>M: count(), whereDate(), whereBetween(), groupBy()
    M-->>C: Hasil agregat
    C->>C: zero-fill 7 hari & 6 bulan
    C->>V: compact(...)
    V-->>U: HTML + Chart.js (@json)
```

## 6. Workflow Penggunaan

`GET /` → middleware `auth` → middleware `permission:dashboard.view` →
`DashboardController::index()` → kumpulan query agregat → `compact()` →
`pages.dashboard`. Tidak ada redirect/flash khusus dashboard, tidak ada request
filter, dan tidak ada form periode di view.

## 7. Input & Output Data

| Widget | Sumber / query | Periode | Baris controller |
|---|---|---|---|
| Total pasien/dokter/perawat | `count()` Eloquent | all-time | 27-29 |
| Kunjungan hari ini | `Kunjungan::whereDate(...)` | hari ini | 30 |
| Okupansi | `terisi / total tempat tidur` × 100 | all-time | 33-38 |
| Stok obat menipis | `Obat::where('stok','<',10)->count()` | all-time | 41, 42-45 |
| Pendapatan | `Pembayaran::sum('jumlah_bayar')` | bulan berjalan | 47-50 |
| Grafik kunjungan | `groupBy(tanggal)` + zero-fill | 7 hari | 91-113 |
| Grafik pendapatan | `groupBy('Y-m')` + zero-fill | 6 bulan | 115-135 |
| Antrean & aktivitas | `Kunjungan::with(['pasien','dokter'])` | hari ini / latest 5 | 55-65 |

Data dikirim via `compact()` di `:67-88`. Helper JS: `parseData(canvas)`
(`resources/js/app.js:71-74`), `chartTheme()` (`:76-81`), chart bar (`:85-117`),
chart line (`:119-160`), listener `theme-changed` (`:162-171`).

## 8. Validasi & Aturan Bisnis

- Tidak ada FormRequest dan tidak ada input pengguna yang divalidasi.
- Semua periode ditentukan di controller: hari ini, bulan ini, 7 hari, 6 bulan, all-time.
- Cast pendukung: `Kunjungan.tanggal_kunjungan => date` (`Kunjungan.php:23-28`),
  `Pembayaran.tanggal_pembayaran => datetime`, `jumlah_bayar => decimal:2`
  (`Pembayaran.php:22-28`).
- DataChart dikirim aman dengan `@json` / `@js`, bukan `{!! !!}`.
- Label "Okupansi Kamar" sebenarnya rasio **tempat tidur**; `$kamarTersedia`
  juga berisi jumlah tempat tidur `tersedia` (`:32-38`).
- "Aktivitas terbaru" memakai `latest()` = `created_at`, bukan `tanggal_kunjungan`.

## 9. Relasi Database (ER Diagram)

```mermaid
erDiagram
    PASIEN ||--o{ KUNJUNGAN : "pasien_id"
    DOKTER ||--o{ KUNJUNGAN : "dokter_id"
    KUNJUNGAN ||--o| RAWAT_INAP : "kunjungan_id"
    TAGIHAN ||--o{ PEMBAYARAN : "tagihan_id"
    KAMAR ||--o{ TEMPAT_TIDUR : "kamar_id"
    OBAT ||--o| RESEP_DETAIL : "obat_id"
```

Dashboard hanya membaca tabel; tidak ada modifikasi data. Models yang di-import:
`Pasien`, `Dokter`, `Perawat`, `Kunjungan`, `RawatInap`, `Kamar`, `TempatTidur`,
`Obat`, `Pembayaran` (`DashboardController.php:5-14`).

## 10. Model / Controller / Route / View / FormRequest

| Aksi | Method | URI | Nama route | Middleware | Output |
|---|---|---|---|---|---|
| Lihat dashboard | GET | `/` | `dashboard` | `auth`, `permission:dashboard.view` | `pages.dashboard` |

- Controller: `app/Http/Controllers/DashboardController.php`
- View: `resources/views/pages/dashboard.blade.php`
- JS: `resources/js/app.js`; Layout: `resources/views/layouts/app.blade.php`
- FormRequest: **tidak ada**
- Query global: `app/Providers/AppServiceProvider.php:25-33` (`View::share('lowStockCount', ...)`)

## 11. Panduan Penggunaan Langkah demi Langkah

1. Login dengan role apa pun yang memiliki `dashboard.view` (semua role).
2. Halaman `/` menampilkan kartu ringkasan tanpa perlu memilih periode.
3. Gulir ke grafik untuk melihat kunjungan 7 hari terakhir dan pendapatan 6 bulan terakhir.
4. Lihat kartu "Informasi Antrean" untuk antrean hari ini (maksimal 5 data).
5. Lihat "Aktivitas Terbaru" (5 kunjungan terakhir berdasarkan `created_at`).
6. Ikon lonceng di header menampilkan jumlah jenis obat dengan stok < 10.

Tidak ada tombol filter, ekspor, atau "lihat semua" di dashboard saat ini.

## 12. Status Implementasi & Catatan Pengembangan

- **SELESAI** secara fungsional. Test: `Phase2Test.php:52-97`, `Phase3Test.php:22-33`,
  `LoginRedesignTest.php:76-85`.
- **TERVERIFIKASI 2026-11-26**: failure lama pada
  `test_super_admin_dapat_melihat_dashboard_dan_data` dan
  `test_dashboard_menampilkan_data_nyata_dari_database` tidak terulang saat
  `php artisan test` dijalankan ulang (39 passed). Label `PERLU VERIFIKASI` dicabut.
- Utang teknis: `$rawatInapAktif` (`:31`) dikirim ke view lewat `compact()` (`:72`)
  tetapi tidak dirender di `dashboard.blade.php`; `lowStockCount` dihitung dua kali
  (Provider + controller); dashboard memakai
  markup inline, bukan komponen bersama; daftar dibatasi 4/5 tanpa tautan lanjutan;
  widget tanpa `@can` per permission.
- Rencana: M7 konsolidasi dashboard — lihat blueprint Bab 19.

## 13. Referensi Sumber

- `routes/web.php:22`; `app/Http/Controllers/DashboardController.php:5-135`
- `resources/views/pages/dashboard.blade.php:30-311`; `resources/js/app.js:71-171`
- `app/Providers/AppServiceProvider.php:25-33`
- `resources/views/layouts/app.blade.php:240-262`
- `app/Models/Kunjungan.php:23-63`; `app/Models/Pembayaran.php:22-38`
- `database/seeders/RolePermissionSeeder.php:28,47-80`
- `.phpunit.result.cache:1` (diperbarui oleh `php artisan test` 2026-11-26)
