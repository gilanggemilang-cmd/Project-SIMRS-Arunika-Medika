# Modul Resep & Detail Resep

> Status: **BELUM TERSEDIA**
> Sumber kebenaran: source code aktual `C:\xampp\htdocs\management-rumah_sakit`.
> Yang ada: 2 migration, 2 model, permission `resep.manage`, dan relasi yang
> dipakai guard hapus obat.
> Yang tidak ada: controller, route, view, FormRequest, seeder data, dan test.
> **Semua diagram di bawah adalah RENCANA — bukan alur aktif.**

## 1. Deskripsi & Tujuan

Rencana modul resep: dokter membuat resep dari rekam medis dengan status
`menunggu`, `diproses`, `selesai`, atau `dibatalkan`; farmasi memproses detail
resep berupa obat, jumlah, dosis, dan aturan pakai. Saat ini tabel hanya
dibaca untuk guard hapus obat (`resepDetail()->exists()`); belum ada alur
pembuatan maupun pelayanan resep.
Bukti: `database/migrations/2026_11_11_143753_create_resep_table.php:12-33`,
`database/migrations/2026_11_11_143908_create_resep_detail_table.php:12-29`,
`ObatController.php:64-69`.

## 2. Aktor & Hak Akses

| Permission | Pemegang (seeder) | Dipakai? |
|---|---|---|
| `resep.manage` | Super Admin, Farmasi | Tidak |
| `farmasi.manage` | Super Admin, Farmasi | Tidak |
| `obat.view/create/edit` | Super Admin, Admin, Farmasi | Dipakai modul Obat |
| `obat.delete` | Super Admin, Admin (Farmasi tidak) | Dipakai modul Obat |

Bukti: `RolePermissionSeeder.php:35,73-76`. Tidak ada middleware `permission:resep.*`
yang aktif dan tidak ada menu resep di sidebar.

## 3. Bisnis Proses (Activity Diagram) — RENCANA — bukan alur aktif

```mermaid
%% RENCANA — bukan alur aktif
flowchart TD
    A[Dokter membuat resep dari rekam medis]:::plan --> B[Simpan resep status menunggu]:::plan
    B --> C[Tambah detail: obat, jumlah, dosis, aturan pakai]:::plan
    C --> D{Farmasi: stok obat cukup?}:::plan
    D -- Tidak --> E[Tolak / minta stok ditambah]:::plan
    D -- Ya --> F[Proses → status diproses]:::plan
    F --> G[Selesai → status selesai]:::plan
    G --> H[Potong stok obat · belum ada di kode]:::plan
    B --> I[Dibatalkan]:::plan
    classDef plan stroke-dasharray: 5 5;
```

Kondisi aktual: tidak ada controller resep dan tidak ada kode mutasi stok obat.

## 4. Use Case Diagram — RENCANA — bukan alur aktif

```mermaid
%% RENCANA — bukan alur aktif
flowchart LR
    D[Dokter]:::plan --> UC1[Buat resep]:::plan
    F[Farmasi]:::plan --> UC2[Lihat antrean resep]:::plan
    F --> UC3[Proses detail resep]:::plan
    A[Admin]:::plan --> UC4[Lihat resep]:::plan
    UC1 --> RM[Rekam medis · BELUM TERSEDIA]:::plan
    UC3 --> O[Obat · master tersedia]:::plan
    classDef plan stroke-dasharray: 5 5;
```

## 5. Sequence Diagram — RENCANA — bukan alur aktif

```mermaid
%% RENCANA — bukan alur aktif
sequenceDiagram
    note over Dokter,DB: RENCANA — bukan alur aktif
    participant Dokter
    participant Controller as ResepController (belum ada)
    participant DB as tabel resep + resep_detail
    Dokter->>Controller: POST /resep
    Controller->>DB: cek rekam_medis_id & dokter_id
    Controller->>DB: create resep + resep_detail
    DB-->>Controller: tersimpan
    Controller-->>Dokter: redirect + flash
```

## 6. Workflow Penggunaan

Kondisi aktual: satu-satunya pemakaian data resep adalah guard hapus obat di
`ObatController.php:64-69`: obat ditolak dihapus bila `resepDetail()->exists()`
dengan pesan "Obat tidak dapat dihapus karena sudah digunakan dalam resep."
Halaman detail obat juga menampilkan `$obat->resepDetail->count()` sebagai
"Jumlah Pemakaian Resep" (`resources/views/pages/obat/show.blade.php:16`).

Rencana (M4): controller resep + detail, FormRequest, view antrean farmasi,
route, sidebar, dan test. Belum ada di kode.

## 7. Input & Output Data

Kolom `resep` (`2026_11_11_143753_create_resep_table.php:13-32`):

