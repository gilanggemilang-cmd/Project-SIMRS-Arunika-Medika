# Modul Obat

> Status: **SELESAI**
> Sumber kebenaran: source code aktual `C:\xampp\htdocs\management-rumah_sakit`.
> Induk: [`blueprint.md`](../blueprint.md) · Indeks: [`index.md`](index.md).

## 1. Deskripsi & Tujuan

Master data farmasi: kode, nama, kategori, satuan, stok, harga, deskripsi, dan
status. Menjadi sumber widget stok menipis di dashboard dan notifikasi header.
Bukti: `app/Models/Obat.php:8-35`, `app/Http/Controllers/ObatController.php:21-75`.

## 2. Aktor & Hak Akses

| Aksi | Permission | Role pemilik |
|---|---|---|
| Lihat / Tambah / Ubah | `obat.view/create/edit` | Super Admin, Admin, Farmasi |
| Hapus | `obat.delete` | Super Admin, Admin (Farmasi **tidak** memiliki) |
| Permission tambahan | `obat.manage`, `resep.manage`, `farmasi.manage` | Super Admin, Farmasi — **tidak dipakai controller** |

Middleware: `ObatController.php:13-19`. Sidebar: `@can('obat.view')` di
`layouts/app.blade.php:142-148`. Tombol Hapus tidak muncul untuk Farmasi karena
`@can('obat.delete')` pada komponen `data-table`.

## 3. Bisnis Proses (Activity Diagram)

```mermaid
flowchart TD
    A[Buka /obat] --> B[index: withCount resepDetail + applySearch]
    B --> C[Tambah / Ubah data]
    C --> D[ObatRequest]
    D --> E[store / update + flash success]
    B --> F[Hapus · hanya Super Admin/Admin]
    F --> G{resepDetail()->exists()?}
    G -- Ya --> H[flash error: sudah digunakan dalam resep]
    G -- Tidak --> I[hapus + success]
```

## 4. Use Case Diagram

```mermaid
flowchart LR
    A[Super Admin / Admin] --> UC1[Kelola master obat]
    B[Farmasi] --> UC2[Lihat & ubah obat]
    B --> UC3[Lihat notifikasi stok menipis]
    A --> UC4[Hapus obat]
    C[Dashboard] --> UC5[Hitung stok < 10]
    D[Resep · BELUM TERSEDIA] --> UC6[Pakai obat]
```

## 5. Sequence Diagram

```mermaid
sequenceDiagram
    participant U as Farmasi
    participant C as ObatController
    participant F as ObatRequest
    participant M as Obat
    U->>C: PUT /obat/{obat}
    C->>F: validasi kode unik, stok >= 0, harga >= 0
    F-->>C: validated()
    C->>M: update()
    M-->>C: tersimpan
    C-->>U: redirect obat.index + success
```

## 6. Workflow Penggunaan

| Aksi | Alur | Redirect / flash |
|---|---|---|
| `index` | `Obat::withCount('resepDetail')`, `applySearch(['kode_obat','nama_obat','kategori','satuan'])`, paginate (`:21-29`) | — |
| `create` | View create | — |
| `store` | `Obat::create(...)` | `success`: "Data obat berhasil ditambahkan." |
| `show` | `$obat->load('resepDetail')` (`:46`) | — |
| `edit` | View edit | — |
| `update` | `$obat->update(...)` | `success`: "Data obat berhasil diperbarui." |
| `destroy` | Guard `resepDetail()->exists()` (`:64-69`) | Error: "Obat tidak dapat dihapus karena sudah digunakan dalam resep." / Sukses: "Data obat berhasil dihapus." |

## 7. Input & Output Data

| Field | Aturan (`ObatRequest.php:15-46`) | Pesan kustom |
|---|---|---|
| `kode_obat` | `required`, `string`, `max:255`, `unique` + `ignore` saat update | "Kode obat wajib diisi." / "sudah digunakan." |
| `nama_obat` | `required`, `string`, `max:255` | "Nama obat wajib diisi." |
| `kategori` | `nullable`, `string`, `max:255` | default |
| `satuan` | `required`, `string`, `max:255` | "Satuan wajib diisi." |
| `stok` | `required`, `integer`, `min:0` | "Stok tidak boleh negatif." |
| `harga` | `required`, `numeric`, `min:0` | "Harga tidak boleh negatif." |
| `deskripsi` | `nullable`, `string` | default |
| `status` | `required`, `boolean` | default |

