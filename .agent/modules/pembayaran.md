# Modul Pembayaran

> Status: **BELUM TERSEDIA**
> Sumber kebenaran: source code aktual `C:\xampp\htdocs\management-rumah_sakit`.
> Yang ada: migration, model, permission `pembayaran.manage`, relasi, dan
> pembacaan langsung oleh dashboard untuk pendapatan bulan berjalan.
> Yang tidak ada: controller, route, view, FormRequest, seeder data, dan test.
> **Semua diagram di bawah adalah RENCANA — bukan alur aktif.**

## 1. Deskripsi & Tujuan

Rencana modul pembayaran: kasir mencatat transaksi `tunai`, `transfer`,
`debit`, atau `qris` dengan nomor transaksi unik, jumlah bayar, tanggal, dan
catatan. Saat ini tabel hanya dibaca dashboard untuk kartu pendapatan dan
grafik 6 bulan.
Bukti: `database/migrations/2026_11_11_144240_create_pembayaran_table.php:12-37`,
`app/Http/Controllers/DashboardController.php:47-50,115-135`.

## 2. Aktor & Hak Akses

| Permission | Pemegang (seeder) | Dipakai? |
|---|---|---|
| `pembayaran.manage` | Super Admin, Admin, Kasir | Tidak |

Bukti: `RolePermissionSeeder.php:36,47-51,59,77-79`. Tidak ada middleware
aktif dan tidak ada menu pembayaran di sidebar.

## 3. Bisnis Proses (Activity Diagram) — RENCANA — bukan alur aktif

```mermaid
%% RENCANA — bukan alur aktif
flowchart TD
    A[Kasir membuka tagihan]:::plan --> B[Isi no_transaksi, jumlah, metode, tanggal]:::plan
    B --> C{No transaksi unik & jumlah > 0?}:::plan
    C -- Tidak --> D[Error validasi]:::plan
    C -- Ya --> E[Simpan pembayaran]:::plan
    E --> F{ Akumulasi >= total tagihan? }:::plan
    F -- Ya --> G[Tagihan status dibayar · belum ada di kode]:::plan
    F -- Tidak --> H[Tagihan status sebagian · belum ada di kode]:::plan
    classDef plan stroke-dasharray: 5 5;
```

Kondisi aktual: tidak ada kode yang menulis tabel pembayaran atau mengubah
status tagihan.

## 4. Use Case Diagram — RENCANA — bukan alur aktif

```mermaid
%% RENCANA — bukan alur aktif
flowchart LR
    K[Kasir]:::plan --> UC1[Catat pembayaran]:::plan
    A[Admin]:::plan --> UC2[Lihat riwayat pembayaran]:::plan
    D[Dashboard] --> UC3[Lihat pendapatan bulan ini]:::plan
    D --> UC4[Lihat grafik pendapatan 6 bulan]:::plan
    UC1 --> T[Tagihan · BELUM TERSEDIA]:::plan
    classDef plan stroke-dasharray: 5 5;
```

## 5. Sequence Diagram — RENCANA — bukan alur aktif

```mermaid
%% RENCANA — bukan alur aktif
sequenceDiagram
    note over Kasir,DB: RENCANA — bukan alur aktif
    participant Kasir
    participant Controller as PembayaranController (belum ada)
    participant DB as tabel pembayaran + tagihan
    Kasir->>Controller: POST /pembayaran
    Controller->>DB: cek no_transaksi unik & tagihan
    Controller->>DB: create pembayaran()
    Controller->>DB: update tagihan.status (rencana)
    DB-->>Controller: tersimpan
    Controller-->>Kasir: redirect + bukti transaksi
```

## 6. Workflow Penggunaan

Kondisi aktual: dashboard membaca pembayaran tanpa filter permission selain
`dashboard.view`:

- `Pembayaran::whereBetween('tanggal_pembayaran', [awal bulan, akhir bulan])->sum('jumlah_bayar')`
  (`DashboardController.php:47-50`) → kartu "Pendapatan Bulan Ini".
- `pendapatanChart()` mengelompokkan 6 bulan terakhir dan zero-fill
  (`DashboardController.php:115-135`) → grafik line `chartPendapatan`.
- Tampilan: `resources/views/pages/dashboard.blade.php` (kartu dan chart).

