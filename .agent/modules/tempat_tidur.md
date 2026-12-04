# Modul Tempat Tidur

> Status: **SELESAI**
> Sumber kebenaran: source code aktual `C:\xampp\htdocs\management-rumah_sakit`.
> Induk: [`blueprint.md`](../blueprint.md) · Indeks: [`index.md`](index.md).

## 1. Deskripsi & Tujuan

Master tempat tidur per kamar dengan nomor unik per kamar dan status
`tersedia` / `terisi` / `perawatan`. Menjadi master untuk rawat inap dan
salah satu sumber widget okupansi dashboard. Bukti:
`app/Models/TempatTidur.php:9-27`, `app/Http/Controllers/TempatTidurController.php:22-91`.

## 2. Aktor & Hak Akses

| Aksi | Permission | Role pemilik |
|---|---|---|
| Lihat / Tambah / Ubah / Hapus | `tempat_tidur.view/create/edit/delete` | Super Admin, Admin |

Middleware: `TempatTidurController.php:14-20`. Sidebar: `@can('tempat_tidur.view')`
di `layouts/app.blade.php:134-140`.

## 3. Bisnis Proses (Activity Diagram)

```mermaid
flowchart TD
    A[Buka /tempat_tidur] --> B[index: with kamar + pencarian manual]
    B --> C[create/edit: hanya kamar status=true]
    C --> D[TempatTidurRequest]
    D --> E{nomor unik per kamar?}
    E -- Tidak --> F[error validasi]
    E -- Ya --> G[store / update + flash success]
    B --> H[Hapus]
    H --> I{rawatInap()->exists()?}
    I -- Ya --> J[flash error: memiliki riwayat rawat inap]
    I -- Tidak --> K[hapus + success]
```

## 4. Use Case Diagram

```mermaid
flowchart LR
    A[Super Admin / Admin] --> UC1[Kelola tempat tidur]
    UC1 --> UC2[Pilih kamar aktif]
    UC1 --> UC3[Atur status tempat tidur]
    UC1 --> UC4[Cari berdasarkan kamar]
    B[Dashboard] --> UC5[Hitung okupansi tempat tidur]
```

## 5. Sequence Diagram

```mermaid
sequenceDiagram
    participant U as Admin
    participant C as TempatTidurController
    participant F as TempatTidurRequest
    participant M as TempatTidur
    U->>C: POST /tempat_tidur
    C->>F: validasi kamar_id exists + unique(kamar_id, nomor)
    F-->>C: validated()
    C->>M: create()
    M-->>C: tersimpan
    C-->>U: redirect tempat_tidur.index + success
```

## 6. Workflow Penggunaan

| Aksi | Alur | Redirect / flash |
|---|---|---|
| `index` | `TempatTidur::with('kamar')`; pencarian `nomor_tempat_tidur`, `status`, `orWhereHas('kamar')`; paginate (`:22-41`) | — |
| `create` | `Kamar::where('status', true)->orderBy('nama_kamar')->get()` (`:45`) | — |
| `store` | `TempatTidur::create(...)` | `success`: "Data tempat tidur berhasil ditambahkan." |
| `show` | `$tempat_tidur->load('kamar')` | — |
| `edit` | Sama seperti create (`:67`) | — |
| `update` | `$tempat_tidur->update(...)` | `success`: "Data tempat tidur berhasil diperbarui." |
| `destroy` | Guard `rawatInap()->exists()` (`:80-85`) | Error: "Tempat tidur tidak dapat dihapus karena memiliki riwayat rawat inap." / Sukses: "Data tempat tidur berhasil dihapus." |

## 7. Input & Output Data

| Field | Aturan (`TempatTidurRequest.php:15-41`) | Pesan kustom |
|---|---|---|
| `kamar_id` | `required`, `exists:kamar,id` | "Kamar wajib dipilih." / "Kamar tidak ditemukan." |
| `nomor_tempat_tidur` | `required`, `string`, `max:255`, `Rule::unique(...)->where('kamar_id', input('kamar_id'))`, `ignore` saat update | "Nomor tempat tidur wajib diisi." / "sudah digunakan pada kamar ini." |
| `status` | `required`, `Rule::in(['tersedia','terisi','perawatan'])` | default Laravel |

Output index: nomor, nama/kode kamar, status (badge). Output show: nomor,
nama/kode kamar via `optional()`, status.

## 8. Validasi & Aturan Bisnis

