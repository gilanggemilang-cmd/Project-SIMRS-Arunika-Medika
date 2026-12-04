# Modul Tagihan

> Status: **BELUM TERSEDIA**
> Sumber kebenaran: source code aktual `C:\xampp\htdocs\management-rumah_sakit`.
> Yang ada: migration, model, permission `tagihan.view`, dan relasi ke pembayaran.
> Yang tidak ada: controller, route, view, FormRequest, seeder data, dan test.
> **Semua diagram di bawah adalah RENCANA — bukan alur aktif.**

## 1. Deskripsi & Tujuan

Rencana modul tagihan: merangkum biaya pendaftaran, pemeriksaan, obat, dan
tindakan untuk satu kunjungan, dengan status `belum_bayar`, `sebagian`, atau
`dibayar`. Saat ini belum ada kode yang membuat atau menghitung tagihan.
Bukti: `database/migrations/2026_11_11_144036_create_tagihan_table.php:12-35`,
`app/Models/Tagihan.php:9-44`.

## 2. Aktor & Hak Akses

| Permission | Pemegang (seeder) | Dipakai? |
|---|---|---|
| `tagihan.view` | Super Admin, Admin, Kasir | Tidak |

Bukti: `RolePermissionSeeder.php:36,47-51,59,77-79`. Tidak ada middleware
`permission:tagihan.view` aktif dan tidak ada menu tagihan di sidebar.

## 3. Bisnis Proses (Activity Diagram) — RENCANA — bukan alur aktif

```mermaid
%% RENCANA — bukan alur aktif
flowchart TD
    A[Kunjungan selesai]:::plan --> B[Hitung biaya pendaftaran, pemeriksaan, obat, tindakan]:::plan
    B --> C[Simpan tagihan status belum_bayar]:::plan
    C --> D[Kasir mencatat pembayaran]:::plan
    D --> E{total bayar >= total tagihan?}:::plan
    E -- Ya --> F[Status dibayar]:::plan
    E -- Tidak --> G[Status sebagian]:::plan
    classDef plan stroke-dasharray: 5 5;
```

Kondisi aktual: tidak ada kode perhitungan maupun pembaruan status tagihan.

## 4. Use Case Diagram — RENCANA — bukan alur aktif

```mermaid
%% RENCANA — bukan alur aktif
flowchart LR
    A[Admin]:::plan --> UC1[Lihat tagihan]:::plan
    B[Kasir]:::plan --> UC2[Lihat tagihan menunggu bayar]:::plan
    B --> UC3[Catat pembayaran · modul Pembayaran]:::plan
    C[Super Admin]:::plan --> UC1
    UC1 --> D[Detail kunjungan pasien]:::plan
    classDef plan stroke-dasharray: 5 5;
```

## 5. Sequence Diagram — RENCANA — bukan alur aktif

```mermaid
%% RENCANA — bukan alur aktif
sequenceDiagram
    note over Kasir,DB: RENCANA — bukan alur aktif
    participant Kasir
    participant Controller as TagihanController (belum ada)
    participant DB as tabel tagihan
    Kasir->>Controller: GET /tagihan
    Controller->>DB: where status + with kunjungan.pasien
    DB-->>Controller: daftar tagihan
    Controller-->>Kasir: view daftar + total
```

## 6. Workflow Penggunaan

Kondisi aktual: **tidak ada workflow**. Data tagihan belum dibaca controller
mana pun, termasuk dashboard (dashboard menjumlahkan langsung dari
`pembayaran.jumlah_bayar`, bukan dari `tagihan`).

Rencana (M6): controller + FormRequest + view + route `tagihan.index/show` +
sidebar `@can('tagihan.view')` + kalkulasi otomatis saat kunjungan selesai +
test. Belum ada di kode.

## 7. Input & Output Data

Kolom tabel (`2026_11_11_144036_create_tagihan_table.php:13-34`):

