# Modul Poli

> Status: **SELESAI**
> Sumber kebenaran: source code aktual `C:\xampp\htdocs\management-rumah_sakit`.
> Induk: [`blueprint.md`](../blueprint.md) · Indeks: [`index.md`](index.md).

## 1. Deskripsi & Tujuan

Master data poliklinik: nama poli, deskripsi, dan status aktif/nonaktif. Daftar
menampilkan jumlah dokter yang terhubung; penghapusan ditolak bila masih ada
dokter. Bukti: `resources/views/pages/poli/index.blade.php:3,6-7`,
`app/Http/Controllers/PoliController.php:21-75`.

## 2. Aktor & Hak Akses

| Aksi | Permission | Role pemilik |
|---|---|---|
| Lihat | `poli.view` | Super Admin, Admin |
| Tambah | `poli.create` | Super Admin, Admin |
| Ubah | `poli.edit` | Super Admin, Admin |
| Hapus | `poli.delete` | Super Admin, Admin |

Middleware constructor: `PoliController.php:15-18`. Role lain tidak memiliki
permission `poli.*`; `Phase2Test.php:75` membuktikan Petugas Pendaftaran mendapat 403.
Sidebar: `@can('poli.view')` di `layouts/app.blade.php:86-92`.

## 3. Bisnis Proses (Activity Diagram)

```mermaid
flowchart TD
    A[Admin membuka /poli] --> B[index: withCount dokter + pencarian q]
    B --> C[Tambah / Ubah / Hapus]
    C --> D[FormRequest PoliRequest]
    D --> E[store / update]
    E --> F[redirect poli.index + flash success]
    C --> G[Hapus]
    G --> H{dokter masih terhubung?}
    H -- Ya --> I[flash error: masih memiliki dokter]
    H -- Tidak --> J[hapus + flash success]
```

## 4. Use Case Diagram

```mermaid
flowchart LR
    A[Super Admin / Admin] --> UC1[Lihat daftar poli]
    A --> UC2[Tambah poli]
    A --> UC3[Ubah poli]
    A --> UC4[Hapus poli]
    A --> UC5[Lihat jumlah & daftar dokter]
```

## 5. Sequence Diagram

```mermaid
sequenceDiagram
    participant U as Admin
    participant C as PoliController
    participant F as PoliRequest
    participant M as Poli
    U->>C: POST /poli
    C->>F: validasi nama_poli, deskripsi, status
    F-->>C: validated()
    C->>M: create()
    M-->>C: tersimpan
    C-->>U: redirect poli.index + success
```

## 6. Workflow Penggunaan

| Aksi | Alur | Redirect / flash |
|---|---|---|
| `index` | `Poli::withCount('dokter')`, `applySearch(['nama_poli','deskripsi'])`, `latest()->paginate(10)->withQueryString()` (`:21-29`) | — |
| `create` | View create tanpa data tambahan (`:31-34`) | — |
| `store` | `Poli::create($request->validated())` (`:36-42`) | `poli.index`, `success`: "Data poli berhasil ditambahkan." |
| `show` | `$poli->load('dokter')` (`:44-49`) | — |
| `edit` | View edit (`:51-54`) | — |
| `update` | `$poli->update($request->validated())` (`:56-62`) | `poli.index`, `success`: "Data poli berhasil diperbarui." |
| `destroy` | Guard `$poli->dokter()->exists()` (`:64-75`) | Error: "Poli tidak dapat dihapus karena masih memiliki dokter." / Sukses: "Data poli berhasil dihapus." |

## 7. Input & Output Data

| Field | Aturan (`PoliRequest.php:16-20`) | Pesan kustom | View |
|---|---|---|---|
| `nama_poli` | `required`, `string`, `max:255` | "Nama poli wajib diisi." | create `:10`, edit `:10`, index `:10`, show `:9` |
| `deskripsi` | `nullable`, `string` | tidak ada | create/edit textarea, show |
| `status` | `required`, `boolean` | "Status wajib dipilih." | select Aktif/Nonaktif, default `1` |

Output index: Nama Poli, Deskripsi, Jumlah Dokter (`dokter_count`), Status.
Output show: nama, status, jumlah dokter, daftar nama dokter
(`pluck('nama_dokter')->join(', ')`), deskripsi.

## 8. Validasi & Aturan Bisnis

