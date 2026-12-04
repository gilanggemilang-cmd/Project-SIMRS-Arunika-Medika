# Modul Spesialisasi

> Status: **SELESAI**
> Sumber kebenaran: source code aktual `C:\xampp\htdocs\management-rumah_sakit`.
> Induk: [`blueprint.md`](../blueprint.md) · Indeks: [`index.md`](index.md).

## 1. Deskripsi & Tujuan

Master data spesialisasi dokter: kode, nama, deskripsi, dan status. Modul ini
menjadi FK baru `dokter.spesialisasi_id` sekaligus menggantikan kolom teks lama
`dokter.spesialisasi` melalui migrasi backfill. Bukti:
`resources/views/pages/spesialisasi/index.blade.php:3,6-7`,
`app/Http/Controllers/SpesialisasiController.php:21-75`.

## 2. Aktor & Hak Akses

| Aksi | Permission | Role pemilik |
|---|---|---|
| Lihat / Tambah / Ubah / Hapus | `spesialisasi.view/create/edit/delete` | Super Admin, Admin |

Middleware: `SpesialisasiController.php:15-18`. Petugas Pendaftaran tidak
memiliki akses (`Phase3Test.php:35` → 403). Sidebar: `@can('spesialisasi.view')`
di `layouts/app.blade.php:118-124`.

## 3. Bisnis Proses (Activity Diagram)

```mermaid
flowchart TD
    A[Buka /spesialisasi] --> B[index: withCount dokter + applySearch]
    B --> C[Tambah / Ubah data]
    C --> D[SpesialisasiRequest: kode & nama unik]
    D --> E[store / update + flash success]
    B --> F[Hapus]
    F --> G{dokter()->exists()?}
    G -- Ya --> H[flash error: masih digunakan oleh dokter]
    G -- Tidak --> I[hapus + success]
```

## 4. Use Case Diagram

```mermaid
flowchart LR
    A[Super Admin / Admin] --> UC1[Kelola master spesialisasi]
    UC1 --> UC2[Lihat jumlah & daftar dokter]
    A --> UC3[Cari spesialisasi]
    D[Backfill migrasi] --> UC4[Isi dokter.spesialisasi_id dari teks lama]
```

## 5. Sequence Diagram

```mermaid
sequenceDiagram
    participant U as Admin
    participant C as SpesialisasiController
    participant F as SpesialisasiRequest
    participant M as Spesialisasi
    U->>C: POST /spesialisasi
    C->>F: validasi kode & nama unik
    F-->>C: validated()
    C->>M: create()
    M-->>C: tersimpan
    C-->>U: redirect spesialisasi.index + success
```

## 6. Workflow Penggunaan

| Aksi | Alur | Redirect / flash |
|---|---|---|
| `index` | `withCount('dokter')`, `applySearch(['kode_spesialisasi','nama_spesialisasi','deskripsi'])`, paginate (`:21-29`) | — |
| `create` | View create (`:31-34`) | — |
| `store` | `Spesialisasi::create(...)` (`:36-42`) | `success`: "Data spesialisasi berhasil ditambahkan." |
| `show` | `load('dokter')` (`:44-49`) | — |
| `edit` | View edit (`:51-54`) | — |
| `update` | `$spesialisasi->update(...)` (`:56-62`) | `success`: "Data spesialisasi berhasil diperbarui." |
| `destroy` | Guard `dokter()->exists()` (`:64-75`) | Error: "Spesialisasi tidak dapat dihapus karena masih digunakan oleh dokter." / Sukses: "Data spesialisasi berhasil dihapus." |

## 7. Input & Output Data

| Field | Aturan (`SpesialisasiRequest.php:26-31`) | Pesan kustom |
|---|---|---|
| `kode_spesialisasi` | `required`, `string`, `max:50`, `unique` | "Kode spesialisasi wajib diisi." / "sudah digunakan." |
| `nama_spesialisasi` | `required`, `string`, `max:255`, `unique` | "Nama spesialisasi wajib diisi." / "sudah terdaftar." |
| `deskripsi` | `nullable`, `string` | tidak ada |
| `status` | `required`, `boolean` | tidak ada |

Output index: kode, nama, deskripsi, jumlah dokter, status. Output show: kode,
nama, status, jumlah dokter, daftar nama dokter, deskripsi.
`ignore($route('spesialisasi'))` pada kode & nama saat update (`:17-24`).

## 8. Validasi & Aturan Bisnis

- Kode dan nama wajib unik, dengan pengecualian record yang sedang diedit.
- `status` wajib boolean, default DB `true`.
- Hanya spesialisasi `status=true` yang muncul sebagai opsi di form dokter
  (`DokterController.php:47,80`). `MasterDataSeeder.php:26-36,44-46,75-99`
  memastikan 9 master aktif tanpa duplikat; `DokterRequest.php:28` hanya mengecek
  `exists`.