| Kolom | Tipe / aturan DB | Baris |
|---|---|---|
| `id` | bigint auto-increment | 13 |
| `rekam_medis_id` | FK → `rekam_medis.id`, `restrictOnDelete` | 15-17 |
| `dokter_id` | FK → `dokter.id`, `restrictOnDelete` | 19-21 |
| `tanggal_resep` | `date` NOT NULL | 23 |
| `catatan` | `text` nullable | 24 |
| `status` | enum `menunggu,diproses,selesai,dibatalkan`, default `menunggu` | 25-30 |
| `created_at`, `updated_at` | timestamps | 32 |

Kolom `resep_detail` (`2026_11_11_143908_create_resep_detail_table.php:13-28`):

| Kolom | Tipe / aturan DB | Baris |
|---|---|---|
| `id` | bigint auto-increment | 13 |
| `resep_id` | FK → `resep.id`, `cascadeOnDelete` | 15-17 |
| `obat_id` | FK → `obat.id`, `restrictOnDelete` | 19-21 |
| `jumlah` | `integer` NOT NULL | 23 |
| `dosis` | `string` NOT NULL | 24 |
| `aturan_pakai` | `string` NOT NULL | 25 |
| `catatan` | `text` nullable | 26 |
| `created_at`, `updated_at` | timestamps | 28 |

FormRequest dan field input: **tidak ada di kode**.

## 8. Validasi & Aturan Bisnis

Yang sudah ada: FK `restrict` ke rekam medis dan dokter, FK `cascade` dari resep
ke detail, FK `restrict` ke obat, enum status, cast `tanggal_resep => date`
(`Resep.php:21-26`).

Yang belum ada: validasi `jumlah > 0`, pencocokan
`resep.dokter_id = rekam_medis.dokter_id`, transisi status, deduplikasi obat
dalam satu resep, pengurangan `obat.stok` saat resep selesai, dan pembentukan
`tagihan.biaya_obat` dari resep. Tidak ada `DB::transaction` di seluruh `app/`.

## 9. Relasi Database (ER Diagram)

**RENCANA — bukan alur aktif**

```mermaid
%% RENCANA — bukan alur aktif
erDiagram
    REKAM_MEDIS ||--o{ RESEP : "rekam_medis_id (restrict)"
    DOKTER ||--o{ RESEP : "dokter_id (restrict)"
    RESEP ||--o{ RESEP_DETAIL : "resep_id (cascade)"
    OBAT ||--o{ RESEP_DETAIL : "obat_id (restrict)"
```

Model `Resep.php:11-41`: `$table = 'resep'`, `$fillable` 5 kolom, cast tanggal,
relasi `rekamMedis()`, `dokter()`, `resepDetail()`. Model
`ResepDetail.php:10-29`: `$table = 'resep_detail'`, `$fillable` 6 kolom, relasi
`resep()` dan `obat()`. Relasi balikan: `RekamMedis::resep()` (`RekamMedis.php:40-43`),
`Obat::resepDetail()` (`Obat.php:32-35`).

## 10. Model / Controller / Route / View / FormRequest

| Artefak | Kondisi aktual |
|---|---|
| Model | `app/Models/Resep.php`, `app/Models/ResepDetail.php` — ADA |
| Migration | `2026_11_11_143753_create_resep_table.php`, `2026_11_11_143908_create_resep_detail_table.php` — ADA |
| Controller / Route / View / FormRequest / Test | TIDAK ADA |
| Permission | `resep.manage`, `farmasi.manage` di-seed tetapi tidak dipakai controller/view |
| Pemakaian tidak langsung | Guard hapus obat; hitungan detail di halaman show obat |

## 11. Panduan Penggunaan Langkah demi Langkah

**Tidak tersedia.** Belum ada halaman untuk membuat, melihat, atau memproses resep.

Prasyarat M4 (RENCANA): rekam medis (M3) tersedia → controller + FormRequest →
`Route::resource('resep', ...)` dalam grup `auth` → view resep dan antrean
farmasi → sidebar `@can('resep.manage')` → test. Belum ada di kode.

## 12. Status Implementasi & Catatan Pengembangan

- **BELUM TERSEDIA** sebagai fitur; hanya skema, model, permission, dan relasi.
- `resep_detail` akan ikut terhapus bila resep dihapus (`cascadeOnDelete`),
  sedangkan obat yang dipakai tidak bisa dihapus (`restrictOnDelete`).
- Belum ada hubungan ke `tagihan.biaya_obat`, sehingga biaya obat belum otomatis.
- Target **M4** (blueprint Bab 19), bergantung pada M3.

## 13. Referensi Sumber

- `database/migrations/2026_11_11_143753_create_resep_table.php:12-33`
- `database/migrations/2026_11_11_143908_create_resep_detail_table.php:12-29`
- `app/Models/Resep.php:11-41`; `app/Models/ResepDetail.php:10-29`
- `app/Http/Controllers/ObatController.php:64-69`
- `resources/views/pages/obat/show.blade.php:16`
- `app/Models/RekamMedis.php:40-43`; `app/Models/Obat.php:31-34`
- `database/seeders/RolePermissionSeeder.php:35,73-76`
