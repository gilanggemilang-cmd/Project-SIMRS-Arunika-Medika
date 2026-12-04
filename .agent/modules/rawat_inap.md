# Modul Rawat Inap

> Status: **BELUM TERSEDIA**
> Sumber kebenaran: source code aktual `C:\xampp\htdocs\management-rumah_sakit`.
> Yang ada: migration, model, permission `rawat_inap.manage`, relasi, dan
> pembacaan status `dirawat` oleh dashboard.
> Yang tidak ada: controller, route, view, FormRequest, seeder data, dan test.
> **Semua diagram di bawah adalah RENCANA — bukan alur aktif.**

## 1. Deskripsi & Tujuan

Rencana modul rawat inap: pendaftaran pasien ke tempat tidur, tanggal masuk dan
keluar, diagnosis masuk, catatan, serta status `dirawat`, `pulang`, atau
`dirujuk`. Satu kunjungan hanya memiliki satu rawat inap. Saat ini widget
dashboard membaca jumlah pasien `dirawat`, dan modul tempat tidur memakai
`rawatInap()->exists()` sebagai guard hapus.
Bukti: `database/migrations/2026_11_11_210003_create_rawat_inap_table.php.php:12-37`,
`app/Models/RawatInap.php:8-38`.

## 2. Aktor & Hak Akses

| Permission | Pemegang (seeder) | Dipakai? |
|---|---|---|
| `rawat_inap.manage` | Super Admin saja | Tidak |

Bukti: `RolePermissionSeeder.php:34,59` — permission di-seed hanya untuk
Super Admin; tidak masuk daftar Admin (`:47-51`) maupun role lain (`:61-79`).
Tidak ada middleware aktif dan tidak ada menu rawat inap di sidebar.

## 3. Bisnis Proses (Activity Diagram) — RENCANA — bukan alur aktif

```mermaid
%% RENCANA — bukan alur aktif
flowchart TD
    A[Pilih kunjungan]:::plan --> B[Pilih tempat tidur tersedia]:::plan
    B --> C{Status tempat tidur = tersedia?}:::plan
    C -- Tidak --> D[Tolak / pilih tempat tidur lain]:::plan
    C -- Ya --> E[Simpan rawat inap status dirawat]:::plan
    E --> F[Tempat tidur → terisi · belum ada di kode]:::plan
    E --> G[Isi tanggal keluar & status pulang/dirujuk]:::plan
    G --> H[Tempat tidur → tersedia · belum ada di kode]:::plan
    classDef plan stroke-dasharray: 5 5;
```

Kondisi aktual: tidak ada kode yang mengubah `tempat_tidur.status`.

## 4. Use Case Diagram — RENCANA — bukan alur aktif

```mermaid
%% RENCANA — bukan alur aktif
flowchart LR
    A[Super Admin]:::plan --> UC1[Kelola rawat inap]:::plan
    UC1 --> UC2[Masukkan pasien ke tempat tidur]:::plan
    UC1 --> UC3[Catat kepulangan / rujukan]:::plan
    D[Dashboard] --> UC4[Hitung pasien dirawat]:::plan
    T[Tempat Tidur] --> UC5[Guard hapus riwayat rawat inap]:::plan
    classDef plan stroke-dasharray: 5 5;
```

## 5. Sequence Diagram — RENCANA — bukan alur aktif

```mermaid
%% RENCANA — bukan alur aktif
sequenceDiagram
    note over Petugas,DB: RENCANA — bukan alur aktif
    participant Petugas
    participant Controller as RawatInapController (belum ada)
    participant DB as tabel rawat_inap + tempat_tidur
    Petugas->>Controller: POST /rawat_inap
    Controller->>DB: cek kunjungan & tempat tidur
    Controller->>DB: create rawat_inap()
    Controller->>DB: update tempat_tidur.status (rencana)
    DB-->>Controller: tersimpan
    Controller-->>Petugas: redirect + flash
```

## 6. Workflow Penggunaan

Kondisi aktual:

- Dashboard menghitung `$rawatInapAktif = RawatInap::where('status', 'dirawat')->count()`
  (`DashboardController.php:31`) dan mengirimkannya melalui `compact()` (`:72`).
- `TempatTidurController.php:80-85` menolak hapus tempat tidur bila
  `rawatInap()->exists()`, pesan: "Tempat tidur tidak dapat dihapus karena
  memiliki riwayat rawat inap."
- Relasi tersedia di `TempatTidur.php:24-27` (`rawatInap(): HasMany`) dan
  `Kunjungan.php:60-63` (`rawatInap(): HasOne`).

