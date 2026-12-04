# Modul Autentikasi (Login / Logout)

> Status: **SELESAI**
> Sumber kebenaran: source code aktual `C:\xampp\htdocs\management-rumah_sakit`.
> Induk: [`blueprint.md`](../blueprint.md) · Indeks: [`index.md`](index.md).
> Snapshot lama `.phpunit.result.cache` (2026-11-24 22:40) mencatat failure
> pada test login; sudah dijalankan ulang dan lulus pada 2026-11-26.

## 1. Deskripsi & Tujuan

Autentikasi berbasis session guard `web` untuk petugas SIMRS: menampilkan form
login, memverifikasi kredensial, mengingat sesi bila diminta, mengarahkan ke
halaman yang dituju atau dashboard, serta menginvalidasi sesi saat logout.
Tidak ada registrasi publik, forgot/reset password, atau verifikasi email.
Bukti: `app/Http/Controllers/Auth/LoginController.php:10-46`,
`resources/views/auth/login.blade.php:1-110`.

## 2. Aktor & Hak Akses

| Aktor | Aksi | Middleware / bukti |
|---|---|---|
| Tamu | Melihat form login | `guest` pada `showLoginForm` — `LoginController.php:14` |
| Tamu / user login | Mengirim kredensial | `throttle:5,1` pada `login` — `LoginController.php:15` |
| User terautentikasi | Logout | `auth` pada route `logout` — `routes/web.php:19` |
| Semua 7 role | Redirect ke dashboard yang sama | `redirect()->intended(route('dashboard'))` — `:30` |

Tidak ada redirect per role, tidak ada Policy, dan tidak ada `Gate::define`.
Alias middleware Spatie terdaftar di `bootstrap/app.php:16-24`, guest dialihkan
ke `route('login')` di `bootstrap/app.php:23`.

## 3. Bisnis Proses (Activity Diagram)

```mermaid
flowchart TD
    A[Tamu] --> B[GET /login · middleware guest]
    B --> C[Form login: email, password, remember]
    C --> D[POST /login · throttle 5/menit]
    D --> E[LoginRequest validasi]
    E --> F{Auth::attempt berhasil?}
    F -- Tidak --> G[back + withErrors email · onlyInput email]
    G --> C
    F -- Ya --> H[session regenerate]
    H --> I[redirect intended / dashboard]
    I --> J[POST /logout · auth]
    J --> K[invalidate + regenerateToken → /login]
```

## 4. Use Case Diagram

```mermaid
flowchart LR
    T[Tamu] --> UC1[Melihat form login]
    T --> UC2[Masuk dengan email & kata sandi]
    T --> UC3[Mengaktifkan remember me]
    P[Petugas login] --> UC4[Logout]
    UC2 --> D[Dashboard]
```

Catatan: `remember` hanya diteruskan sebagai boolean ke `Auth::attempt`; tidak
ada halaman kelola sesi/perangkat.

## 5. Sequence Diagram

```mermaid
sequenceDiagram
    participant U as Petugas
    participant R as routes/web.php
    participant C as LoginController
    participant F as LoginRequest
    participant A as Auth (guard web)
    U->>R: POST /login
    R->>C: login()
    C->>F: validasi email/password/remember
    F-->>C: data tervalidasi
    C->>A: attempt(credentials, remember)
    A-->>C: true / false
    alt Berhasil
        C->>C: session()->regenerate()
        C-->>U: redirect intended / dashboard
    else Gagal
        C-->>U: back + error "Email atau kata sandi ... salah."
    end
```

## 6. Workflow Penggunaan

1. `GET /login` → `showLoginForm()` → view `auth.login`.
2. User mengisi `email`, `password`, opsional checkbox `remember` (`login.blade.php:69-106`).
3. `POST /login` melewati `LoginRequest`, lalu `Auth::attempt($credentials, $request->boolean('remember'))`
   (`LoginController.php:25-27`).
4. Sukses: `session()->regenerate()` (`:28`) → `redirect()->intended(route('dashboard'))` (`:30`).
5. Gagal: `back()->withErrors(['email' => 'Email atau kata sandi yang Anda masukkan salah.'])->onlyInput('email')`
   (`:33-35`); password tidak dikembalikan ke form.
6. Logout: `Auth::guard('web')->logout()` (`:40`), `session()->invalidate()` (`:42`),
   `regenerateToken()` (`:43`) → redirect `login` (`:45`).

## 7. Input & Output Data

| Field | Aturan (`LoginRequest.php:14-30`) | Pesan kustom | Tampilan |
|---|---|---|---|
| `email` | `required`, `email` | "Email wajib diisi." / "Format email tidak valid." | `type=email`, `old('email')`, `autocomplete=username` |
| `password` | `required`, `string` | "Kata sandi wajib diisi." | `type=password`, toggle show/hide via Alpine |
| `remember` | `nullable`, `boolean` | default Laravel | checkbox `name="remember" value="1"` |

