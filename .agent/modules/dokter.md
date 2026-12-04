# Modul Dokter

> Status: **SELESAI**
> Sumber kebenaran: source code aktual `C:\xampp\htdocs\management-rumah_sakit`.
> Induk: [`blueprint.md`](../blueprint.md) · Indeks: [`index.md`](index.md).

## 1. Deskripsi & Tujuan

Mengelola data dokter beserta relasi ke poli, spesialisasi, dan akun pengguna.
Data dokter menjadi master untuk jadwal, kunjungan, rekam medis, dan resep.
Bukti: `resources/views/pages/dokter/index.blade.php:3,6-7`,
`app/Http/Controllers/DokterController.php:24-106`.

## 2. Aktor & Hak Akses

| Aksi | Permission | Role pemilik |
|---|---|---|
| Lihat / Tambah / Ubah / Hapus | `dokter.view/create/edit/delete` | Super Admin, Admin |

Middleware: `DokterController.php:18-21`. Role `Dokter` **tidak** memiliki
`dokter.view` (`RolePermissionSeeder.php:61-64`); `Phase2Test.php:76` membuktikan 403.
Sidebar: `@can('dokter.view')` di `layouts/app.blade.php:102-108`.

## 3. Bisnis Proses (Activity Diagram)

```mermaid
flowchart TD
    A[Buka /dokter] --> B[index: with poli & spesialisasi + pencarian manual]
    B --> C[create: opsi poli/spesialisasi aktif + user belum terhubung]
    C --> D[DokterRequest]
    D --> E[store: sinkronisasi spesialisasi_id → teks spesialisasi]
    E --> F[redirect dokter.index + success]
    B --> G[Ubah data]
    G --> H[update: sinkronisasi ulang spesialisasi]
    B --> I[Hapus]
    I --> J{kunjungan()->exists()?}
    J -- Ya --> K[flash error: sudah memiliki riwayat kunjungan]
    J -- Tidak --> L[hapus + success; jadwal ikut cascade]
```

## 4. Use Case Diagram

```mermaid
flowchart LR
    A[Super Admin / Admin] --> UC1[Kelola data dokter]
    UC1 --> UC2[Hubungkan ke poli]
    UC1 --> UC3[Hubungkan ke spesialisasi]
    UC1 --> UC4[Hubungkan ke akun pengguna]
    UC1 --> UC5[Lihat daftar & cari dokter]
```

## 5. Sequence Diagram

```mermaid
sequenceDiagram
    participant U as Admin
    participant C as DokterController
    participant F as DokterRequest
    participant S as Spesialisasi
    participant M as Dokter
    U->>C: POST /dokter
    C->>F: validasi poli_id, spesialisasi_id, user_id unik, no_sip unik
    F-->>C: validated()
    C->>S: value('nama_spesialisasi') dari spesialisasi_id
    S-->>C: nama atau null
    C->>C: validated['spesialisasi'] = nama
    C->>M: create()
    M-->>C: tersimpan
    C-->>U: redirect dokter.index + success
```

## 6. Workflow Penggunaan

| Aksi | Alur | Redirect / flash |
|---|---|---|
| `index` | `Dokter::with(['poli','spesialisasi'])`; pencarian manual `nama_dokter`, `no_sip`, `orWhereHas('poli')`, `orWhereHas('spesialisasi')`; `paginate(10)->withQueryString()` (`:24-42`) | — |
| `create` | Poli & spesialisasi aktif; user yang belum terhubung ke dokter lain (`:44-53`) | — |
| `store` | Sinkronisasi teks spesialisasi (`:59-62`), `create()` (`:64`) | `dokter.index`, `success`: "Data dokter berhasil ditambahkan." |
| `show` | `load(['poli','spesialisasi','user'])` (`:66-71`) | — |
| `edit` | Opsi aktif + user belum terhubung, akun dokter sendiri tetap tersedia (`:77-88`) | — |
| `update` | Sinkronisasi ulang (`:94-97`), `update()` (`:99`) | `success`: "Data dokter berhasil diperbarui." |
| `destroy` | Guard `kunjungan()->exists()` (`:95-106`) | Error: "Dokter tidak dapat dihapus karena sudah memiliki riwayat kunjungan." / Sukses: "Data dokter berhasil dihapus." |

Catatan: modul ini **tidak** memakai trait `HasSearch`.