- Nomor unik **per kamar** (validasi + composite unique DB), sehingga nomor sama
  boleh di kamar berbeda; diuji di `Phase3Test.php:458-481`.
- `kamar_id` harus ada; create/edit hanya menawarkan kamar `status = true`.
- Status dibatasi 3 nilai enum.
- Guard hapus memakai `rawatInap()`; FK DB `restrictOnDelete`.
- Tidak ada sinkronisasi otomatis status dengan `rawat_inap`; status
  `terisi`/`perawatan` bisa diubah manual tanpa riwayat.
- Tidak ada pengecekan kapasitas kamar saat menambah tempat tidur.
- Bila kamar tersimpan sudah nonaktif, opsi edit tidak memuat kamar tersebut.

## 9. Relasi Database (ER Diagram)

```mermaid
erDiagram
    KAMAR ||--o{ TEMPAT_TIDUR : "kamar_id (restrictOnDelete)"
    TEMPAT_TIDUR ||--o{ RAWAT_INAP : "tempat_tidur_id (restrictOnDelete)"
```

Skema (`2026_11_11_210002_create_tempat_tidur_table.php.php:12-33`): `id`,
`kamar_id` FK restrict, `nomor_tempat_tidur`, enum `status default tersedia`,
timestamps, `unique(kamar_id, nomor_tempat_tidur)`. Index
`tempat_tidur_nomor_index` di `2026_11_24_180200_add_search_indexes_to_master_tables.php:19`.
Model: `app/Models/TempatTidur.php:9-27`.

## 10. Model / Controller / Route / View / FormRequest

| Aksi | Method | URI | Nama route | Middleware | Controller → view |
|---|---|---|---|---|---|
| index | GET | `/tempat_tidur` | `tempat_tidur.index` | `permission:tempat_tidur.view` | `pages.tempat_tidur.index` |
| create | GET | `/tempat_tidur/create` | `tempat_tidur.create` | `permission:tempat_tidur.create` | `pages.tempat_tidur.create` |
| store | POST | `/tempat_tidur` | `tempat_tidur.store` | `permission:tempat_tidur.create` | redirect |
| show | GET | `/tempat_tidur/{tempat_tidur}` | `tempat_tidur.show` | `permission:tempat_tidur.view` | `pages.tempat_tidur.show` |
| edit | GET | `/tempat_tidur/{tempat_tidur}/edit` | `tempat_tidur.edit` | `permission:tempat_tidur.edit` | `pages.tempat_tidur.edit` |
| update | PUT/PATCH | `/tempat_tidur/{tempat_tidur}` | `tempat_tidur.update` | `permission:tempat_tidur.edit` | redirect |
| destroy | DELETE | `/tempat_tidur/{tempat_tidur}` | `tempat_tidur.destroy` | `permission:tempat_tidur.delete` | redirect |

Route: `routes/web.php:21,30`.

## 11. Panduan Penggunaan Langkah demi Langkah

1. Buka **Master Data → Tempat Tidur**.
2. Cari berdasarkan nomor, status, nama kamar, atau kode kamar.
3. Klik **Tambah Tempat Tidur**, pilih kamar aktif, isi nomor unik per kamar, dan status.
4. Simpan; data tampil beserta nama dan kode kamar.
5. Ubah status menjadi `terisi` atau `perawatan` bila diperlukan (manual).
6. Hapus hanya bila tidak ada riwayat rawat inap pada tempat tidur tersebut.

## 12. Status Implementasi & Catatan Pengembangan

- **SELESAI**: CRUD, validasi composite unique, guard hapus, test
  `Phase3Test.php:414-481`.
- Utang teknis: migration `.php.php`; tidak ada sinkronisasi status dengan
  rawat inap; tidak ada pengecekan kapasitas kamar; tidak ada soft delete/
  transaction/API/audit log.

## 13. Referensi Sumber

- `routes/web.php:21,30`; `app/Http/Controllers/TempatTidurController.php:14-91`
- `app/Http/Requests/TempatTidurRequest.php:10-41`; `app/Models/TempatTidur.php:9-27`
- `database/migrations/2026_11_11_210002_create_tempat_tidur_table.php.php:12-33`
- `resources/views/pages/tempat_tidur/{index,create,show,edit}.blade.php`
- `resources/views/layouts/app.blade.php:134-140`
- `tests/Feature/Phase3Test.php:414-481`