Output index: kode, nama, kategori, satuan, stok, harga, status. Output show:
field di atas + "Jumlah Pemakaian Resep" (`$obat->resepDetail->count()`) dan deskripsi.

## 8. Validasi & Aturan Bisnis

- `kode_obat` unik global; `stok >= 0`, `harga >= 0`, `status` boolean.
- Obat tidak bisa dihapus bila dipakai di `resep_detail` (guard + DB restrict).
- Ambang "stok menipis" = `stok < 10`, dipakai dashboard
  (`DashboardController.php:41-45`) dan `View::share('lowStockCount', ...)`
  (`AppServiceProvider.php:25-33`).
- Notifikasi header tampil global tanpa `@can('obat.view')`
  (`layouts/app.blade.php:245-260`).
- `withCount('resepDetail')` di controller tidak dipakai kolom index; hitungan
  resep baru dipakai di `show.blade.php:16`.
- Tidak ada field expiry/kedaluwarsa; kategori tidak divalidasi sebagai enum.
- Tidak ada mutasi stok otomatis (modul resep belum tersedia).

## 9. Relasi Database (ER Diagram)

```mermaid
erDiagram
    OBAT ||--o{ RESEP_DETAIL : "obat_id (restrictOnDelete)"
```

Skema (`2026_11_11_143601_create_obat_table.php:12-25`): `id`, `kode_obat` unique,
`nama_obat`, `kategori` nullable, `satuan`, `stok default 0`,
`harga decimal(12,2) default 0`, `deskripsi text nullable`,
`status boolean default true`, timestamps. Index `obat_nama_obat_index` di
`2026_11_24_180200_add_search_indexes_to_master_tables.php:20`.
Model: `app/Models/Obat.php:8-35`.

## 10. Model / Controller / Route / View / FormRequest

| Aksi | Method | URI | Nama route | Middleware | Controller → view |
|---|---|---|---|---|---|
| index | GET | `/obat` | `obat.index` | `permission:obat.view` | `pages.obat.index` |
| create | GET | `/obat/create` | `obat.create` | `permission:obat.create` | `pages.obat.create` |
| store | POST | `/obat` | `obat.store` | `permission:obat.create` | redirect |
| show | GET | `/obat/{obat}` | `obat.show` | `permission:obat.view` | `pages.obat.show` |
| edit | GET | `/obat/{obat}/edit` | `obat.edit` | `permission:obat.edit` | `pages.obat.edit` |
| update | PUT/PATCH | `/obat/{obat}` | `obat.update` | `permission:obat.edit` | redirect |
| destroy | DELETE | `/obat/{obat}` | `obat.destroy` | `permission:obat.delete` | redirect |

Route: `routes/web.php:21,31`.

## 11. Panduan Penggunaan Langkah demi Langkah

1. Buka **Master Data → Obat** (Farmasi melihat menu ini tanpa tombol Hapus).
2. Cari berdasarkan kode, nama, kategori, atau satuan.
3. Klik **Tambah Obat**, isi kode unik, nama, kategori opsional, satuan, stok, harga, status, dan deskripsi.
4. Simpan; stok < 10 akan muncul di dashboard dan notifikasi lonceng.
5. Lihat detail untuk melihat jumlah pemakaian resep.
6. Hapus hanya bila obat belum pernah dipakai dalam resep.

## 12. Status Implementasi & Catatan Pengembangan

- **SELESAI**: CRUD, validasi, permission, guard hapus. Test `Phase3Test.php:483-525`.
- Utang teknis: `obat.manage` tidak dipakai controller; tidak ada peringatan stok
  di halaman obat sendiri; tidak ada mutasi stok; tidak ada expiry;
  notifikasi stok tanpa `@can('obat.view')`; tidak ada soft delete/transaction/API.

## 13. Referensi Sumber

- `routes/web.php:21,31`; `app/Http/Controllers/ObatController.php:13-75`
- `app/Http/Requests/ObatRequest.php:10-46`; `app/Models/Obat.php:8-35`
- `database/migrations/2026_11_11_143601_create_obat_table.php:12-25`
- `resources/views/pages/obat/{index,create,show,edit}.blade.php`
- `resources/views/layouts/app.blade.php:142-148,245-260`
- `app/Providers/AppServiceProvider.php:25-33`
- `tests/Feature/Phase3Test.php:483-525`
