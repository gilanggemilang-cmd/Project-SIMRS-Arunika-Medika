# Modul Perawat

> Status: **SELESAI**
> Sumber kebenaran: source code aktual `C:\xampp\htdocs\management-rumah_sakit`.
> Induk: [`blueprint.md`](../blueprint.md) · Indeks: [`index.md`](index.md).

## 1. Deskripsi & Tujuan

Mengelola data perawat dan akun pengguna terkait. Data perawat dipakai sebagai
master untuk pemeriksaan awal; penghapusan ditolak bila ada riwayat pemeriksaan.
Bukti: `resources/views/pages/perawat/index.blade.php:3,6-7`,
`app/Http/Controllers/PerawatController.php:22-80`.

## 2. Aktor & Hak Akses

| Aksi | Permission | Role pemilik |
|---|---|---|
| Lihat / Tambah / Ubah / Hapus | `perawat.view/create/edit/delete` | Super Admin, Admin |

Middleware: `PerawatController.php:16-19`. Role `Perawat` hanya memiliki
`pemeriksaan.create` dan permission klinik, bukan `perawat.*`
(`RolePermissionSeeder.php:65-68`). Farmasi & Kasir mendapat 403
(`Phase2Test.php:85`). Sidebar: `@can('perawat.view')` di `layouts/app.blade.php:110-116`.

## 3. Bisnis Proses (Activity Diagram)

```mermaid
flowchart TD
    A[Buka /perawat] --> B[index: with user + applySearch q]
    B --> C[create: daftar semua user]
    C --> D[PerawatRequest: user_id unik, nama, no_str, telepon, status]
    D --> E[store / update + flash success]
    B --> F[Hapus]
    F --> G{pemeriksaanAwal()->exists()?}
    G -- Ya --> H[flash error: sudah memiliki riwayat pemeriksaan]
    G -- Tidak --> I[hapus + success]
```

## 4. Use Case Diagram

```mermaid
flowchart LR
    A[Super Admin / Admin] --> UC1[Kelola data perawat]
    UC1 --> UC2[Hubungkan akun pengguna]
    UC1 --> UC3[Cari perawat]
    UC1 --> UC4[Hapus perawat]
    B[Role Perawat] --> UC5[Melakukan pemeriksaan awal · BELUM TERSEDIA]
```

## 5. Sequence Diagram

```mermaid
sequenceDiagram
    participant U as Admin
    participant C as PerawatController
    participant F as PerawatRequest
    participant M as Perawat
    U->>C: POST /perawat
    C->>F: validasi user_id unique, no_str unique, status
    F-->>C: validated()
    C->>M: create()
    M-->>C: tersimpan
    C-->>U: redirect perawat.index + success
```

## 6. Workflow Penggunaan

| Aksi | Alur | Redirect / flash |
|---|---|---|
| `index` | `Perawat::with('user')`, `applySearch(['nama_perawat','no_str','no_telepon'])`, `paginate(10)->withQueryString()` (`:22-30`) | — |
| `create` | Semua user diurutkan nama (`:32-37`) | — |
| `store` | `Perawat::create($request->validated())` (`:39-45`) | `perawat.index`, `success`: "Data perawat berhasil ditambahkan." |
| `show` | `load('user')` (`:47-52`) | — |
| `edit` | Ambil ulang daftar user (`:54-59`) | — |
| `update` | `$perawat->update($request->validated())` (`:61-67`) | `success`: "Data perawat berhasil diperbarui." |
| `destroy` | Guard `pemeriksaanAwal()->exists()` (`:69-80`) | Error: "Perawat tidak dapat dihapus karena sudah memiliki riwayat pemeriksaan." / Sukses: "Data perawat berhasil dihapus." |

## 7. Input & Output Data

| Field | Aturan (`PerawatRequest.php:26-32`) | Pesan kustom |
|---|---|---|
| `user_id` | `nullable`, `exists:users,id`, `unique('perawat','user_id')` | "Akun pengguna tidak ditemukan." / "Akun tersebut sudah terhubung ke data perawat lain." |
| `nama_perawat` | `required`, `string`, `max:255` | "Nama perawat wajib diisi." |
| `no_str` | `nullable`, `string`, `max:255`, `unique` | "Nomor STR sudah digunakan." |
| `no_telepon` | `nullable`, `string`, `max:20` | tidak ada |
| `status` | `required`, `boolean` | tidak ada |

