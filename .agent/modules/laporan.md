# Modul Laporan

> Status: **BELUM TERSEDIA**
> Sumber kebenaran: source code aktual `C:\xampp\htdocs\management-rumah_sakit`.
> Yang ada: 2 permission (`laporan.view`, `laporan.export`) dan widget ringkasan
> di dashboard.
> Yang tidak ada: tabel, model, controller, route, view, FormRequest, ekspor,
> dan test.
> **Semua diagram di bawah adalah RENCANA — bukan alur aktif.**

## 1. Deskripsi & Tujuan

Rencana modul laporan: ringkasan operasional dan keuangan serta ekspor data
untuk kebutuhan manajemen. Saat ini tidak ada modul bernama Laporan di kode;
permintaan pengguna masih dilayani sebagian oleh halaman dashboard yang
menampilkan statistik, grafik, antrean, dan aktivitas terbaru.
Bukti: `RolePermissionSeeder.php:37,47-51,59,77-79`,
`DashboardController.php:23-135`, `resources/views/pages/dashboard.blade.php`.

## 2. Aktor & Hak Akses

| Permission | Pemegang (seeder) | Dipakai? |
|---|---|---|
| `laporan.view` | Super Admin, Admin, Kasir | Tidak (hanya `dashboard.view` yang aktif) |
| `laporan.export` | Super Admin, Admin — **Kasir tidak mendapat** | Tidak |

Bukti: `RolePermissionSeeder.php:37,47-51,59,77-79`. Tidak ada middleware
`permission:laporan.*`, tidak ada item sidebar Laporan, dan tidak ada tombol
ekspor di dashboard.

## 3. Bisnis Proses (Activity Diagram) — RENCANA — bukan alur aktif

```mermaid
%% RENCANA — bukan alur aktif
flowchart TD
    A[Manajer membuka laporan]:::plan --> B[Pilih jenis & rentang periode]:::plan
    B --> C{Akses laporan.export?}:::plan
    C -- Ya --> D[Tampilkan tabel + unduh file]:::plan
    C -- Tidak --> E[Tampilkan tabel saja]:::plan
    classDef plan stroke-dasharray: 5 5;
```

Kondisi aktual: tidak ada halaman, tidak ada filter periode, dan tidak ada
ekspor. Dashboard memakai periode hardcoded (hari ini, bulan ini, 7 hari, 6 bulan).

## 4. Use Case Diagram — RENCANA — bukan alur aktif

```mermaid
%% RENCANA — bukan alur aktif
flowchart LR
    A[Super Admin]:::plan --> UC1[Lihat laporan]:::plan
    A --> UC2[Ekspor laporan]:::plan
    B[Admin]:::plan --> UC1
    B --> UC2
    C[Kasir]:::plan --> UC1
    UC1 --> S[Dashboard saat ini: statistik & grafik]:::plan
    classDef plan stroke-dasharray: 5 5;
```

## 5. Sequence Diagram — RENCANA — bukan alur aktif

```mermaid
%% RENCANA — bukan alur aktif
sequenceDiagram
    note over Manajer,DB: RENCANA — bukan alur aktif
    participant Manajer
    participant Controller as LaporanController (belum ada)
    participant DB as Model Kunjungan/Pembayaran/Obat
    Manajer->>Controller: GET /laporan?dari=&sampai=
    Controller->>DB: agregasi periode
    DB-->>Controller: hasil
    Controller-->>Manajer: tabel / file ekspor
```

## 6. Workflow Penggunaan

Kondisi aktual — satu-satunya permukaan "laporan" adalah dashboard:

- Kartu statistik: total pasien, dokter, perawat, kunjungan hari ini, okupansi,
  stok obat menipis, pendapatan bulan ini (`DashboardController.php:27-50`).
- Grafik kunjungan 7 hari dan pendapatan 6 bulan (`:52-53,91-135`).
- Daftar antrean dan aktivitas terbaru (`:55-65`).
- Notifikasi stok obat di header (`AppServiceProvider.php:25-33`).