- `authorize()` selalu `true` (`PoliRequest.php:9-12`); otorisasi ada di middleware.
- `status` wajib boolean; default DB `true` (`create_poli_table.php:15`).
- **`nama_poli` tidak memiliki aturan unique** di FormRequest maupun DB — duplikat diperbolehkan kode.
- Guard hapus memakai `dokter()->exists()` tanpa filter status (dokter nonaktif tetap menghalangi).
- Opsi poli di form dokter hanya `status=true` (`DokterController.php:46,79`).
  Master diisi `MasterDataSeeder.php:14-23,54-73` menjadi 8 poli aktif tanpa
  duplikat; `DokterRequest` tetap hanya mengecek `exists:poli,id`.
- Pencarian via `HasSearch.php:7-26` (`?q=`, `LIKE %q%`, query binding).

## 9. Relasi Database (ER Diagram)

```mermaid
erDiagram
    POLI ||--o{ DOKTER : "poli_id (restrictOnDelete)"
```

Skema `poli` (`database/migrations/2026_11_11_140736_create_poli_table.php:11-17`):
`id`, `nama_poli`, `deskripsi` nullable, `status boolean default true`, timestamps.
Tidak ada unique constraint. Index pencarian `poli_nama_poli_index` ada di
`2026_11_24_180200_add_search_indexes_to_master_tables.php:16`.

## 10. Model / Controller / Route / View / FormRequest

| Aksi | Method | URI | Nama route | Middleware | Controller → view |
|---|---|---|---|---|---|
| index | GET | `/poli` | `poli.index` | `permission:poli.view` | `pages.poli.index` |
| create | GET | `/poli/create` | `poli.create` | `permission:poli.create` | `pages.poli.create` |
| store | POST | `/poli` | `poli.store` | `permission:poli.create` | redirect |
| show | GET | `/poli/{poli}` | `poli.show` | `permission:poli.view` | `pages.poli.show` |
| edit | GET | `/poli/{poli}/edit` | `poli.edit` | `permission:poli.edit` | `pages.poli.edit` |
| update | PUT/PATCH | `/poli/{poli}` | `poli.update` | `permission:poli.edit` | redirect |
| destroy | DELETE | `/poli/{poli}` | `poli.destroy` | `permission:poli.delete` | redirect |

Route: `routes/web.php:24` dalam grup `auth` (`:21`). Model: `app/Models/Poli.php:10-28`.
View: `resources/views/pages/poli/{index,create,show,edit}.blade.php`.

## 11. Panduan Penggunaan Langkah demi Langkah

1. Buka menu **Master Data → Poli** (muncul bila memiliki `poli.view`).
2. Gunakan kolom pencarian `q` untuk mencari nama atau deskripsi poli.
3. Klik **Tambah Poli**, isi nama, status, dan deskripsi opsional, lalu **Simpan**.
4. Klik ikon mata untuk melihat detail beserta daftar dokter.
5. Klik ikon pensil untuk mengubah data; password tidak terlibat di modul ini.
6. Klik ikon hapus dan konfirmasi; gagal bila poli masih memiliki dokter.

## 12. Status Implementasi & Catatan Pengembangan

- **SELESAI**: CRUD, pencarian, `withCount('dokter')`, delete guard, view komponen.
  Test guard hapus: `Phase3Test.php:604-622`; akses: `Phase2Test.php:52-67`.
- **MASTER DATA 2026-11-26**: 8 poli aktif dari `MasterDataSeeder.php:14-23,54-73`;
  `Poli Umum` yang sudah ada diaktifkan tanpa duplikasi. Test: `Phase3Test.php:283-344`.
- Utang teknis: tidak ada unique `nama_poli`; guard hapus tidak membedakan dokter
  aktif/nonaktif; tidak ada pengecekan pemakaian jadwal/kunjungan langsung
  (relasi jadwal melekat ke dokter); custom message hanya untuk dua kunci.
- Tidak ada soft delete, transaction, API, audit log, import/export.

## 13. Referensi Sumber

- `routes/web.php:21,24`; `app/Http/Controllers/PoliController.php:15-75`
- `app/Http/Requests/PoliRequest.php:9-28`; `app/Models/Poli.php:10-28`
- `database/migrations/2026_11_11_140736_create_poli_table.php:11-17`
- `database/migrations/2026_11_11_141313_create_dokter_table.php:15-17`
- `resources/views/pages/poli/{index,create,show,edit}.blade.php`
- `resources/views/layouts/app.blade.php:86-92`; `app/Http/Controllers/Concerns/HasSearch.php:7-26`
- `tests/Feature/Phase2Test.php:52-67,75`; `tests/Feature/Phase3Test.php:283-344,604-622`
- `database/seeders/MasterDataSeeder.php:14-23,54-73`