`ignore($route('perawat'))` untuk `no_str` dan `user_id` saat update (`:17-24`).
Output index: nama, no. STR, email akun, telepon, status. Output show: nama,
nomor STR, telepon, email via `optional($perawat->user)->email`, status.
Help text form: "Satu akun hanya dapat terhubung ke satu data perawat."
(`create.blade.php:15`).

## 8. Validasi & Aturan Bisnis

- Satu akun hanya terhubung ke satu perawat (validasi + DB unique).
- `no_str` opsional tetapi unik bila diisi; `status` wajib boolean.
- Guard hapus memakai relasi `pemeriksaanAwal()`.
- FK `pemeriksaan_awal.perawat_id` nullable + `nullOnDelete`, sehingga perawat
  masih bisa dihapus bila belum ada pemeriksaan.
- Tidak ada validasi role akun yang dihubungkan; semua user tampil di select.
- Tidak ada filter `status=true` pada index maupun pencarian.

## 9. Relasi Database (ER Diagram)

```mermaid
erDiagram
    USERS ||--o| PERAWAT : "user_id (nullable, unique, nullOnDelete)"
    PERAWAT ||--o{ PEMERIKSAAN_AWAL : "perawat_id (nullable, nullOnDelete)"
```

Skema `perawat` (`2026_11_11_142120_create_perawat_table.php.php:12-27`):
`id`, `user_id` nullable unique FK, `nama_perawat`, `no_str` nullable unique,
`no_telepon(20)`, `status boolean default true`, timestamps. Migration memakai
ekstensi ganda `.php.php` (tetap terbaca Laravel). Model: `app/Models/Perawat.php:9-36`
(cast `status`, relasi `user()` dan `pemeriksaanAwal()`).

## 10. Model / Controller / Route / View / FormRequest

| Aksi | Method | URI | Nama route | Middleware | Controller → view |
|---|---|---|---|---|---|
| index | GET | `/perawat` | `perawat.index` | `permission:perawat.view` | `pages.perawat.index` |
| create | GET | `/perawat/create` | `perawat.create` | `permission:perawat.create` | `pages.perawat.create` |
| store | POST | `/perawat` | `perawat.store` | `permission:perawat.create` | redirect |
| show | GET | `/perawat/{perawat}` | `perawat.show` | `permission:perawat.view` | `pages.perawat.show` |
| edit | GET | `/perawat/{perawat}/edit` | `perawat.edit` | `permission:perawat.edit` | `pages.perawat.edit` |
| update | PUT/PATCH | `/perawat/{perawat}` | `perawat.update` | `permission:perawat.edit` | redirect |
| destroy | DELETE | `/perawat/{perawat}` | `perawat.destroy` | `permission:perawat.delete` | redirect |

Route: `routes/web.php:27` dalam grup `auth` (`:21`).

## 11. Panduan Penggunaan Langkah demi Langkah

1. Buka **Master Data → Perawat**.
2. Cari berdasarkan nama, nomor STR, atau telepon.
3. Klik **Tambah Perawat**, isi nama, nomor STR opsional, telepon, akun pengguna opsional, dan status.
4. Simpan; satu akun tidak boleh dipakai dua data perawat.
5. Lihat detail untuk memeriksa akun yang terhubung.
6. Hapus hanya bila perawat belum memiliki riwayat pemeriksaan awal.

## 12. Status Implementasi & Catatan Pengembangan

- **SELESAI**: CRUD, pencarian, relasi user, delete guard. Akses diuji di
  `Phase2Test.php:52-85`. Tidak ada test khusus guard hapus perawat.
- Utang teknis: pilihan user tidak dibatasi role; tidak ada filter status aktif;
  custom message tidak lengkap; migration `.php.php`; tidak ada soft delete/
  transaction/API/audit log.
- Ketergantungan: `PemeriksaanAwal` BELUM TERSEDIA menjadi dasar guard hapus.

## 13. Referensi Sumber

- `routes/web.php:21,27`; `app/Http/Controllers/PerawatController.php:16-80`
- `app/Http/Requests/PerawatRequest.php:10-42`; `app/Models/Perawat.php:9-36`
- `database/migrations/2026_11_11_142120_create_perawat_table.php.php:12-27`
- `database/migrations/2026_11_11_142128_create_pemeriksaan_awal_table.php:20-23`
- `resources/views/pages/perawat/{index,create,show,edit}.blade.php`
- `resources/views/layouts/app.blade.php:110-116`
- `tests/Feature/Phase2Test.php:52-85`
