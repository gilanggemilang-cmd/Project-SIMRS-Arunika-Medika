# Modul Rekam Medis

> Status: **BELUM TERSEDIA**
> Sumber kebenaran: source code aktual `C:\xampp\htdocs\management-rumah_sakit`.
> Yang ada: migration, model, permission, dan relasi Eloquent.
> Yang tidak ada: controller, route, view, FormRequest, seeder data, dan test.
> **Semua diagram di bawah adalah RENCANA — bukan alur aktif.**

## 1. Deskripsi & Tujuan

Rencana pencatatan hasil pemeriksaan dokter: diagnosis, tindakan, catatan
dokter, rencana pengobatan, dan tanggal pemeriksaan. Satu kunjungan memiliki
satu rekam medis; resep terhubung ke rekam medis.
Bukti: `database/migrations/2026_11_11_143504_create_rekam_medis_table.php:12-37`,
`app/Models/RekamMedis.php:9-43`.

## 2. Aktor & Hak Akses

| Permission | Pemegang (seeder) | Dipakai? |
|---|---|---|
| `rekam_medis.view` | Super Admin, Dokter | Tidak |
| `rekam_medis.create` | Super Admin, Dokter | Tidak |

Bukti: `RolePermissionSeeder.php:33,59,61-64`. Tidak ada middleware aktif dan
tidak ada menu sidebar.

## 3. Bisnis Proses (Activity Diagram) — RENCANA — bukan alur aktif

```mermaid
%% RENCANA — bukan alur aktif
flowchart TD
    A[Dokter melihat antrean]:::plan --> B[Pilih kunjungan]:::plan
    B --> C[Lihat pemeriksaan awal perawat]:::plan
    C --> D[Isi diagnosis, tindakan, catatan, rencana]:::plan
    D --> E[Simpan rekam medis + tanggal pemeriksaan]:::plan
    E --> F[Buat resep bila diperlukan]:::plan
    E --> G[Kunjungan status selesai]:::plan
    classDef plan stroke-dasharray: 5 5;
```

Kondisi aktual: tidak ada controller yang membaca atau menulis tabel ini.

## 4. Use Case Diagram — RENCANA — bukan alur aktif

```mermaid
%% RENCANA — bukan alur aktif
flowchart LR
    D[Dokter]:::plan --> UC1[Buat rekam medis]:::plan
    D --> UC2[Lihat riwayat pasien]:::plan
    A[Admin]:::plan --> UC3[Lihat rekam medis]:::plan
    UC1 --> R[Buat resep]:::plan
    classDef plan stroke-dasharray: 5 5;
```

## 5. Sequence Diagram — RENCANA — bukan alur aktif

```mermaid
%% RENCANA — bukan alur aktif
sequenceDiagram
    note over Dokter,DB: RENCANA — bukan alur aktif
    participant Dokter
    participant Controller as RekamMedisController (belum ada)
    participant DB as tabel rekam_medis
    Dokter->>Controller: POST /rekam_medis
    Controller->>DB: cek kunjungan & dokter
    Controller->>DB: create()
    DB-->>Controller: tersimpan
    Controller-->>Dokter: redirect + flash
```

## 6. Workflow Penggunaan

Kondisi aktual: hanya relasi Eloquent yang tersedia — `Kunjungan::rekamMedis()`
(`Kunjungan.php:50-53`) dan `RekamMedis::resep()` (`RekamMedis.php:40-43`).
Tidak ada halaman yang menampilkan rekam medis.

Rencana (M3): controller + FormRequest + view + route + sidebar + test — belum ada.

## 7. Input & Output Data

Kolom tabel (`create_rekam_medis_table.php:13-30`):

| Kolom | Tipe / aturan DB | Baris |
|---|---|---|
| `kunjungan_id` | FK → `kunjungan.id`, **UNIQUE**, `restrictOnDelete` | 15-18 |
| `dokter_id` | FK → `dokter.id`, `restrictOnDelete` | 20-22 |
| `diagnosis` | `text` NOT NULL | 24 |
| `tindakan` | `text` nullable | 25 |
| `catatan_dokter` | `text` nullable | 26 |
| `rencana_pengobatan` | `text` nullable | 27 |
| `tanggal_pemeriksaan` | `dateTime` NOT NULL | 28 |

FormRequest dan view: **tidak ada di kode**.

## 8. Validasi & Aturan Bisnis

Yang sudah ada: satu rekam medis per kunjungan; FK `restrict` ke kunjungan dan
dokter; cast `tanggal_pemeriksaan => datetime` (`RekamMedis.php:23-28`).
Yang belum ada: constraint `rekam_medis.dokter_id = kunjungan.dokter_id`,
`tanggal_pemeriksaan >= tanggal_kunjungan`, urutan pemeriksaan awal → rekam
medis, pencarian riwayat per pasien, dan transisi status kunjungan.

## 9. Relasi Database (ER Diagram)

**RENCANA — bukan alur aktif**

```mermaid
%% RENCANA — bukan alur aktif
erDiagram
    KUNJUNGAN ||--o| REKAM_MEDIS : "kunjungan_id (unique, restrict)"
    DOKTER ||--o{ REKAM_MEDIS : "dokter_id (restrict)"
    REKAM_MEDIS ||--o{ RESEP : "rekam_medis_id (restrict)"
```

Model: `app/Models/RekamMedis.php:9-43` — `$fillable` 9 kolom, relasi
`kunjungan()`, `dokter()`, `resep(): HasMany`. Relasi balikan:
`Kunjungan.php:50-53`, `Resep.php:28-31`.

## 10. Model / Controller / Route / View / FormRequest

| Artefak | Kondisi aktual |
|---|---|
| Model | `app/Models/RekamMedis.php` — ADA |
| Migration | `database/migrations/2026_11_11_143504_create_rekam_medis_table.php` — ADA |
| Controller / Route / View / FormRequest / Test | TIDAK ADA |
| Dashboard | Tidak membaca tabel ini |

## 11. Panduan Penggunaan Langkah demi Langkah

**Tidak tersedia.** Belum ada halaman untuk membuat atau melihat rekam medis.

Prasyarat M3 (RENCANA): kunjungan (M2) dan pemeriksaan awal tersedia → controller
dengan `permission:rekam_medis.view|create` → FormRequest → view → route →
sidebar → test. Belum ada di kode.

## 12. Status Implementasi & Catatan Pengembangan

- **BELUM TERSEDIA** sebagai fitur; hanya skema, model, permission, dan relasi.
- Permission tidak mencakup `rekam_medis.edit/delete` (tidak di-seed).
- Target **M3** (blueprint Bab 19), bergantung pada M2.

## 13. Referensi Sumber

- `database/migrations/2026_11_11_143504_create_rekam_medis_table.php:12-37`
- `app/Models/RekamMedis.php:9-43`
- `app/Models/Kunjungan.php:50-53`; `app/Models/Resep.php:28-31`
- `database/seeders/RolePermissionSeeder.php:33,59,61-64`