Rencana (M6): modul laporan terpisah dengan filter periode, tabel
kunjungan/pendapatan/obat, dan ekspor yang dilindungi `laporan.export` — belum
ada di kode. Lihat Bab 19 blueprint.

## 7. Input & Output Data

Tidak ada FormRequest, tabel, atau field input. Yang tersedia hanya data
turunan di dashboard:

| Data | Sumber | Periode | Baris |
|---|---|---|---|
| Kunjungan hari ini | `Kunjungan::whereDate(...)->count()` | hari ini | `:30` |
| Pendapatan | `Pembayaran::sum('jumlah_bayar')` | bulan berjalan | `:47-50` |
| Grafik kunjungan | `groupBy` tanggal + zero-fill | 7 hari | `:91-113` |
| Grafik pendapatan | `groupBy('Y-m')` + zero-fill | 6 bulan | `:115-135` |
| Stok menipis | `Obat::where('stok','<',10)` | all-time | `:41-45` |

Output dashboard: HTML + data Chart.js melalui `@json`. Tidak ada CSV/XLSX/PDF.

## 8. Validasi & Aturan Bisnis

Yang sudah ada: `laporan.view` dan `laporan.export` di-seed; seluruh akses
dashboard hanya memeriksa `dashboard.view` (`DashboardController.php:20`).

Yang belum ada: validasi rentang tanggal, batas periode, pembatasan data per
role, perlindungan ekspor dengan `laporan.export`, dan pencatatan audit unduhan.
Kasir memiliki `laporan.view` tetapi bukan `laporan.export`.

## 9. Relasi Database (ER Diagram)

Tidak ada tabel `laporan`. Laporan akan dibangun dari tabel yang sudah ada:

**RENCANA — bukan alur aktif**

```mermaid
%% RENCANA — bukan alur aktif
erDiagram
    PASIEN ||--o{ KUNJUNGAN : "pasien_id"
    DOKTER ||--o{ KUNJUNGAN : "dokter_id"
    KUNJUNGAN ||--o| TAGIHAN : "kunjungan_id"
    TAGIHAN ||--o{ PEMBAYARAN : "tagihan_id"
    OBAT ||--o{ RESEP_DETAIL : "obat_id"
```

Semua entitas di atas adalah skema yang sudah ada; modul Tagihan, Pembayaran,
dan Resep masih BELUM TERSEDIA sebagai fitur.

## 10. Model / Controller / Route / View / FormRequest

| Artefak | Kondisi aktual |
|---|---|
| Model / tabel / migration | TIDAK ADA |
| Controller / Route / View / FormRequest / Test | TIDAK ADA |
| Permission | `laporan.view`, `laporan.export` — ADA di seeder, belum dipakai |
| Permukaan pengganti | Dashboard (`DashboardController.php`, `pages.dashboard`) |

## 11. Panduan Penggunaan Langkah demi Langkah

**Tidak tersedia sebagai modul.** Pengguna dapat membuka dashboard (`/`) dan
melihat ringkasan dengan periode bawaan; tidak ada pilihan periode, filter,
maupun tombol unduh.

Prasyarat M6 (RENCANA): controller + view + route dengan
`permission:laporan.view`, filter tanggal, ekspor dengan
`permission:laporan.export`, sidebar, dan test. Belum ada di kode.

## 12. Status Implementasi & Catatan Pengembangan

- **BELUM TERSEDIA** sebagai modul; hanya permission dan ringkasan dashboard.
- Dashboard menggabungkan data lintas modul tanpa `@can` per widget dan
  memakai markup inline.
- Target **M6** (blueprint Bab 19, bersama tagihan dan pembayaran); konsolidasi
  dashboard dan hardening RBAC menyusul di **M7**.

## 13. Referensi Sumber

- `database/seeders/RolePermissionSeeder.php:37,47-51,59,73-79`
- `app/Http/Controllers/DashboardController.php:20,23-135`
- `resources/views/pages/dashboard.blade.php`
- `app/Providers/AppServiceProvider.php:25-33`
- `app/Models/Kunjungan.php:30-63`; `app/Models/Pembayaran.php:22-38`
