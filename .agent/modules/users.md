# Modul Users (Pengguna)

> Status: **SELESAI**
> Sumber kebenaran: source code aktual `C:\xampp\htdocs\management-rumah_sakit`.
> Induk: [`blueprint.md`](../blueprint.md) · Indeks: [`index.md`](index.md).

## 1. Deskripsi & Tujuan

Manajemen akun petugas: nama, email, kata sandi (hash otomatis), dan penetapan
satu atau lebih role Spatie. Halaman detail juga menampilkan permission langsung
per user. Bukti: `app/Http/Controllers/UserController.php:22-103`,
`app/Models/User.php:15-67`.

## 2. Aktor & Hak Akses

| Aksi | Permission | Role pemilik |
|---|---|---|
| Lihat / Tambah / Ubah | `users.view/create/edit` | Super Admin, Admin |
| Hapus | `users.delete` | Super Admin saja (Admin tidak memilikinya) |

Middleware: `UserController.php:14-20`. `RolePermissionSeeder.php:53-56`
menghapus `users.delete` dari Admin. Sidebar: `@can('users.view')` di
`layouts/app.blade.php:179-185`.

## 3. Bisnis Proses (Activity Diagram)

```mermaid
flowchart TD
    A[Buka /users] --> B[index: with roles + applySearch]
    B --> C[create: pilih minimal satu role]
    C --> D[UserRequest]
    D --> E[User::create + syncRoles]
    E --> F[redirect users.index + success]
    B --> G[update: password kosong → tidak diubah]
    G --> H[syncRoles + success]
    B --> I[Hapus]
    I --> J{akun sendiri?}
    J -- Ya --> K[error: tidak dapat menghapus akun yang sedang digunakan]
    J -- Tidak --> L{Super Admin terakhir?}
    L -- Ya --> M[error: Super Admin terakhir tidak dapat dihapus]
    L -- Tidak --> N[hapus + success]
```

## 4. Use Case Diagram

```mermaid
flowchart LR
    A[Super Admin] --> UC1[Kelola akun]
    B[Admin] --> UC2[Lihat/tambah/ubah akun]
    A --> UC3[Hapus akun]
    A --> UC4[Berikan role]
    B --> UC4
    UC4 --> R[Role Spatie · guard web]
```

## 5. Sequence Diagram

```mermaid
sequenceDiagram
    participant U as Admin
    participant C as UserController
    participant F as UserRequest
    participant M as User
    U->>C: PUT /users/{user}
    C->>F: validasi email unik, password opsional, roles minimal 1
    F-->>C: validated()
    C->>C: unset password bila kosong
    C->>M: update()
    C->>M: syncRoles(roles)
    M-->>C: tersimpan
    C-->>U: redirect users.index + success
```

## 6. Workflow Penggunaan

| Aksi | Alur | Redirect / flash |
|---|---|---|
| `index` | `User::with('roles')`, `applySearch(['name','email'])`, paginate; `Role::orderBy('name')` (`:22-31`) | — |
| `create` | Kirim semua role ke view (`:33-37`) | — |
| `store` | Pisahkan `roles`, `unset`, `User::create`, `syncRoles` (`:39-47`) | `success`: "Pengguna berhasil ditambahkan." |
| `show` | `load(['roles','permissions'])` (`:49-53`) | — |
| `edit` | Role list + `selectedRoles` (`:55-62`) | — |
| `update` | Password kosong → `unset` (`:74-76`); `update` + `syncRoles` (`:78-79`) | `success`: "Pengguna berhasil diperbarui." |
| `destroy` | Guard self-delete (`:87-90`) + Super Admin terakhir (`:92-97`) | Error: "Anda tidak dapat menghapus akun yang sedang digunakan." / "Super Admin terakhir tidak dapat dihapus." / Sukses: "Pengguna berhasil dihapus." |

## 7. Input & Output Data

| Field | Aturan (`UserRequest.php:15-49`) | Pesan kustom |
|---|---|---|
| `name` | `required`, `string`, `max:255` | "Nama pengguna wajib diisi." |
| `email` | `required`, `email`, `max:255`, `unique` + `ignore` saat update | "Email wajib diisi." / "sudah terdaftar." |
| `password` | Create: `required`, `min:8`, `confirmed`; Update: `nullable`, `min:8`, `confirmed` | "Kata sandi wajib diisi." / "minimal 8 karakter." / "Konfirmasi tidak cocok." |
| `roles` | `required`, `array`, `min:1` | "Minimal satu role harus dipilih." |
| `roles.*` | `required`, `string`, `exists:roles,name,guard_name,web` | default Laravel |

Form select multiple `name="roles[]"`, `size=5` (Ctrl/Shift). Output index:
nama, email, role, tanggal dibuat. Output show: nama, email, role, permission
langsung, tanggal dibuat.

## 8. Validasi & Aturan Bisnis

