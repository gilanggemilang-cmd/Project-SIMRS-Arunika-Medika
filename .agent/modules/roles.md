# Modul Roles

> Status: **SELESAI**
> Sumber kebenaran: source code aktual `C:\xampp\htdocs\management-rumah_sakit`.
> Induk: [`blueprint.md`](../blueprint.md) · Indeks: [`index.md`](index.md).

## 1. Deskripsi & Tujuan

Manajemen role dan permission Spatie: membuat role dengan `guard_name = web`,
menetapkan kumpulan permission, serta melihat jumlah permission dan pengguna.
Tidak ada model Role lokal; controller memakai `Spatie\Permission\Models\Role`.
Bukti: `app/Http/Controllers/RoleController.php:22-95`.

## 2. Aktor & Hak Akses

| Aksi | Permission | Role pemilik |
|---|---|---|
| Lihat / Tambah / Ubah | `roles.view/create/edit` | Super Admin, Admin |
| Hapus | `roles.delete` | Super Admin saja (Admin tidak memilikinya) |

Middleware: `RoleController.php:14-20`. `RolePermissionSeeder.php:53-56`
menghapus `roles.delete` dari Admin. Sidebar: `@can('roles.view')` di
`layouts/app.blade.php:187-193`.

## 3. Bisnis Proses (Activity Diagram)

```mermaid
flowchart TD
    A[Buka /roles] --> B[index: withCount permissions & users]
    B --> C[Tambah role]
    C --> D[RoleRequest: nama unik + permission array]
    D --> E[Role::create guard web + syncPermissions]
    E --> F[success]
    B --> G[Ubah: hanya nama + syncPermissions]
    G --> H[success]
    B --> I[Hapus]
    I --> J{nama === Super Admin?}
    J -- Ya --> K[error: role Super Admin tidak dapat dihapus]
    J -- Tidak --> L{masih dipakai user?}
    L -- Ya --> M[error: masih digunakan oleh pengguna]
    L -- Tidak --> N[hapus + success]
```

## 4. Use Case Diagram

```mermaid
flowchart LR
    A[Super Admin] --> UC1[Kelola role]
    B[Admin] --> UC2[Lihat/tambah/ubah role]
    A --> UC3[Hapus role]
    A --> UC4[Atur permission]
    B --> UC4
    UC4 --> P[59 permission guard web]
```

## 5. Sequence Diagram

```mermaid
sequenceDiagram
    participant U as Admin
    participant C as RoleController
    participant F as RoleRequest
    participant R as Spatie Role
    U->>C: PUT /roles/{role}
    C->>F: validasi nama unik + permissions exists
    F-->>C: validated()
    C->>R: update(['name'])
    C->>R: syncPermissions(permissions)
    R-->>C: tersimpan
    C-->>U: redirect roles.index + success
```

## 6. Workflow Penggunaan

| Aksi | Alur | Redirect / flash |
|---|---|---|
| `index` | `Role::withCount(['permissions','users'])`, `applySearch(['name'])`, paginate (`:22-29`) | — |
| `create` | `Permission::orderBy('name')->get(['id','name'])` (`:31-35`) | — |
| `store` | `Role::create(['name'=>..., 'guard_name'=>'web'])` (`:43-46`) + `syncPermissions` | `success`: "Role berhasil ditambahkan." |
| `show` | `load(['permissions','users'])` | — |
| `edit` | Permission list + selected permissions | — |
| `update` | Hanya `name` di-update (`:72`), lalu `syncPermissions` (`:73`) | `success`: "Role berhasil diperbarui." |
| `destroy` | Guard nama `'Super Admin'` (`:81-84`) + `users()->count() > 0` (`:86-89`) | Error: "Role Super Admin tidak dapat dihapus." / "Role tidak dapat dihapus karena masih digunakan oleh pengguna." / Sukses: "Role berhasil dihapus." |

## 7. Input & Output Data

| Field | Aturan (`RoleRequest.php:15-39`) | Pesan kustom |
|---|---|---|
| `name` | `required`, `string`, `max:255`, `Rule::unique('roles','name')->where('guard_name','web')` + `ignore` saat update | "Nama role wajib diisi." / "sudah digunakan." |
| `permissions` | `nullable`, `array` | default |
| `permissions.*` | `required`, `string`, `exists:permissions,name,guard_name,web` | "Salah satu permission tidak ditemukan." |

Output index: nama role, jumlah permission, jumlah pengguna, dibuat. Output
show: nama, guard, jumlah pengguna, jumlah permission, daftar permission.
Form select multiple `name="permissions[]"`.

