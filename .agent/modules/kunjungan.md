# Modul Kunjungan

> Status: **BELUM TERSEDIA**
> Sumber kebenaran: source code aktual `C:\xampp\htdocs\management-rumah_sakit`.
> Yang ada: migration, model, permission, relasi, dan pembacaan oleh dashboard.
> Yang tidak ada: controller, route, view, FormRequest, seeder data, test, dan
> middleware permission aktif.
> **Semua diagram di bawah adalah RENCANA — bukan alur aktif.**

## 1. Deskripsi & Tujuan

Rencana modul pendaftaran/kunjungan pasien: nomor antrean, tanggal kunjungan,
keluhan awal, dan status (`menunggu`, `diperiksa`, `selesai`, `batal`).
Kunjungan adalah simpul yang menghubungkan pasien, dokter, jadwal, pemeriksaan
awal, rekam medis, rawat inap, dan tagihan. Saat ini tabel hanya dibaca oleh
dashboard dan dipakai guard hapus master.
Bukti: `database/migrations/2026_11_11_142025_create_kunjungan_table.php:12-51`,
`app/Models/Kunjungan.php:9-63`.

## 2. Aktor & Hak Akses

| Permission | Pemegang (seeder) | Dipakai? |
|---|---|---|
| `kunjungan.view` | Super Admin, Admin, Dokter, Perawat, Petugas Pendaftaran | Tidak |
| `kunjungan.create` | Super Admin, Admin, Petugas Pendaftaran | Tidak |
| `kunjungan.edit` | Super Admin, Admin, Dokter, Perawat, Petugas Pendaftaran | Tidak |
| `kunjungan.delete` | **Tidak di-seed** | Tidak |

Bukti: `RolePermissionSeeder.php:30,59-72`. Tidak ada controller/route/view yang
memakai permission tersebut. Dashboard hanya memakai `dashboard.view`
(`DashboardController.php:20`).

## 3. Bisnis Proses (Activity Diagram) — RENCANA — bukan alur aktif

```mermaid
%% RENCANA — bukan alur aktif
flowchart TD
    A[Petugas mendaftarkan pasien]:::plan --> B[Pilih pasien, dokter, jadwal, tanggal]:::plan
    B --> C[Generate no_antrian unik per dokter per tanggal]:::plan
    C --> D{kuota jadwal cukup?}:::plan
    D -- Tidak --> E[Tolak / pilih jadwal lain]:::plan
    D -- Ya --> F[Simpan kunjungan status menunggu]:::plan
    F --> G[Perawat: pemeriksaan awal]:::plan
    G --> H[Dokter: rekam medis → status selesai]:::plan
    H --> I[Tagihan]:::plan
    F --> J[Rawat inap bila diperlukan]:::plan
    classDef plan stroke-dasharray: 5 5;
```

Kondisi aktual: tidak ada kode pembuat kunjungan; tidak ada method generasi
`no_antrian` di seluruh `app/`.

## 4. Use Case Diagram — RENCANA — bukan alur aktif

```mermaid
%% RENCANA — bukan alur aktif
flowchart LR
    A[Petugas Pendaftaran]:::plan --> UC1[Daftarkan kunjungan]:::plan
    B[Dokter]:::plan --> UC2[Lihat antrean]:::plan
    C[Perawat]:::plan --> UC3[Lihat antrean]:::plan
    D[Admin]:::plan --> UC4[Lihat seluruh kunjungan]:::plan
    UC1 --> UC5[Lihat jadwal dokter]:::plan
    classDef plan stroke-dasharray: 5 5;
```

## 5. Sequence Diagram — RENCANA — bukan alur aktif

```mermaid
%% RENCANA — bukan alur aktif
sequenceDiagram
    note over Petugas,DB: RENCANA — bukan alur aktif
    participant Petugas
    participant Controller as KunjunganController (belum ada)
    participant DB as tabel kunjungan
    Petugas->>Controller: POST /kunjungan
    Controller->>DB: cek unique (tanggal, dokter, no_antrian)
    Controller->>DB: create()
    DB-->>Controller: tersimpan
    Controller-->>Petugas: redirect + nomor antrean
```

## 6. Workflow Penggunaan

Kondisi aktual: **tidak ada workflow pengguna**. Data kunjungan hanya muncul
sebagai angka dan daftar di dashboard:

- `Kunjungan::whereDate('tanggal_kunjungan', today)->count()` — `DashboardController.php:30`
- `Kunjungan::with(['pasien','dokter'])->latest()->take(5)->get()` — `:55-58`
- Antrean hari ini status `menunggu`/`diperiksa`, `orderBy('no_antrian')->take(5)` — `:60-65`
- Grafik 7 hari `groupBy(tanggal)` + zero-fill — `:91-113`
- Tampilan: `pages/dashboard.blade.php:34,186-203,223-269,271-311`

