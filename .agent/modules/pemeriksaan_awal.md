# Modul Pemeriksaan Awal

> Status: **BELUM TERSEDIA**
> Sumber kebenaran: source code aktual `C:\xampp\htdocs\management-rumah_sakit`.
> Yang ada: migration, model, permission `pemeriksaan.create`, dan relasi yang
> dipakai guard hapus perawat.
> Yang tidak ada: controller, route, view, FormRequest, dan test.
> **Semua diagram di bawah adalah RENCANA — bukan alur aktif.**

## 1. Deskripsi & Tujuan

Rencana pencatatan tanda vital awal oleh perawat: tekanan darah, suhu, berat
badan, tinggi badan, keluhan, dan catatan. Satu kunjungan hanya memiliki satu
pemeriksaan awal. Saat ini hanya skema/model yang ada.
Bukti: `database/migrations/2026_11_11_142128_create_pemeriksaan_awal_table.php:12-39`,
`app/Models/PemeriksaanAwal.php:8-31`.

## 2. Aktor & Hak Akses

| Permission | Pemegang (seeder) | Dipakai? |
|---|---|---|
| `pemeriksaan.create` | Super Admin, **Perawat** (Admin tidak mendapat) | Tidak |

Bukti: `RolePermissionSeeder.php:32,59,65-68`. Tidak ada middleware aktif dan
tidak ada menu sidebar untuk modul ini.

## 3. Bisnis Proses (Activity Diagram) — RENCANA — bukan alur aktif

```mermaid
%% RENCANA — bukan alur aktif
flowchart TD
    A[Perawat melihat antrean]:::plan --> B[Pilih kunjungan status menunggu]:::plan
    B --> C[Isi tanda vital & keluhan]:::plan
    C --> D{Validasi rentang nilai}:::plan
    D -- Gagal --> E[Error validasi]:::plan
    D -- Lolos --> F[Simpan pemeriksaan awal]:::plan
    F --> G[Kunjungan siap untuk rekam medis dokter]:::plan
    classDef plan stroke-dasharray: 5 5;
```

Kondisi aktual: tidak ada controller dan tidak ada form.

## 4. Use Case Diagram — RENCANA — bukan alur aktif

```mermaid
%% RENCANA — bukan alur aktif
flowchart LR
    P[Perawat]:::plan --> UC1[Isi pemeriksaan awal]:::plan
    D[Dokter]:::plan --> UC2[Lihat hasil pemeriksaan awal]:::plan
    A[Admin]:::plan --> UC3[Lihat catalog kunjungan]:::plan
    UC1 --> K[Satu pemeriksaan per kunjungan]:::plan
    classDef plan stroke-dasharray: 5 5;
```

## 5. Sequence Diagram — RENCANA — bukan alur aktif

```mermaid
%% RENCANA — bukan alur aktif
sequenceDiagram
    note over Perawat,DB: RENCANA — bukan alur aktif
    participant Perawat
    participant Controller as PemeriksaanAwalController (belum ada)
    participant DB as tabel pemeriksaan_awal
    Perawat->>Controller: POST /pemeriksaan_awal
    Controller->>DB: cek unique kunjungan_id
    Controller->>DB: create()
    DB-->>Controller: tersimpan
    Controller-->>Perawat: redirect + flash
```

## 6. Workflow Penggunaan

Kondisi aktual: satu-satunya pemakaian data adalah guard hapus perawat:
`PerawatController.php:69-74` mengecek `$perawat->pemeriksaanAwal()->exists()`
dan menolak penghapusan dengan pesan "Perawat tidak dapat dihapus karena sudah
memiliki riwayat pemeriksaan." Relasi balikan ada di `Kunjungan.php:45-48`.

Rencana (M3): controller + FormRequest + view + route + sidebar + test — belum ada.

## 7. Input & Output Data

Kolom tabel (`create_pemeriksaan_awal_table.php:13-32`):

| Kolom | Tipe / aturan DB | Baris |
|---|---|---|
| `kunjungan_id` | FK → `kunjungan.id`, **UNIQUE**, `restrictOnDelete` | 15-18 |
| `perawat_id` | FK → `perawat.id`, nullable, `nullOnDelete` | 20-23 |
| `tekanan_darah` | `string(20)` nullable | 25 |
| `suhu` | `decimal(4,1)` nullable | 26 |
| `berat_badan` | `decimal(5,2)` nullable | 27 |
| `tinggi_badan` | `decimal(5,2)` nullable | 28 |
| `keluhan` | `text` nullable | 29 |
| `catatan` | `text` nullable | 30 |

FormRequest dan view: **tidak ada di kode**.

## 8. Validasi & Aturan Bisnis

Yang sudah ada: satu pemeriksaan per kunjungan (`unique` di `:16`); perawat
opsional dan tetap bisa dihapus (`nullOnDelete`).
Yang belum ada: batas rentang suhu/berat/tinggi, format tekanan darah,
kewajiban pengisian sebelum rekam medis, sinkronisasi `kunjungan.status`, dan
`$casts` untuk nilai desimal pada model (`PemeriksaanAwal.php` tanpa casts).

## 9. Relasi Database (ER Diagram)

**RENCANA — bukan alur aktif**

```mermaid
%% RENCANA — bukan alur aktif
erDiagram
    KUNJUNGAN ||--o| PEMERIKSAAN_AWAL : "kunjungan_id (unique, restrict)"
    PERAWAT ||--o{ PEMERIKSAAN_AWAL : "perawat_id (nullable, nullOnDelete)"
```

Model: `app/Models/PemeriksaanAwal.php:8-31` — `$fillable` 9 kolom, relasi
`kunjungan(): BelongsTo` (`:23-26`) dan `perawat(): BelongsTo` (`:28-31`).
Relasi balikan: `Perawat::pemeriksaanAwal()` (`Perawat.php:33-36`).

## 10. Model / Controller / Route / View / FormRequest

| Artefak | Kondisi aktual |
|---|---|
| Model | `app/Models/PemeriksaanAwal.php` — ADA |
| Migration | `database/migrations/2026_11_11_142128_create_pemeriksaan_awal_table.php` — ADA |
| Controller / Route / View / FormRequest / Test | TIDAK ADA |
| Pemakaian tidak langsung | Guard hapus perawat `PerawatController.php:69-74` |

## 11. Panduan Penggunaan Langkah demi Langkah

**Tidak tersedia.** Belum ada halaman untuk mengisi pemeriksaan awal.

Prasyarat M3 (RENCANA): modul kunjungan (M2) tersedia → controller dengan
`permission:pemeriksaan.create` → FormRequest rentang vital sign → view → route
→ sidebar → test. Belum ada di kode.

## 12. Status Implementasi & Catatan Pengembangan

- **BELUM TERSEDIA** sebagai fitur; data hanya dipakai sebagai guard hapus perawat.
- Permission hanya dimiliki Super Admin dan Perawat; perlu keputusan bila Admin
  juga harus mengakses (saat ini tidak).
- Target **M3** (blueprint Bab 19), bergantung pada M2.

## 13. Referensi Sumber

- `database/migrations/2026_11_11_142128_create_pemeriksaan_awal_table.php:12-39`
- `app/Models/PemeriksaanAwal.php:8-31`
- `app/Http/Controllers/PerawatController.php:69-74`
- `app/Models/Kunjungan.php:45-48`; `app/Models/Perawat.php:33-36`
- `database/seeders/RolePermissionSeeder.php:32,59,65-68`
