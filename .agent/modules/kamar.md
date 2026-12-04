# Modul Kamar

> Status: **SELESAI**
> Sumber kebenaran: source code aktual `C:\xampp\htdocs\management-rumah_sakit`.
> Induk: [`blueprint.md`](../blueprint.md) · Indeks: [`index.md`](index.md).

## 1. Deskripsi & Tujuan

Master data kamar rawat inap: kode, nama, kelas (`vip`, `kelas_1`, `kelas_2`,
`kelas_3`), kapasitas, tarif per hari, dan status aktif. Daftar menampilkan
jumlah tempat tidur yang terhubung. Bukti:
`app/Models/Kamar.php:10-19,30-48`, `app/Http/Controllers/KamarController.php:21-79`.

## 2. Aktor & Hak Akses

| Aksi | Permission | Role pemilik |
|---|---|---|
| Lihat / Tambah / Ubah / Hapus | `kamar.view/create/edit/delete` | Super Admin, Admin |

Middleware: `KamarController.php:13-19`. Role lain tidak memiliki permission
kamar. Sidebar: `@can('kamar.view')` di `layouts/app.blade.php:126-132`.

## 3. Bisnis Proses (Activity Diagram)

```mermaid
flowchart TD
    A[Buka /kamar] --> B[index: withCount tempatTidur + applySearch]
    B --> C[create/edit: opsi kelas dari Kamar::kelasOptions]
    C --> D[KamarRequest]
    D --> E[store / update + flash success]
    B --> F[Hapus]
    F --> G{tempatTidur()->exists()?}
    G -- Ya --> H[flash error: masih memiliki tempat tidur]
    G -- Tidak --> I[hapus + success]
```

## 4. Use Case Diagram

```mermaid
flowchart LR
    A[Super Admin / Admin] --> UC1[Kelola master kamar]
    UC1 --> UC2[Lihat jumlah tempat tidur]
    UC1 --> UC3[Atur kelas & tarif]
    B[Tempat Tidur] --> UC4[Terhubung ke kamar · modul terkait]
```

## 5. Sequence Diagram

```mermaid
sequenceDiagram
    participant U as Admin
    participant C as KamarController
    participant F as KamarRequest
    participant M as Kamar
    U->>C: POST /kamar
    C->>F: validasi kode unik, kelas, kapasitas, harga
    F-->>C: validated()
    C->>M: create()
    M-->>C: tersimpan
    C-->>U: redirect kamar.index + success
```

## 6. Workflow Penggunaan

| Aksi | Alur | Redirect / flash |
|---|---|---|
| `index` | `Kamar::withCount('tempatTidur')`, `applySearch(['kode_kamar','nama_kamar','kelas'])`, paginate (`:21-29`) | — |
| `create` | `Kamar::kelasOptions()` (`:31-34`) | — |
| `store` | `Kamar::create(...)` | `kamar.index`, `success`: "Data kamar berhasil ditambahkan." |
| `show` | `$kamar->load('tempatTidur')` | — |
| `edit` | `kelasOptions()` | — |
| `update` | `$kamar->update(...)` | `success`: "Data kamar berhasil diperbarui." |
| `destroy` | Guard `tempatTidur()->exists()` (`:70-73`) | Error: "Kamar tidak dapat dihapus karena masih memiliki tempat tidur." / Sukses: "Data kamar berhasil dihapus." |

## 7. Input & Output Data

| Field | Aturan (`KamarRequest.php:15-44`) | Pesan kustom |
|---|---|---|
| `kode_kamar` | `required`, `string`, `max:255`, `Rule::unique` + `ignore` saat update | "Kode kamar wajib diisi." / "sudah digunakan." |
| `nama_kamar` | `required`, `string`, `max:255` | "Nama kamar wajib diisi." |
| `kelas` | `required`, `Rule::in(['vip','kelas_1','kelas_2','kelas_3'])` | "Kelas kamar wajib dipilih." |
| `kapasitas` | `required`, `integer`, `min:1` | "Kapasitas minimal 1." |
| `harga_per_hari` | `required`, `numeric`, `min:0` | "Harga per hari harus berupa angka." |
| `status` | `required`, `boolean` | default Laravel |