Rencana (M6): controller + FormRequest + view + route + sidebar
`@can('pembayaran.manage')` + sinkronisasi status tagihan + test. Belum ada.

## 7. Input & Output Data

Kolom tabel (`2026_11_11_144240_create_pembayaran_table.php:13-36`):

| Kolom | Tipe / aturan DB | Baris |
|---|---|---|
| `id` | bigint auto-increment | 13 |
| `tagihan_id` | FK → `tagihan.id`, `restrictOnDelete` | 15-17 |
| `user_id` | FK → `users.id`, nullable, `nullOnDelete` | 19-22 |
| `no_transaksi` | `string` **UNIQUE** | 24 |
| `jumlah_bayar` | `decimal(12,2)` NOT NULL | 25 |
| `metode_pembayaran` | enum `tunai,transfer,debit,qris` | 26-31 |
| `tanggal_pembayaran` | `dateTime` NOT NULL | 33 |
| `catatan` | `text` nullable | 34 |
| `created_at`, `updated_at` | timestamps | 36 |

FormRequest dan view: **tidak ada di kode**.

## 8. Validasi & Aturan Bisnis

Yang sudah ada: `no_transaksi` unik di DB, FK `restrict` ke tagihan, kasir
opsional (`nullOnDelete`), enum metode, cast `jumlah_bayar => decimal:2` dan
`tanggal_pembayaran => datetime` (`Pembayaran.php:22-28`).

Yang belum ada: validasi `jumlah_bayar > 0`, batas maksimal angsuran sesuai
sisa tagihan, generator nomor transaksi, pencatatan `user_id` dari kasir
yang login, dan `DB::transaction` saat pembayaran + update status tagihan.

## 9. Relasi Database (ER Diagram)

**RENCANA — bukan alur aktif**

```mermaid
%% RENCANA — bukan alur aktif
erDiagram
    TAGIHAN ||--o{ PEMBAYARAN : "tagihan_id (restrict)"
    USERS ||--o{ PEMBAYARAN : "user_id (nullable, nullOnDelete)"
```

Model `Pembayaran.php:10-38`: `$table = 'pembayaran'`, `$fillable` 7 kolom, cast,
relasi `tagihan()` dan `user()`. Relasi balikan: `Tagihan.php:41-44`
(`pembayaran(): HasMany`), `User.php:64-67` (`pembayaran(): HasMany`).

## 10. Model / Controller / Route / View / FormRequest

| Artefak | Kondisi aktual |
|---|---|
| Model | `app/Models/Pembayaran.php` — ADA |
| Migration | `database/migrations/2026_11_11_144240_create_pembayaran_table.php` — ADA |
| Controller / Route / View / FormRequest / Test | TIDAK ADA |
| Permission | `pembayaran.manage` — ADA, belum dipakai |
| Pemakaian tidak langsung | Dashboard `:47-50` dan `:115-135` |

## 11. Panduan Penggunaan Langkah demi Langkah

**Tidak tersedia.** Belum ada halaman pembayaran. Yang bisa dilihat pengguna
adalah kartu pendapatan dan grafik pendapatan di dashboard.

Prasyarat M6 (RENCANA): tagihan (M6) tersedia → controller dengan
`permission:pembayaran.manage` → FormRequest → view → route → sidebar →
sinkronisasi status tagihan → test. Belum ada di kode.

## 12. Status Implementasi & Catatan Pengembangan

- **BELUM TERSEDIA** sebagai fitur CRUD; hanya skema, model, permission, relasi,
  dan pembacaan dashboard.
- Dashboard menjumlahkan pembayaran lintas status tagihan; belum ada konsep
  pembayaran dibatalkan/dikembalikan.
- `laporan.export` tidak diberikan Kasir (`RolePermissionSeeder.php:77-79`),
  meskipun Kasir memiliki `laporan.view`.
- Target **M6** (blueprint Bab 19), bergantung pada M2 dan tagihan.

## 13. Referensi Sumber

- `database/migrations/2026_11_11_144240_create_pembayaran_table.php:12-37`
- `app/Models/Pembayaran.php:8-38`
- `app/Http/Controllers/DashboardController.php:47-50,115-135`
- `app/Models/Tagihan.php:41-44`; `app/Models/User.php:64-67`
- `database/seeders/RolePermissionSeeder.php:36,47-51,59,77-79`