- Email unik; password minimal 8 karakter + konfirmasi; cast `hashed`
  (`User.php:46-52`); `$hidden` menyembunyikan password & remember token (`:36-39`).
- Minimal satu role; role harus ada dengan `guard_name = web`.
- `syncRoles()` **mengganti** seluruh role (bukan append).
- Self-delete dilarang; Super Admin terakhir dilarang dihapus (berbasis nama hardcoded).
- **Risiko:** `UserRequest` menerima role apa pun tanpa hierarki → Admin
  (memiliki `users.edit`) dapat menaikkan privilege akun menjadi Super Admin.
- Tidak ada guard mencegah actor mengubah role dirinya sendiri.
- Tidak ada status akun/nonaktif; `MustVerifyEmail` masih dikomentari (`User.php:8`).
- Tidak ada UI mengelola permission langsung (hanya ditampilkan di show).
- FK `dokter.user_id`, `perawat.user_id`, `pembayaran.user_id` memakai `nullOnDelete`.

## 9. Relasi Database (ER Diagram)

```mermaid
erDiagram
    USERS ||--o{ MODEL_HAS_ROLES : "model_id (Spatie)"
    USERS ||--o{ MODEL_HAS_PERMISSIONS : "model_id (Spatie)"
    USERS ||--o| DOKTER : "user_id (nullable, unique, nullOnDelete)"
    USERS ||--o| PERAWAT : "user_id (nullable, unique, nullOnDelete)"
    USERS ||--o{ PEMBAYARAN : "user_id (nullable, nullOnDelete)"
```

Tabel `users`: `0001_01_01_000000_create_users_table.php:14-22`.
Tabel Spatie & pivot: `2026_11_24_090513_create_permission_tables.php:23-112`.
Model: `app/Models/User.php:13,18,54-67` (`HasRoles`, `dokter()`, `perawat()`,
`pembayaran()`).

## 10. Model / Controller / Route / View / FormRequest

| Aksi | Method | URI | Nama route | Middleware | Controller → view |
|---|---|---|---|---|---|
| index | GET | `/users` | `users.index` | `permission:users.view` | `pages.users.index` |
| create | GET | `/users/create` | `users.create` | `permission:users.create` | `pages.users.create` |
| store | POST | `/users` | `users.store` | `permission:users.create` | redirect |
| show | GET | `/users/{user}` | `users.show` | `permission:users.view` | `pages.users.show` |
| edit | GET | `/users/{user}/edit` | `users.edit` | `permission:users.edit` | `pages.users.edit` |
| update | PUT/PATCH | `/users/{user}` | `users.update` | `permission:users.edit` | redirect |
| destroy | DELETE | `/users/{user}` | `users.destroy` | `permission:users.delete` | redirect |

Route: `routes/web.php:21,32`.

## 11. Panduan Penggunaan Langkah demi Langkah

1. Buka **Pengelolaan → Pengguna**.
2. Cari berdasarkan nama atau email.
3. Klik **Tambah Pengguna**, isi nama, email, kata sandi + konfirmasi, lalu pilih minimal satu role.
4. Simpan; kata sandi otomatis di-hash.
5. Ubah data: biarkan kolom kata sandi kosong bila tidak ingin menggantinya.
6. Lihat detail untuk memeriksa role dan permission langsung.
7. Hapus hanya bila bukan akun sendiri dan bukan Super Admin terakhir.

## 12. Status Implementasi & Catatan Pengembangan

- **SELESAI**: CRUD, hash password, sync role, guard hapus. Test
  `Phase3Test.php:527-568` (termasuk hash & self-delete), akses `Phase2Test.php`.
- **PEMULIHAN 2026-11-26**: akun `Doktertest` (`users` id 9) dikembalikan dengan
  role `Dokter` saja lewat aksi sekali pakai; 8 akun lama dan role-nya tidak
  diubah, `RolePermissionSeeder` tidak dijalankan ulang. Test regresi akun
  dokter: `Phase3Test.php:624-727`.
- Utang teknis/risiko: eskalasi privilege via `syncRoles()` tanpa hierarki;
  proteksi Super Admin berbasis nama; tidak ada guard ubah role sendiri;
  tidak ada status aktif; tidak ada verifikasi email; permission `users.manage`
  tidak dipakai controller. Rencana hardening: M7 (blueprint Bab 19).

## 13. Referensi Sumber

- `routes/web.php:21,32`; `app/Http/Controllers/UserController.php:14-103`
- `app/Http/Requests/UserRequest.php:10-49`; `app/Models/User.php:8,13-67`
- `database/migrations/0001_01_01_000000_create_users_table.php:14-22`
- `database/migrations/2026_11_24_090513_create_permission_tables.php:23-112`
- `resources/views/pages/users/{index,create,show,edit}.blade.php`
- `resources/views/layouts/app.blade.php:179-185`
- `database/seeders/RolePermissionSeeder.php:47-107`
- `tests/Feature/Phase3Test.php:527-568`