| Kolom | Tipe / aturan DB | Baris |
|---|---|---|
| `id` | bigint auto-increment | 13 |
| `kunjungan_id` | FK → `kunjungan.id`, **UNIQUE**, `restrictOnDelete` | 15-18 |
| `biaya_pendaftaran` | `decimal(12,2)` default `0` | 20 |
| `biaya_pemeriksaan` | `decimal(12,2)` default `0` | 21 |
| `biaya_obat` | `decimal(12,2)` default `0` | 22 |
| `biaya_tindakan` | `decimal(12,2)` default `0` | 23 |
| `total_tagihan` | `decimal(12,2)` default `0` | 24 |
| `status` | enum `belum_bayar,dibayar,sebagian`, default `belum_bayar` | 26-30 |
| `tanggal_tagihan` | `dateTime` NOT NULL | 32 |
| `created_at`, `updated_at` | timestamps | 34 |

FormRequest dan view: **tidak ada di kode**.

## 8. Validasi & Aturan Bisnis

Yang sudah ada: satu tagihan per kunjungan, FK `restrict`, enum status,
`$casts` desimal 2 dan `tanggal_tagihan => datetime` (`Tagihan.php:24-34`).

Yang belum ada: validasi `total_tagihan` = jumlah komponen biaya, kaitan
`biaya_obat` dengan resep, kaitan `biaya_tindakan` dengan tindakan/rekam medis,
pembaruan status saat pembayaran masuk, dan batas pembayaran tidak melebihi
tagihan. Tidak ada `DB::transaction` di seluruh `app/`.

## 9. Relasi Database (ER Diagram)

**RENCANA — bukan alur aktif**

```mermaid
%% RENCANA — bukan alur aktif
erDiagram
    KUNJUNGAN ||--o| TAGIHAN : "kunjungan_id (unique, restrict)"
    TAGIHAN ||--o{ PEMBAYARAN : "tagihan_id (restrict)"
```

Model `Tagihan.php:11-44`: `$table = 'tagihan'`, `$fillable` 8 kolom, cast,
relasi `kunjungan()` dan `pembayaran(): HasMany`. Relasi balikan:
`Kunjungan.php:55-58` (`tagihan(): HasOne`), `Pembayaran.php:30-33` (`tagihan()`).

## 10. Model / Controller / Route / View / FormRequest

| Artefak | Kondisi aktual |
|---|---|
| Model | `app/Models/Tagihan.php` — ADA |
| Migration | `database/migrations/2026_11_11_144036_create_tagihan_table.php` — ADA |
| Controller / Route / View / FormRequest / Test | TIDAK ADA |
| Permission | `tagihan.view` — ADA, belum dipakai |
| Dashboard | Tidak membaca tabel ini |

## 11. Panduan Penggunaan Langkah demi Langkah

**Tidak tersedia.** Belum ada halaman tagihan.

Prasyarat M6 (RENCANA): kunjungan (M2), resep (M4), dan rawat inap (M5)
tersedia → controller dengan `permission:tagihan.view` → FormRequest → view →
route → sidebar → test. Belum ada di kode.

## 12. Status Implementasi & Catatan Pengembangan

- **BELUM TERSEDIA** sebagai fitur; hanya skema, model, permission, dan relasi.
- Permission `tagihan.view` bersifat read-only (tidak ada `tagihan.create/edit`).
- Total pendapatan dashboard berasal dari `pembayaran`, bukan `tagihan`.
- Target **M6** (blueprint Bab 19), bergantung pada M2/M4/M5.

## 13. Referensi Sumber

- `database/migrations/2026_11_11_144036_create_tagihan_table.php:12-35`
- `app/Models/Tagihan.php:9-44`
- `app/Models/Kunjungan.php:60-63`; `app/Models/Pembayaran.php:30-33`
- `app/Http/Controllers/DashboardController.php:47-50`
- `database/seeders/RolePermissionSeeder.php:36,47-51,59,77-79`