## 7. Input & Output Data

| Field | Aturan (`DokterRequest.php:24-34`) | Pesan kustom |
|---|---|---|
| `poli_id` | `required`, `exists:poli,id` | "Poli wajib dipilih." / "Poli tidak ditemukan." |
| `spesialisasi_id` | `nullable`, `exists:spesialisasi,id` | tidak ada |
| `user_id` | `nullable`, `exists:users,id`, `Rule::unique('dokter','user_id')` + `ignore($route('dokter'))` saat update (`DokterRequest.php:17-29`) | "Akun pengguna tidak ditemukan." / "Akun pengguna ini sudah terhubung dengan dokter lain." (`:44-45`) |
| `nama_dokter` | `required`, `string`, `max:255` | "Nama dokter wajib diisi." |
| `no_sip` | `required`, `string`, `max:255`, `unique` | "Nomor SIP wajib diisi." / "sudah digunakan." |
| `spesialisasi` | `nullable`, `string`, `max:255` | tidak ada (nilai selalu ditimpa controller) |
| `no_telepon` | `nullable`, `string`, `max:20` | tidak ada |
| `alamat` | `nullable`, `string` | tidak ada |
| `status` | `required`, `boolean` | tidak ada |

Output index: nama, poli, spesialisasi label, no. SIP, telepon, status.
Output show: nama, no. SIP, poli, spesialisasi (`spesialisasiLabel()`), telepon,
email akun, status, alamat.

## 8. Validasi & Aturan Bisnis

- `no_sip` unik dengan `ignore($route('dokter'))` saat update (`:17-22`).
- Opsi UI hanya poli/spesialisasi `status=true`; `MasterDataSeeder.php:14-23,26-36`
  mengisi 8 poli dan 9 spesialisasi aktif. Validasi tetap hanya `exists`
  (tidak mengecek status).
- `user_id` unik di DB (`create_dokter_table.php:19-23`) **dan** ditegakkan di
  FormRequest (`DokterRequest.php:19,23,29`); duplikat ditolak sebelum query
  dengan pesan Bahasa Indonesia, bukan `UniqueConstraintViolationException`.
  Saat update, `ignore()` mempertahankan akun milik dokter itu sendiri.
- Sinkronisasi: `spesialisasi_id` disimpan sebagai FK dan kolom teks lama
  `spesialisasi` diisi dari `nama_spesialisasi`; bila FK kosong, teks di-null-kan
  (`DokterController.php:56-58,85-87`).
- `spesialisasiLabel()` mengutamakan nama relasi, lalu fallback teks, lalu `-`
  (`Dokter.php:40-50`).
- Guard hapus hanya memeriksa `kunjungan`. `jadwal_dokter` akan cascade,
  sedangkan `rekam_medis`/`resep` memiliki `restrict` dan dapat memicu error DB.
- UI create/edit hanya menawarkan akun berole `Dokter` yang belum terhubung ke
  dokter lain (`DokterController.php:110-136`). FormRequest belum memvalidasi
  role, jadi request langsung masih bisa mengirim `user_id` akun non-Dokter.

## 9. Relasi Database (ER Diagram)

```mermaid
erDiagram
    POLI ||--o{ DOKTER : "poli_id (restrict)"
    SPESIALISASI ||--o{ DOKTER : "spesialisasi_id (nullable, nullOnDelete)"
    USERS ||--o| DOKTER : "user_id (nullable, unique, nullOnDelete)"
    DOKTER ||--o{ JADWAL_DOKTER : "dokter_id (cascade)"
    DOKTER ||--o{ KUNJUNGAN : "dokter_id (restrict)"
    DOKTER ||--o{ REKAM_MEDIS : "dokter_id (restrict)"
    DOKTER ||--o{ RESEP : "dokter_id (restrict)"
```

Skema `dokter` (`2026_11_11_141313_create_dokter_table.php:12-33`) dan
`2026_11_24_180100_add_spesialisasi_id_to_dokter_table.php:13-31` (FK + backfill
dari teks lama, `:50-88`). Model: `app/Models/Dokter.php:9-60` — tidak ada cast
`status => boolean` (inkonsisten dengan master lain).

## 10. Model / Controller / Route / View / FormRequest