Output: session + redirect (bukan JSON/API). `authorize()` FormRequest selalu `true`
(`:10-13`); otorisasi bergantung pada middleware.

## 8. Validasi & Aturan Bisnis

- Throttle 5 percobaan/menit hanya pada POST `/login` (`LoginController.php:15`).
- Kredensial diverifikasi guard `web` dengan provider Eloquent `User`
  (`config/auth.php:40-45`); kata sandi di-hash via cast `hashed` (`User.php:46-52`).
- `session()->regenerate()` saat login mencegah session fixation.
- Logout mengganti token CSRF.
- Tidak ada verifikasi email: import `MustVerifyEmail` dikomentari (`User.php:8`).
- Tabel `password_reset_tokens` ada di migrasi bawaan, tetapi **tidak ada**
  route/controller yang memakainya.
- POST `/login` **tidak** memakai middleware `guest` (hanya GET login yang memakainya).

## 9. Relasi Database (ER Diagram)

```mermaid
erDiagram
    USERS ||--o{ SESSIONS : "user_id (nullable, index)"
    USERS ||--o| DOKTER : "user_id (nullable, unique, nullOnDelete)"
    USERS ||--o| PERAWAT : "user_id (nullable, unique, nullOnDelete)"
```

Tabel `users`: `id`, `name`, `email` unique, `email_verified_at` nullable,
`password`, `rememberToken()`, timestamps — `database/migrations/0001_01_01_000000_create_users_table.php:14-22`.
Tabel `sessions` didefinisikan dua kali: migration bawaan `:30-37` dan
`2026_11_24_090600_create_sessions_table.php:9-23` (idempoten dengan `Schema::hasTable`).

## 10. Model / Controller / Route / View / FormRequest

| Aksi | Method | URI | Nama route | Middleware | Controller → output |
|---|---|---|---|---|---|
| Form login | GET | `/login` | `login` | `guest` (controller) | `showLoginForm` → `auth.login` |
| Proses login | POST | `/login` | `login.attempt` | `throttle:5,1` | `login` → intended / dashboard |
| Logout | POST | `/logout` | `logout` | `auth` | `logout` → `login` |

- Controller: `app/Http/Controllers/Auth/LoginController.php`
- FormRequest: `app/Http/Requests/LoginRequest.php`
- View: `resources/views/auth/login.blade.php` (berdiri sendiri, tidak extends layout)
- Layout logout: `resources/views/layouts/app.blade.php:282-289` (POST + `@csrf`)

## 11. Panduan Penggunaan Langkah demi Langkah

1. Buka `/login` (guest akan otomatis diarahkan ke sini bila mengakses halaman terlindungi).
2. Masukkan email yang terdaftar dan kata sandi.
3. Centang "Ingat saya" bila ingin sesi dipertahankan.
4. Klik **Masuk**; berhasil → dashboard, gagal → pesan kesalahan di dalam form.
5. Klik avatar → **Keluar** untuk logout; sesi diinvalidasi dan token CSRF diganti.

## 12. Status Implementasi & Catatan Pengembangan

- **SELESAI** secara fungsional. Test: `tests/Feature/Phase2Test.php:21-50`,
  `tests/Feature/LoginRedesignTest.php:10-74`.
- **TERVERIFIKASI 2026-11-26**: seluruh test login lulus saat suite dijalankan
  ulang (`php artisan test`: 39 passed). Failure pada snapshot 2026-11-24 22:40
  tidak terulang, sehingga label `PERLU VERIFIKASI` dicabut.
- **BELUM TERSEDIA**: register, forgot/reset password, email verification,
  middleware `guest` pada POST login, API guard/Sanctum, 2FA, audit login,
  test throttle, test CSRF login.
- Rencana terkait: M0 (verifikasi test) dan M7 (hardening) — lihat blueprint Bab 19.

## 13. Referensi Sumber

- `routes/web.php:17-19`; `bootstrap/app.php:16-24`
- `app/Http/Controllers/Auth/LoginController.php:10-46`
- `app/Http/Requests/LoginRequest.php:14-30`
- `resources/views/auth/login.blade.php:1-110`; `resources/views/layouts/app.blade.php:282-289`
- `app/Models/User.php:8,36-52`; `config/auth.php:18-21,40-45`
- `database/migrations/0001_01_01_000000_create_users_table.php:14-37`
- `database/migrations/2026_11_24_090600_create_sessions_table.php:9-23`
- `.phpunit.result.cache:1` (diperbarui oleh `php artisan test` 2026-11-26)
