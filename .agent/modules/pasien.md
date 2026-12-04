# Modul Pasien

> Status: **SELESAI**
> Sumber kebenaran: source code aktual `C:\xampp\htdocs\management-rumah_sakit`.
> Induk: [`blueprint.md`](../blueprint.md) · Indeks: [`index.md`](index.md).

## 1. Deskripsi & Tujuan

Mengelola identitas dan data dasar pasien: nomor rekam medis (`no_rm`), NIK,
nama, tanggal lahir, jenis kelamin, telepon, dan alamat. Menyediakan pencarian,
pagination, serta larangan hapus bila pasien sudah memiliki riwayat kunjungan.
Bukti: `resources/views/pages/pasien/index.blade.php:3,6-7`,
`app/Http/Controllers/PasienController.php:21-73`.

## 2. Aktor & Hak Akses

| Aksi | Permission | Role pemilik |
|---|---|---|
| Lihat | `pasien.view` | Super Admin, Admin, Dokter, Perawat, Petugas Pendaftaran |
| Tambah / Ubah | `pasien.create`, `pasien.edit` | Super Admin, Admin, Petugas Pendaftaran |
| Hapus | `pasien.delete` | Super Admin, Admin |

Middleware: `PasienController.php:15-18`. Farmasi & Kasir tidak memiliki
permission pasien (`RolePermissionSeeder.php:73-79`); diuji di `Phase2Test.php:79-87`.
Sidebar: `@can('pasien.view')` di `layouts/app.blade.php:94-100`.

## 3. Bisnis Proses (Activity Diagram)

```mermaid
flowchart TD
    A[Buka /pasien] --> B[index: applySearch q + paginate 10]
    B --> C[Tambah / Ubah data]
    C --> D[PasienRequest: no_rm, NIK, nama, tanggal lahir, JK, telepon, alamat]
    D --> E{Valid?}
    E -- Tidak --> F[redirect back + errors & old input]
    E -- Ya --> G[store / update + flash success]
    B --> H[Hapus]
    H --> I{kunjungan()->exists()?}
    I -- Ya --> J[flash error: sudah memiliki riwayat kunjungan]
    I -- Tidak --> K[hapus + flash success]
```

## 4. Use Case Diagram

```mermaid
flowchart LR
    A[Petugas Pendaftaran] --> UC1[Tambah pasien]
    A --> UC2[Ubah pasien]
    B[Super Admin / Admin] --> UC3[Hapus pasien]
    C[Dokter / Perawat] --> UC4[Lihat daftar & detail pasien]
    A --> UC4
    A --> UC5[Cari pasien]
```

## 5. Sequence Diagram

```mermaid
sequenceDiagram
    participant U as Petugas
    participant C as PasienController
    participant F as PasienRequest
    participant M as Pasien
    U->>C: POST /pasien
    C->>F: validasi + ignore unik saat update
    F-->>C: validated()
    C->>M: create()
    M-->>C: tersimpan
    C-->>U: redirect pasien.index + success
```

## 6. Workflow Penggunaan

| Aksi | Alur | Redirect / flash |
|---|---|---|
| `index` | `Pasien::query()`, `applySearch(['no_rm','nama_pasien','nik','no_telepon'])`, `latest()->paginate(10)->withQueryString()` (`:21-29`) | — |
| `create` | View create (`:31-34`) | — |
| `store` | `Pasien::create($request->validated())` (`:36-42`) | `pasien.index`, `success`: "Data pasien berhasil ditambahkan." |
| `show` | Route model binding, tidak ada eager load (`:44-47`) | — |
| `edit` | View edit (`:49-52`) | — |
| `update` | `$pasien->update($request->validated())` (`:54-60`) | `pasien.index`, `success`: "Data pasien berhasil diperbarui." |
| `destroy` | Guard `kunjungan()->exists()` (`:62-73`) | Error: "Pasien tidak dapat dihapus karena sudah memiliki riwayat kunjungan." / Sukses: "Data pasien berhasil dihapus." |

## 7. Input & Output Data

| Field | Aturan (`PasienRequest.php:26-34`) | Pesan kustom | Tampilan |
|---|---|---|---|
| `no_rm` | `required`, `string`, `max:255`, `unique('pasien','no_rm')` | "Nomor rekam medis wajib diisi." / "sudah digunakan." | index, create, edit, show |
| `nik` | `nullable`, `digits:16`, `unique` | "NIK harus terdiri dari 16 digit." / "sudah terdaftar." | index, create, edit, show |
| `nama_pasien` | `required`, `string`, `max:255` | "Nama pasien wajib diisi." | index, create, edit, show |
| `tanggal_lahir` | `nullable`, `date`, `before_or_equal:today` | tidak ada | create/edit (`Y-m-d`), show |
| `jenis_kelamin` | `required`, `Rule::in(['L','P'])` | "Jenis kelamin wajib dipilih." | badge L/P → Laki-laki/Perempuan |
| `no_telepon` | `nullable`, `string`, `max:20` | tidak ada | index, create, edit, show |
| `alamat` | `nullable`, `string` | tidak ada | create, edit, show (tidak di index) |