## 8. Validasi & Aturan Bisnis

- Nama role unik per guard `web` (DB + FormRequest).
- Role baru dibuat eksplisit dengan `guard_name = 'web'` (`RoleController.php:45`).
- `syncPermissions()` **mengganti** seluruh permission.
- Role `Super Admin` tidak bisa dihapus — guard berbasis nama hardcoded.
- Role yang masih dipakai user tidak bisa dihapus (guard aplikasi; FK pivot cascade).
- **Risiko:** role Super Admin masih bisa di-rename lewat `update()` (`:72`), sehingga
  proteksi dapat dihindari; sama dengan guard "Super Admin terakhir" di modul Users.
- Tidak ada proteksi agar `dashboard.view` atau permission inti tidak dicabut.
- `users.manage` dan `roles.manage` di-seed tetapi tidak dipakai controller.

## 9. Relasi Database (ER Diagram)

```mermaid
erDiagram
    ROLES ||--o{ ROLE_HAS_PERMISSIONS : "role_id (cascade)"
    PERMISSIONS ||--o{ ROLE_HAS_PERMISSIONS : "permission_id (cascade)"
    ROLES ||--o{ MODEL_HAS_ROLES : "role_id (cascade)"
    USERS ||--o{ MODEL_HAS_ROLES : "model_id"
    USERS ||--o{ MODEL_HAS_PERMISSIONS : "model_id"
```

Tabel: `2026_11_24_090513_create_permission_tables.php:23-112` — `roles` unique
`(name, guard_name)`, `permissions` unique `(name, guard_name)`, pivot dengan FK
`onDelete('cascade')`, cache permission dihapus setelah migrasi (`:114-116`).
Jumlah aktual: 59 permission, 7 role (`RolePermissionSeeder.php:14-88`).

## 10. Model / Controller / Route / View / FormRequest

| Aksi | Method | URI | Nama route | Middleware | Controller → view |
|---|---|---|---|---|---|
| index | GET | `/roles` | `roles.index` | `permission:roles.view` | `pages.roles.index` |
| create | GET | `/roles/create` | `roles.create` | `permission:roles.create` | `pages.roles.create` |
| store | POST | `/roles` | `roles.store` | `permission:roles.create` | redirect |
| show | GET | `/roles/{role}` | `roles.show` | `permission:roles.view` | `pages.roles.show` |
| edit | GET | `/roles/{role}/edit` | `roles.edit` | `permission:roles.edit` | `pages.roles.edit` |
| update | PUT/PATCH | `/roles/{role}` | `roles.update` | `permission:roles.edit` | redirect |
| destroy | DELETE | `/roles/{role}` | `roles.destroy` | `permission:roles.delete` | redirect |

Route: `routes/web.php:21,33`.

## 11. Panduan Penggunaan Langkah demi Langkah

1. Buka **Pengelolaan → Role**.
2. Cari berdasarkan nama role.
3. Klik **Tambah Role**, isi nama unik dan centang permission yang diperlukan.
4. Simpan; role langsung tersedia untuk dipilih di modul Users.
5. Ubah nama/permission lewat ikon pensil; seluruh permission lama diganti oleh pilihan baru.
6. Lihat detail untuk memeriksa daftar permission dan jumlah pengguna.
7. Hapus hanya bila bukan `Super Admin` dan tidak dipakai pengguna mana pun.

## 12. Status Implementasi & Catatan Pengembangan

- **SELESAI**: CRUD, sync permission, guard hapus. Test `Phase3Test.php:570-602`.
- Utang teknis/risiko: proteksi Super Admin berbasis nama dapat dihindari via rename;
  tidak ada proteksi pencabutan permission inti; `users.manage`/`roles.manage`
  tidak dipakai; `syncPermissions()` tanpa hierarki memungkinkan eskalasi.
  Rencana hardening: M7 (blueprint Bab 19).
- Seeder bersifat replay: `syncPermissions()` di `RolePermissionSeeder.php:87`
  akan menimpa perubahan permission manual bila seeder dijalankan ulang.

## 13. Referensi Sumber

- `routes/web.php:21,33`; `app/Http/Controllers/RoleController.php:8,14-95`
- `app/Http/Requests/RoleRequest.php:10-39`
- `database/seeders/RolePermissionSeeder.php:14-107`
- `database/migrations/2026_11_24_090513_create_permission_tables.php:23-116`
- `resources/views/pages/roles/{index,create,show,edit}.blade.php`
- `resources/views/layouts/app.blade.php:187-193`
- `tests/Feature/Phase3Test.php:570-602`