| Aksi | Method | URI | Nama route | Middleware | Controller → view |
|---|---|---|---|---|---|
| index | GET | `/dokter` | `dokter.index` | `permission:dokter.view` | `pages.dokter.index` |
| create | GET | `/dokter/create` | `dokter.create` | `permission:dokter.create` | `pages.dokter.create` |
| store | POST | `/dokter` | `dokter.store` | `permission:dokter.create` | redirect |
| show | GET | `/dokter/{dokter}` | `dokter.show` | `permission:dokter.view` | `pages.dokter.show` |
| edit | GET | `/dokter/{dokter}/edit` | `dokter.edit` | `permission:dokter.edit` | `pages.dokter.edit` |
| update | PUT/PATCH | `/dokter/{dokter}` | `dokter.update` | `permission:dokter.edit` | redirect |
| destroy | DELETE | `/dokter/{dokter}` | `dokter.destroy` | `permission:dokter.delete` | redirect |

Route: `routes/web.php:26` dalam grup `auth` (`:21`).

## 11. Panduan Penggunaan Langkah demi Langkah

1. Buka **Master Data → Dokter**.
2. Cari berdasarkan nama, nomor SIP, nama poli, atau nama spesialisasi.
3. Klik **Tambah Dokter**; pilih poli (wajib), spesialisasi opsional, akun pengguna opsional.
4. Isi nama dokter dan nomor SIP yang unik, status, telepon, dan alamat; klik **Simpan**.
5. Nomor spesialisasi pada kolom lama akan otomatis mengikuti nama master spesialisasi.
6. Lihat detail untuk memeriksa poli, spesialisasi, dan email akun yang terhubung.
7. Hapus hanya bila dokter belum memiliki riwayat kunjungan.

## 12. Status Implementasi & Catatan Pengembangan

- **SELESAI**: CRUD, pencarian lintas relasi, sinkronisasi spesialisasi, delete guard,
  validasi unik `user_id` dengan `ignore()` saat edit. Test: `Phase3Test.php:158-167`
  serta 3 test regresi `Phase3Test.php:169-281`; akses `Phase2Test.php:52-76`.
- **PERBAIKAN 2026-11-26**: `user_id` yang sudah dipakai tidak lagi memicu 500;
  form create/edit juga menyembunyikan akun terpakai. `spesialisasi_id` yang absen
  kini dibaca dengan `?? null` agar tidak `Undefined array key`
  (`DokterController.php:59,94`).
- **MASTER DATA 2026-11-26**: dropdown memuat 8 poli dan 9 spesialisasi aktif dari
  database; tidak ada opsi hardcoded. 3 test regresi master: `Phase3Test.php:283-412`.
- **AKUN DOKTER 2026-11-26**: dropdown Akun Pengguna hanya menampilkan akun role
  `Dokter` yang belum dipakai dokter lain; akun milik dokter yang sedang diedit
  tetap tampil meski role-nya berubah (`DokterController.php:110-136`). Akun
  `Doktertest` dipulihkan di `users` dengan role `Dokter` tanpa mengubah 8 akun lama.
  4 test regresi: `Phase3Test.php:624-727`.
- Utang teknis: dual-field `spesialisasi` (string lama) + `spesialisasi_id`;
  input `spesialisasi` diterima tapi diabaikan; mengosongkan FK ikut meng-null-kan
  teks lama; guard hapus tidak mengecek `jadwalDokter`, `rekamMedis`, `resep`;
  model tidak mencast `status`; tidak ada validasi role akun.
- Ketergantungan: modul jadwal/kunjungan/rekam medis/resep masih BELUM TERSEDIA / BELUM SELESAI.

## 13. Referensi Sumber

- `routes/web.php:21,26`; `app/Http/Controllers/DokterController.php:18-137`
- `app/Http/Requests/DokterRequest.php:15-51`; `app/Models/Dokter.php:9-60`
- `database/migrations/2026_11_11_141313_create_dokter_table.php:12-33`
- `database/migrations/2026_11_24_180100_add_spesialisasi_id_to_dokter_table.php:13-117`
- `resources/views/pages/dokter/{index,create,show,edit}.blade.php`
- `resources/views/layouts/app.blade.php:102-108`
- `tests/Feature/Phase2Test.php:52-76`; `tests/Feature/Phase3Test.php:158-727`
- `database/seeders/MasterDataSeeder.php:14-138`