Rencana (M5): controller + FormRequest + view + route + sidebar
`@can('rawat_inap.manage')` + sinkronisasi status tempat tidur + test. Belum ada.

## 7. Input & Output Data

Kolom tabel (`2026_11_11_210003_create_rawat_inap_table.php.php:13-36`):

| Kolom | Tipe / aturan DB | Baris |
|---|---|---|
| `id` | bigint auto-increment | 13 |
| `kunjungan_id` | FK → `kunjungan.id`, **UNIQUE**, `restrictOnDelete` | 15-18 |
| `tempat_tidur_id` | FK → `tempat_tidur.id`, `restrictOnDelete` | 20-22 |
| `tanggal_masuk` | `dateTime` NOT NULL | 24 |
| `tanggal_keluar` | `dateTime` nullable | 25 |
| `diagnosis_masuk` | `text` NOT NULL | 27 |
| `catatan` | `text` nullable | 28 |
| `status` | enum `dirawat,pulang,dirujuk`, default `dirawat` | 30-34 |
| `created_at`, `updated_at` | timestamps | 36 |

FormRequest dan view: **tidak ada di kode**.

## 8. Validasi & Aturan Bisnis

Yang sudah ada: satu rawat inap per kunjungan; FK `restrict`; enum status;
cast `tanggal_masuk` dan `tanggal_keluar => datetime` (`RawatInap.php:22-28`).

Yang belum ada: validasi `tanggal_keluar >= tanggal_masuk`, status `pulang`
atau `dirujuk` mewajibkan tanggal keluar, pencegahan dua pasien `dirawat` pada
satu tempat tidur, sinkronisasi `tempat_tidur.status`, dan pembentukan
`tagihan.biaya_tindakan`/tarif kamar. Migration memakai ekstensi ganda `.php.php`.

## 9. Relasi Database (ER Diagram)

**RENCANA — bukan alur aktif**

```mermaid
%% RENCANA — bukan alur aktif
erDiagram
    KUNJUNGAN ||--o| RAWAT_INAP : "kunjungan_id (unique, restrict)"
    TEMPAT_TIDUR ||--o{ RAWAT_INAP : "tempat_tidur_id (restrict)"
```

Model `RawatInap.php:10-38`: `$table = 'rawat_inap'`, `$fillable` 7 kolom, cast
tanggal, relasi `kunjungan()` dan `tempatTidur()`.

## 10. Model / Controller / Route / View / FormRequest

| Artefak | Kondisi aktual |
|---|---|
| Model | `app/Models/RawatInap.php` — ADA |
| Migration | `database/migrations/2026_11_11_210003_create_rawat_inap_table.php.php` — ADA |
| Controller / Route / View / FormRequest / Test | TIDAK ADA |
| Permission | `rawat_inap.manage` — ADA, hanya Super Admin, belum dipakai |
| Pemakaian tidak langsung | Dashboard `:31,72`; guard hapus `TempatTidurController.php:80-85` |

## 11. Panduan Penggunaan Langkah demi Langkah

**Tidak tersedia.** Belum ada halaman rawat inap. Pengguna saat ini hanya
melihat angka pasien `dirawat` di dashboard (jika widget tersebut dirender).

Prasyarat M5 (RENCANA): kunjungan (M2) dan tempat tidur tersedia → controller
dengan `permission:rawat_inap.manage` → FormRequest → view → route → sidebar →
sinkronisasi status → test. Belum ada di kode.

## 12. Status Implementasi & Catatan Pengembangan

- **BELUM TERSEDIA** sebagai fitur CRUD; hanya skema, model, permission, relasi,
  dan pembacaan dashboard.
- Dashboard menghitung okupansi dari `tempat_tidur.status`, bukan dari
  `rawat_inap.status`, sehingga angka keduanya bisa tidak konsisten.
- Target **M5** (blueprint Bab 19), bergantung pada M2 dan master kamar/tempat tidur.

## 13. Referensi Sumber

- `database/migrations/2026_11_11_210003_create_rawat_inap_table.php.php:12-37`
- `app/Models/RawatInap.php:8-38`
- `app/Http/Controllers/DashboardController.php:31,72`
- `app/Http/Controllers/TempatTidurController.php:80-85`
- `app/Models/TempatTidur.php:24-27`; `app/Models/Kunjungan.php:55-58`
- `database/seeders/RolePermissionSeeder.php:34,47-51,59,61-79`