Output index: kode, nama, kelas (badge via `kelas_label`), kapasitas, jumlah
tempat tidur (`tempat_tidur_count`), harga/hari, status. Output show: field
tersebut + daftar nomor tempat tidur (`pluck(...)->join(', ')`).

## 8. Validasi & Aturan Bisnis

- `kode_kamar` unik global; enum kelas dibatasi 4 nilai (DB + validasi).
- `kapasitas >= 1`, `harga_per_hari >= 0`, `status` boolean.
- Kamar tidak bisa dihapus selama masih punya tempat tidur (guard + FK `restrict`).
- `kelasLabel()` dipanggil sebagai method di view, padahal accessor juga tersedia
  (`Kamar.php:40-48`).
- Tidak ada validasi jumlah tempat tidur ≤ kapasitas; tidak ada guard saat
  menonaktifkan kamar yang masih terpakai.
- `withCount('tempatTidur')` menghitung semua status tanpa filter.

## 9. Relasi Database (ER Diagram)

```mermaid
erDiagram
    KAMAR ||--o{ TEMPAT_TIDUR : "kamar_id (restrictOnDelete)"
```

Skema `kamar` (`2026_11_11_210001_create_kamar_table.php.php:12-29`): `id`,
`kode_kamar` unique, `nama_kamar`, enum `kelas`, `kapasitas default 1`,
`harga_per_hari decimal(12,2) default 0`, `status boolean default true`, timestamps.
Model: `app/Models/Kamar.php:10-53`. Index `kamar_nama_kamar_index` ada di
`2026_11_24_180200_add_search_indexes_to_master_tables.php:12-22`.

## 10. Model / Controller / Route / View / FormRequest

| Aksi | Method | URI | Nama route | Middleware | Controller → view |
|---|---|---|---|---|---|
| index | GET | `/kamar` | `kamar.index` | `permission:kamar.view` | `pages.kamar.index` |
| create | GET | `/kamar/create` | `kamar.create` | `permission:kamar.create` | `pages.kamar.create` |
| store | POST | `/kamar` | `kamar.store` | `permission:kamar.create` | redirect |
| show | GET | `/kamar/{kamar}` | `kamar.show` | `permission:kamar.view` | `pages.kamar.show` |
| edit | GET | `/kamar/{kamar}/edit` | `kamar.edit` | `permission:kamar.edit` | `pages.kamar.edit` |
| update | PUT/PATCH | `/kamar/{kamar}` | `kamar.update` | `permission:kamar.edit` | redirect |
| destroy | DELETE | `/kamar/{kamar}` | `kamar.destroy` | `permission:kamar.delete` | redirect |

Route: `routes/web.php:21,29`.

## 11. Panduan Penggunaan Langkah demi Langkah

1. Buka **Master Data → Kamar**.
2. Cari berdasarkan kode, nama, atau kelas.
3. Klik **Tambah Kamar**, isi kode unik, nama, pilih kelas, kapasitas, tarif/hari, dan status.
4. Simpan; data tampil dengan jumlah tempat tidur yang terhubung.
5. Lihat detail untuk melihat daftar nomor tempat tidur.
6. Hapus hanya bila kamar tidak memiliki tempat tidur.

## 12. Status Implementasi & Catatan Pengembangan

- **SELESAI**: CRUD, validasi, permission, guard hapus, test `Phase3Test.php:414-456`.
- Utang teknis: migration `.php.php`; tidak ada pengecekan kapasitas; tidak ada
  guard menonaktifkan kamar terpakai; tidak ada test throttle/CSRF khusus modul.

## 13. Referensi Sumber

- `routes/web.php:21,29`; `app/Http/Controllers/KamarController.php:13-79`
- `app/Http/Requests/KamarRequest.php:10-44`; `app/Models/Kamar.php:10-53`
- `database/migrations/2026_11_11_210001_create_kamar_table.php.php:12-29`
- `resources/views/pages/kamar/{index,create,show,edit}.blade.php`
- `resources/views/layouts/app.blade.php:126-132`
- `tests/Feature/Phase3Test.php:414-456`