Rencana (M2): route, controller, FormRequest, view antrean, generator antrean,
sidebar `@can('kunjungan.view')`, dan test — **belum ada di kode**.

## 7. Input & Output Data

Kolom tabel (`create_kunjungan_table.php:13-44`):

| Kolom | Tipe / aturan DB | Baris |
|---|---|---|
| `pasien_id` | FK → `pasien.id`, `restrictOnDelete` | 15-17 |
| `dokter_id` | FK → `dokter.id`, `restrictOnDelete` | 19-21 |
| `jadwal_dokter_id` | FK → `jadwal_dokter.id`, `restrictOnDelete` | 23-25 |
| `tanggal_kunjungan` | `date` NOT NULL | 27 |
| `no_antrian` | `unsignedInteger` NOT NULL | 28 |
| `keluhan_awal` | `text` nullable | 29 |
| `status` | enum `menunggu,diperiksa,selesai,batal`, default `menunggu` | 31-36 |
| UNIQUE | `(tanggal_kunjungan, dokter_id, no_antrian)` | 40-44 |

FormRequest dan view input: **tidak ada di kode**.

## 8. Validasi & Aturan Bisnis

Yang sudah ada di DB: 3 FK `restrict` dan unique nomor antrean per dokter per
tanggal. Yang **belum ada**: `no_antrian <= jadwal.kuota`, konsistensi komposit
`(dokter_id, jadwal_dokter_id)` (bisa tersimpan jadwal dokter A dengan `dokter_id`
dokter B), transisi status tervalidasi, batas kunjungan aktif per pasien per hari,
dan kolom `poli_id` langsung (poli hanya lewat `dokter.poli_id`).

Model `Kunjungan.php:23-28` mencast `tanggal_kunjungan => date`, sehingga
`groupBy` pada dashboard valid.

## 9. Relasi Database (ER Diagram)

**RENCANA — bukan alur aktif**

```mermaid
%% RENCANA — bukan alur aktif
erDiagram
    PASIEN ||--o{ KUNJUNGAN : "pasien_id (restrict)"
    DOKTER ||--o{ KUNJUNGAN : "dokter_id (restrict)"
    JADWAL_DOKTER ||--o{ KUNJUNGAN : "jadwal_dokter_id (restrict)"
    KUNJUNGAN ||--o| PEMERIKSAAN_AWAL : "kunjungan_id (unique)"
    KUNJUNGAN ||--o| REKAM_MEDIS : "kunjungan_id (unique)"
    KUNJUNGAN ||--o| RAWAT_INAP : "kunjungan_id (unique)"
    KUNJUNGAN ||--o| TAGIHAN : "kunjungan_id (unique)"
```

Model memiliki 7 relasi Eloquent (`Kunjungan.php:30-63`) namun belum terpakai
di controller mana pun.

## 10. Model / Controller / Route / View / FormRequest

| Artefak | Kondisi aktual |
|---|---|
| Model | `app/Models/Kunjungan.php` — ADA |
| Migration | `database/migrations/2026_11_11_142025_create_kunjungan_table.php` — ADA |
| Controller | TIDAK ADA |
| Route | TIDAK ADA (`routes/web.php` hanya 10 resource master) |
| View | TIDAK ADA |
| FormRequest | TIDAK ADA |
| Test | TIDAK ADA (hanya string "Statistik Kunjungan" di UI) |
| Pemakaian tidak langsung | Dashboard + guard hapus `PasienController.php:62-67`, `DokterController.php:95-100` |

## 11. Panduan Penggunaan Langkah demi Langkah

**Tidak tersedia.** Saat ini hanya bisa melihat ringkasan di dashboard.

Prasyarat M2 (RENCANA): implementasi jadwal (M1) → controller + FormRequest →
`Route::resource('kunjungan', ...)` dalam grup `auth` → view antrean → sidebar
`@can('kunjungan.view')` → test sukses/validasi/403/guard. Belum ada di kode.

## 12. Status Implementasi & Catatan Pengembangan

- **BELUM TERSEDIA** untuk operasi CRUD; **digunakan secara read-only** oleh dashboard.
- Tidak ada generator `no_antrian` di `app/`.
- Dashboard menampilkan data lintas modul hanya dengan `dashboard.view`.
- "Aktivitas terbaru" memakai `created_at`, bukan `tanggal_kunjungan`.
- Target **M2** (blueprint Bab 19); bergantung pada M1.

## 13. Referensi Sumber

- `database/migrations/2026_11_11_142025_create_kunjungan_table.php:12-51`
- `app/Models/Kunjungan.php:9-63`
- `app/Http/Controllers/DashboardController.php:30,55-65,91-113`
- `resources/views/pages/dashboard.blade.php:34,186-311`
- `app/Http/Controllers/PasienController.php:62-67`
- `app/Http/Controllers/DokterController.php:95-100`
- `database/seeders/RolePermissionSeeder.php:30,59-72`
