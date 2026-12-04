# Modul Jadwal Dokter

> Status: **BELUM SELESAI**
> Sumber kebenaran: source code aktual `C:\xampp\htdocs\management-rumah_sakit`.
> Induk: [`blueprint.md`](../blueprint.md) · Indeks: [`index.md`](index.md).
> Yang ada: migration, model, permission, dan controller stub. Yang tidak ada:
> implementasi method, route, view, FormRequest, seeder data jadwal, dan test.
> **Semua diagram di bawah adalah RENCANA — bukan alur aktif.**

## 1. Deskripsi & Tujuan

Rencana modul untuk mengelola jadwal praktik dokter: hari, jam mulai/selesai,
kuota, dan status aktif. Saat ini hanya skema dan model yang tersedia;
`JadwalDokterController` berisi 7 method yang semuanya hanya `//`.
Bukti: `database/migrations/2026_11_11_141904_create_jadwal_dokter_table.php:12-41`,
`app/Http/Controllers/JadwalDokterController.php:7-64`.

## 2. Aktor & Hak Akses

| Permission | Pemegang (seeder) | Dipakai? |
|---|---|---|
| `jadwal.view` | Super Admin, Admin, Dokter, Petugas Pendaftaran | Tidak |
| `jadwal.manage` | Super Admin, Admin | Tidak |

Bukti: `RolePermissionSeeder.php:31,59-72`. Tidak ada middleware
`permission:jadwal.*` yang aktif; controller stub tidak memiliki constructor.
Sidebar belum memiliki item jadwal (`layouts/app.blade.php:17-198`).

## 3. Bisnis Proses (Activity Diagram) — RENCANA — bukan alur aktif

```mermaid
%% RENCANA — bukan alur aktif
flowchart TD
    A[Admin membuka jadwal]:::plan --> B[index daftar jadwal]:::plan
    B --> C[Tambah jadwal: dokter, hari, jam, kuota]:::plan
    C --> D{Validasi: jam_mulai < jam_selesai, kuota > 0, tidak bentrok}:::plan
    D -- Gagal --> E[Error validasi]:::plan
    D -- Lolos --> F[Simpan jadwal]:::plan
    B --> G[Ubah / nonaktifkan jadwal]:::plan
    B --> H[Hapus jadwal]:::plan
    classDef plan stroke-dasharray: 5 5;
```

Kondisi aktual: ketujuh method `index`, `create`, `store`, `show`, `edit`,
`update`, `destroy` hanya berisi komentar (`JadwalDokterController.php:12-63`),
tidak ada route yang memanggilnya (`routes/web.php:3-14,21-34`).

## 4. Use Case Diagram — RENCANA — bukan alur aktif

```mermaid
%% RENCANA — bukan alur aktif
flowchart LR
    A[Admin]:::plan --> UC1[Atur jadwal dokter]:::plan
    B[Dokter]:::plan --> UC2[Lihat jadwal sendiri]:::plan
    C[Petugas Pendaftaran]:::plan --> UC3[Lihat jadwal untuk pendaftaran]:::plan
    UC1 --> UC4[Cek bentrok & kuota]:::plan
    classDef plan stroke-dasharray: 5 5;
```

## 5. Sequence Diagram — RENCANA — bukan alur aktif

```mermaid
%% RENCANA — bukan alur aktif
sequenceDiagram
    note over Admin,Model: RENCANA — bukan alur aktif
    participant Admin
    participant Controller as JadwalDokterController (stub)
    participant Model as JadwalDokter
    Admin->>Controller: POST /jadwal_dokter (belum tersedia)
    Controller->>Model: create(validated)
    Model-->>Controller: tersimpan
    Controller-->>Admin: redirect + flash
```

## 6. Workflow Penggunaan

Kondisi aktual: **tidak ada workflow yang dapat dijalankan**. Modul ini belum
di-routing dan controller tidak melakukan apa pun.

Rencana (M1): implementasi `index → create → store → show → edit → update →
destroy` dengan middleware `permission:jadwal.view|jadwal.manage`, FormRequest,
view memakai komponen bersama, sidebar `@can('jadwal.view')`, dan Feature test.
Seluruh item ini **belum ada di kode**.

## 7. Input & Output Data

Kolom tabel yang tersedia (`create_jadwal_dokter_table.php:13-34`):