- Guard hapus hanya mengecek relasi `dokter`.
- Backfill (`2026_11_24_180100_add_spesialisasi_id_to_dokter_table.php:50-88`)
  mengisi FK dari teks lama, membuat master baru bila perlu, kode dari
  `Str::upper(Str::slug($name))` dengan suffix `-2`, `-3`, … bila bentrok.
- `down()` migrasi backfill menghapus kolom `spesialisasi_id` beserta FK/index,
  mengembalikan data ke kolom teks lama (`:34-48`).

## 9. Relasi Database (ER Diagram)

```mermaid
erDiagram
    SPESIALISASI ||--o{ DOKTER : "dokter.spesialisasi_id (nullable, nullOnDelete)"
```

Skema `spesialisasi` (`2026_11_24_180000_create_spesialisasi_table.php:11-22`):
guard idempoten `Schema::hasTable`, `kode_spesialisasi string(50)` unique,
`nama_spesialisasi` unique, `deskripsi` nullable, `status boolean default true`,
timestamps. Ada index pencarian `spesialisasi_nama_spesialisasi_index`
(`2026_11_24_180200_add_search_indexes_to_master_tables.php:17`) meskipun kolom
sudah unique. Model: `app/Models/Spesialisasi.php:8-29`.

## 10. Model / Controller / Route / View / FormRequest

| Aksi | Method | URI | Nama route | Middleware | Controller → view |
|---|---|---|---|---|---|
| index | GET | `/spesialisasi` | `spesialisasi.index` | `permission:spesialisasi.view` | `pages.spesialisasi.index` |
| create | GET | `/spesialisasi/create` | `spesialisasi.create` | `permission:spesialisasi.create` | `pages.spesialisasi.create` |
| store | POST | `/spesialisasi` | `spesialisasi.store` | `permission:spesialisasi.create` | redirect |
| show | GET | `/spesialisasi/{spesialisasi}` | `spesialisasi.show` | `permission:spesialisasi.view` | `pages.spesialisasi.show` |
| edit | GET | `/spesialisasi/{spesialisasi}/edit` | `spesialisasi.edit` | `permission:spesialisasi.edit` | `pages.spesialisasi.edit` |
| update | PUT/PATCH | `/spesialisasi/{spesialisasi}` | `spesialisasi.update` | `permission:spesialisasi.edit` | redirect |
| destroy | DELETE | `/spesialisasi/{spesialisasi}` | `spesialisasi.destroy` | `permission:spesialisasi.delete` | redirect |

Route: `routes/web.php:28` dalam grup `auth` (`:21`).

## 11. Panduan Penggunaan Langkah demi Langkah

1. Buka **Master Data → Spesialisasi**.
2. Cari berdasarkan kode, nama, atau deskripsi.
3. Klik **Tambah Spesialisasi**, isi kode unik, nama unik, status, dan deskripsi opsional.
4. Simpan; data langsung tersedia sebagai opsi pada form dokter bila status aktif.
5. Lihat detail untuk melihat daftar dokter yang memakai spesialisasi ini.
6. Hapus hanya bila tidak ada dokter yang terhubung.

## 12. Status Implementasi & Catatan Pengembangan

- **SELESAI**: CRUD, pencarian, `withCount('dokter')`, guard hapus, backfill FK.
  Test: `Phase3Test.php:110-156`.
- **MASTER DATA 2026-11-26**: 9 spesialisasi aktif dari `MasterDataSeeder.php:26-36,75-99`;
  alias `Dokter Spesialis Jantung` disesuaikan menjadi `Jantung` tanpa duplikat
  atau penghapusan, dan teks lama pada dokter ikut disinkronkan
  (`MasterDataSeeder.php:101-125`). Test: `Phase3Test.php:283-344`.
- Utang teknis: dual-source `dokter.spesialisasi` (teks lama) dan
  `spesialisasi_id`; mengubah nama master tidak memperbarui teks lama;
  tampilan memakai `spesialisasiLabel()` yang memprioritaskan FK;
  index ganda pada `nama_spesialisasi`; rollback backfill tidak menggabungkan
  perubahan nama; tidak ada soft delete/transaction/API/audit log.

## 13. Referensi Sumber

- `routes/web.php:21,28`; `app/Http/Controllers/SpesialisasiController.php:15-75`
- `app/Http/Requests/SpesialisasiRequest.php:10-41`; `app/Models/Spesialisasi.php:8-29`
- `database/migrations/2026_11_24_180000_create_spesialisasi_table.php:11-22`
- `database/migrations/2026_11_24_180100_add_spesialisasi_id_to_dokter_table.php:13-117`
- `resources/views/pages/spesialisasi/{index,create,show,edit}.blade.php`
- `resources/views/layouts/app.blade.php:118-124`
- `tests/Feature/Phase3Test.php:35,110-156,283-344`
- `database/seeders/MasterDataSeeder.php:26-36,44-46,75-125`