`authorize()` selalu `true` (`:10-13`); `ignore($this->route('pasien'))` untuk
`no_rm` dan `nik` saat update (`:17-24`).

## 8. Validasi & Aturan Bisnis

- `no_rm` wajib unik; NIK opsional tetapi bila diisi harus 16 digit dan unik.
- Tanggal lahir tidak boleh di masa depan.
- Jenis kelamin dibatasi `L`/`P`, juga enum di DB.
- Guard hapus: minimal satu `kunjungan` menghalangi penghapusan.
- Pencarian `?q=` memakai `LIKE %q%` dengan binding (`HasSearch.php:7-26`).
- **Inkonsistensi**: form create/edit menandai NIK `required`
  (`create.blade.php:11`, `edit.blade.php:11`), sedangkan `PasienRequest.php:28`
  menyatakan `nullable`.
- Tidak ada custom message untuk `jenis_kelamin.in`, `tanggal_lahir.*`,
  `no_telepon.max`.

## 9. Relasi Database (ER Diagram)

```mermaid
erDiagram
    PASIEN ||--o{ KUNJUNGAN : "pasien_id (restrictOnDelete)"
```

Skema `pasien` (`database/migrations/2026_11_11_141101_create_pasien_table.php:12-22`):
`id`, `no_rm` unique, `nik string(16)` nullable unique, `nama_pasien`,
`tanggal_lahir` nullable, `jenis_kelamin` enum `['L','P']`, `alamat` nullable,
`no_telepon string(20)` nullable, timestamps. Index `pasien_nama_pasien_index`
ada di `2026_11_24_180200_add_search_indexes_to_master_tables.php:13`.
Model: `app/Models/Pasien.php:10-32` (cast `tanggal_lahir => date`, relasi
`kunjungan(): HasMany` di `:29-32`).

## 10. Model / Controller / Route / View / FormRequest

| Aksi | Method | URI | Nama route | Middleware | Controller → view |
|---|---|---|---|---|---|
| index | GET | `/pasien` | `pasien.index` | `permission:pasien.view` | `pages.pasien.index` |
| create | GET | `/pasien/create` | `pasien.create` | `permission:pasien.create` | `pages.pasien.create` |
| store | POST | `/pasien` | `pasien.store` | `permission:pasien.create` | redirect |
| show | GET | `/pasien/{pasien}` | `pasien.show` | `permission:pasien.view` | `pages.pasien.show` |
| edit | GET | `/pasien/{pasien}/edit` | `pasien.edit` | `permission:pasien.edit` | `pages.pasien.edit` |
| update | PUT/PATCH | `/pasien/{pasien}` | `pasien.update` | `permission:pasien.edit` | redirect |
| destroy | DELETE | `/pasien/{pasien}` | `pasien.destroy` | `permission:pasien.delete` | redirect |

Route: `routes/web.php:25` dalam grup `auth` (`:21`). View:
`resources/views/pages/pasien/{index,create,show,edit}.blade.php`.

## 11. Panduan Penggunaan Langkah demi Langkah

1. Buka menu **Master Data → Data Pasien** (atau langsung `/pasien`).
2. Cari pasien lewat kolom `q` (nomor RM, nama, NIK, atau telepon).
3. Klik **Tambah Pasien**, isi nomor RM, NIK opsional, nama, tanggal lahir,
   jenis kelamin, telepon, dan alamat, lalu **Simpan**.
4. Klik ikon mata untuk melihat detail lengkap; dokter/perawat hanya sampai tahap ini.
5. Petugas Pendaftaran/Admin/Super Admin dapat mengubah data lewat ikon pensil.
6. Hapus hanya tersedia untuk Super Admin/Admin dan ditolak bila ada riwayat kunjungan.

## 12. Status Implementasi & Catatan Pengembangan

- **SELESAI**: CRUD, validasi sebagian berbahasa Indonesia, pencarian, pagination,
  delete guard. Test: `Phase2Test.php:52-87`, `Phase3Test.php:48-78`.
- Utang teknis: inkonsistensi `required` NIK di view vs `nullable` di request;
  index tidak menampilkan/alamat tidak dicari; belum ada test eksplisit untuk
  guard hapus pasien; tidak ada soft delete/transaction/API/audit log.
- Ketergantungan ke modul klinik: `Kunjungan` (BELUM TERSEDIA) menjadi dasar guard hapus.

## 13. Referensi Sumber

- `routes/web.php:21,25`; `app/Http/Controllers/PasienController.php:15-73`
- `app/Http/Requests/PasienRequest.php:10-46`; `app/Models/Pasien.php:10-32`
- `database/migrations/2026_11_11_141101_create_pasien_table.php:12-22`
- `database/migrations/2026_11_11_142025_create_kunjungan_table.php:15-17`
- `resources/views/pages/pasien/{index,create,show,edit}.blade.php`
- `resources/views/layouts/app.blade.php:94-100`; `app/Http/Controllers/Concerns/HasSearch.php:7-26`
- `tests/Feature/Phase2Test.php:52-87`; `tests/Feature/Phase3Test.php:48-78`