| Kolom | Tipe / aturan DB | Baris |
|---|---|---|
| `id` | bigint auto-increment | 13 |
| `dokter_id` | `foreignId` NOT NULL, FK → `dokter.id`, `cascadeOnDelete` | 15-17 |
| `hari` | enum Senin–Minggu, NOT NULL | 19-27 |
| `jam_mulai` | `time` NOT NULL | 29 |
| `jam_selesai` | `time` NOT NULL | 30 |
| `kuota` | `unsignedInteger` NOT NULL, default `20` | 31 |
| `status` | `boolean` NOT NULL, default `true` | 32 |
| `created_at`, `updated_at` | timestamps | 34 |

FormRequest, view, dan field input pengguna: **tidak ada di kode**.

## 8. Validasi & Aturan Bisnis

Yang sudah ada: FK `dokter_id` dengan `cascadeOnDelete`.
Yang **belum ada**: unique `(dokter_id, hari, jam_mulai)`, validasi
`jam_mulai < jam_selesai`, batas `kuota > 0`, pemakaian kuota saat kunjungan
dibuat, dan validasi bentrok jadwal. Tidak ada FormRequest.

## 9. Relasi Database (ER Diagram)

**RENCANA — bukan alur aktif**

```mermaid
%% RENCANA — bukan alur aktif
erDiagram
    DOKTER ||--o{ JADWAL_DOKTER : "dokter_id (cascadeOnDelete)"
    JADWAL_DOKTER ||--o{ KUNJUNGAN : "jadwal_dokter_id (restrictOnDelete)"
```

Model `JadwalDokter.php:11-30`: `$table = 'jadwal_dokter'`, `$fillable` 6 kolom,
tanpa `$casts`, relasi `dokter(): BelongsTo` dan `kunjungan(): HasMany`.
Relasi balikan: `Dokter::jadwalDokter()` (`Dokter.php:52-55`),
`Kunjungan::jadwalDokter()` (`Kunjungan.php:40-43`).

## 10. Model / Controller / Route / View / FormRequest

| Artefak | Kondisi aktual |
|---|---|
| Model | `app/Models/JadwalDokter.php` — ADA |
| Migration | `database/migrations/2026_11_11_141904_create_jadwal_dokter_table.php` — ADA |
| Controller | `app/Http/Controllers/JadwalDokterController.php` — ADA, 7 method stub `//` (`:12-63`) |
| Route | TIDAK ADA (tidak di-import di `routes/web.php:3-14`) |
| View | TIDAK ADA (`resources/views/pages/` tidak memiliki folder jadwal) |
| FormRequest | TIDAK ADA (`app/Http/Requests/` hanya 11 file master/auth) |
| Test | TIDAK ADA |

## 11. Panduan Penggunaan Langkah demi Langkah

**Tidak tersedia.** Belum ada halaman, route, atau tombol sidebar yang bisa
dibuka pengguna.

Prasyarat untuk M1 (RENCANA): isi 7 method controller → tambah FormRequest →
daftarkan `Route::resource('jadwal_dokter', ...)` dalam grup `auth` → buat 4 view
→ tambah `@can('jadwal.view')` di sidebar → tambah Feature test. Rujuk Bab 12
blueprint; jangan menganggap prasyarat ini sebagai fitur yang sudah ada.

## 12. Status Implementasi & Catatan Pengembangan

- **BELUM SELESAI** — artefak terbatas pada skema, model, permission, dan stub.
- `DokterController::destroy()` **tidak** memakai relasi jadwal sebagai guard;
  ia hanya mengecek `$dokter->kunjungan()->exists()` (`:95-102`). Bila dokter
  dihapus tanpa riwayat kunjungan, jadwal ikut terhapus oleh `cascadeOnDelete`.
- Tidak ada seeder data jadwal; tidak ada test; tidak ada middleware permission.
- Target milestone **M1** (blueprint Bab 19), setelah verifikasi M0.

## 13. Referensi Sumber

- `database/migrations/2026_11_11_141904_create_jadwal_dokter_table.php:12-41`
- `app/Models/JadwalDokter.php:11-30`
- `app/Http/Controllers/JadwalDokterController.php:7-64`
- `database/seeders/RolePermissionSeeder.php:31,59-72`
- `routes/web.php:3-14,21-34`
- `app/Models/Dokter.php:52-55`; `app/Models/Kunjungan.php:40-43`
- `app/Http/Controllers/DokterController.php:95-102`
