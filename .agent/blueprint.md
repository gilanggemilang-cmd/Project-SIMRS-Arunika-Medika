# Blueprint Pengembangan SIMRS Arunika Medika

> Status dokumen: Rancangan yang telah disetujui untuk dijadikan pedoman pengembangan.
> Sumber kebenaran utama: kode aktual pada `C:\xampp\htdocs\management-rumah_sakit`.
> Analisis terakhir: 2026-11-26. Seluruh fakta di bawah berasal dari inspeksi source,
> bukan dari asumsi atau dokumentasi lama.
> Isi `.env` dan kredensial tidak pernah dicantumkan dalam dokumen ini.

## 0. Aturan penggunaan blueprint

1. **Kode aktual adalah sumber tunggal.** Jika blueprint bertentangan dengan kode,
   perbarui blueprint setelah perubahan kode disetujui — jangan mengarang fitur.
2. **Legenda status:**
   - `SELESAI` = ada route/controller/view/validasi/permission aktif dan terpakai.
   - `PERLU VERIFIKASI` = ada artefak perubahan terbaru atau kondisi test yang belum
     dikonfirmasi ulang; bukan klaim "sedang dikerjakan" tanpa bukti.
   - `BELUM TERSEDIA` = skema/model/permission ada, tetapi tidak ada implementasi
     route/controller/view yang aktif.
3. **Dilarang:** menghapus atau mengganti fitur yang sudah ada, menjalankan migration
   atau seeder yang mengubah data tanpa persetujuan eksplisit, menampilkan/menyalin
   isi `.env`, dan menulis fitur yang belum diimplementasikan seolah-olah sudah ada.
4. Setiap penambahan fitur baru wajib mengikuti checklist di Bab 12 dan Definition
   of Done di Bab 13.

### 0.1 Status tambahan (pelengkap legenda Bab 0)

Status berikut **ditambahkan** tanpa menghapus atau mengubah ketiga status di atas:

- `BELUM SELESAI` = sebagian artefak sudah ada (misalnya skema/model/permission
  atau controller stub), tetapi belum memenuhi Definition of Done di Bab 13.
  Contoh aktual: `JadwalDokterController` yang seluruh method-nya masih `//`.
- `SEDANG DIKERJAKAN` = pekerjaan dokumentasi/verifikasi sedang berlangsung pada
  sesi ini dan belum dinyatakan selesai. Status ini dipakai pada roadmap Bab 19.
- `RENCANA` = usulan tahap berikutnya; **bukan** fitur yang sudah tersedia di kode.

Hubungan antarstatus: `BELUM TERSEDIA` → `BELUM SELESAI` → `SELESAI`.
`PERLU VERIFIKASI` dapat melekat pada status mana pun bila bukti terakhir belum
dikonfirmasi ulang (contoh historis: snapshot 9 failure sebelum verifikasi ulang
2026-11-26; kini sudah dikonfirmasi lulus).

## 1. Identitas aplikasi & stack teknologi

| Item | Kondisi aktual |
|---|---|
| Nama | SIMRS Arunika Medika (RSAM) — `config/hospital.php:3-8` |
| Framework | Laravel 12.70.1, PHP 8.2.12 (`composer.json:9-12`, `composer.lock`) |
| Auth & RBAC | Session guard `web` + Spatie Laravel Permission 6.25.0 |
| Frontend | Blade murni + 9 anonymous component; Tailwind CSS v4; Alpine.js 3; Chart.js 4; Lucide; Vite 7 (`package.json:5-21`) |
| Tidak dipakai | Livewire, Inertia, Vue/React, Sanctum/Passport, Breeze/Jetstream |
| Testing | PHPUnit 11.5.57, SQLite `:memory:`, `RefreshDatabase` |
| Dokumentasi | `README.md` masih boilerplate Laravel; blueprint ini adalah panduan utama |

Bootstrapping Laravel 12 gaya baru di `bootstrap/app.php:10-27`: `withRouting(web,
commands, health: '/up')`, alias middleware Spatie `role`, `permission`,
`role_or_permission`, dan `redirectGuestsTo(route('login'))`. Tidak ada
`app/Http/Kernel.php` maupun `app/Http/Middleware/`.

## 2. Arsitektur & struktur folder

- **MVC klasik, controller "fat"**: Eloquent dipanggil langsung dari controller.
  Tidak ada `app/Services`, `Repositories`, `Actions`, `DTOs`, atau `Policies`.
- **Inventaris file (terverifikasi):** 18 model, 15 file controller (termasuk base
  `Controller.php`, `Auth/LoginController.php`, `Concerns/HasSearch.php`), 11
  FormRequest, 53 file Blade, 5 file test / 39 test method, 24 migration,
  3 seeder, 1 factory.
- `routes/` hanya berisi `web.php` (34 baris) dan `console.php`. Tidak ada
  `api.php`, `auth.php`, atau route yang dikomentari.
- Pola reuse penting:
  - `app/Http/Controllers/Concerns/HasSearch.php:5-27` — `searchTerm()` dari `?q=`
    dan `applySearch()` dengan `where/orWhere LIKE` (query binding, bukan raw SQL).
  - `app/Providers/AppServiceProvider.php:25-33` — `View::share('lowStockCount', …)`
    secara global, dilindungi `Schema::hasTable` + `try/catch`.
  - 9 komponen Blade bersama: `page-header`, `data-table`, `search-form`,
    `form-card`, `form-input`, `form-select`, `form-textarea`, `show-card`,
    `show-row`.

## 3. Inventaris fitur & status

| Fitur / modul | Status | Bukti |
|---|---|---|
| Login, logout, remember me, throttle 5/menit | SELESAI | `Auth/LoginController.php:12-46`, `LoginRequest.php`, `auth/login.blade.php` |
| Dashboard statistik & grafik | SELESAI | `DashboardController.php:23-135`, `pages/dashboard.blade.php` |
| CRUD: poli, pasien, dokter, perawat, spesialisasi, kamar, tempat_tidur, obat | SELESAI | `routes/web.php:24-31`; controller + FormRequest + 4 view per modul |
| Manajemen user & role (Spatie) | SELESAI | `UserController.php`, `RoleController.php`, `users/*`, `roles/*` |
| RBAC 59 permission + 7 role + akun demo | SELESAI | `RolePermissionSeeder.php:14-107` |
| Sidebar dinamis per permission, dark mode | SELESAI | `layouts/app.blade.php:17-198,225-238` |
| Health check `/up` | SELESAI | framework, `bootstrap/app.php:14` |
| Login/dashboard setelah perubahan terakhir | SELESAI | artefak diubah 2026-11-24; cache lama mencatat 9 failure, dijalankan ulang 2026-11-26 → 39 passed |
| Register, forgot/reset password, verifikasi email | BELUM TERSEDIA | tidak ada route/controller/view; `User.php:8` masih dikomentari |
| Kunjungan, jadwal dokter, pemeriksaan awal, rekam medis, resep, rawat inap, tagihan, pembayaran, laporan | BELUM TERSEDIA | model + migration + permission ada; tanpa route/controller/view aktif |
| `JadwalDokterController` | BELUM TERSEDIA | 7 method seluruhnya hanya `//` (`:12-63`), tidak di-routing |
| Welcome page default Laravel | BELUM TERSEDIA (orphan) | `welcome.blade.php` tidak punya route; tautan `/dashboard` & `register` tidak valid |

**74 route aplikasi**: 3 auth + 1 dashboard + 10 resource × 7 = 74 (ditambah route
framework `/up`). Nama route konsisten `<modul>.<aksi>`.

## 4. Database, migrasi, model & relasi

- **24 migration**: 3 bawaan framework, 16 domain awal, 1 spesialisasi, 1 FK
  spesialisasi + backfill, 1 index pencarian, 1 permission Spatie, 1 sessions
  (idempoten, duplikat `sessions` dari migration bawaan).
- **17 tabel domain SIMRS**: `poli`, `pasien`, `dokter`, `spesialisasi`,
  `jadwal_dokter`, `kunjungan`, `perawat`, `pemeriksaan_awal`, `rekam_medis`,
  `obat`, `resep`, `resep_detail`, `tagihan`, `pembayaran`, `kamar`,
  `tempat_tidur`, `rawat_inap`; plus `users`, 5 tabel Spatie, dan tabel
  infrastruktur (`sessions`, `cache*`, `jobs*`, `failed_jobs`, `password_reset_tokens`).
- 4 migration memakai ekstensi ganda `.php.php` (perawat, kamar, tempat_tidur,
  rawat_inap) — tetap terbaca Laravel, tetapi perlu dirapikan dengan hati-hati.
- Semua 18 model punya `$fillable`; tidak ada `$guarded`, local scope, atau mutator.
  Ada 2 accessor label (`Dokter::getSpesialisasiLabelAttribute`,
  `Kamar::getKelasLabelAttribute`) yang dipanggil sebagai method, bukan properti.

Peta relasi inti:

```text
users ──hasOne──> dokter / perawat ; ──hasMany──> pembayaran ; ──HasRoles──> Spatie
poli ──hasMany──> dokter ; spesialisasi ──hasMany──> dokter
dokter ──hasMany──> jadwal_dokter, kunjungan
pasien ──hasMany──> kunjungan
kunjungan ──hasOne──> pemeriksaan_awal, rekam_medis, tagihan, rawat_inap
rekam_medis ──hasMany──> resep ──hasMany──> resep_detail ──belongsTo──> obat
tagihan ──hasMany──> pembayaran ──belongsTo──> users
kamar ──hasMany──> tempat_tidur ──hasMany──> rawat_inap
roles <──> permissions via role_has_permissions / model_has_roles / model_has_permissions
```

Kebijakan database:

- FK memakai `restrictOnDelete` pada data transaksi; `cascadeOnDelete` hanya pada
  `jadwal_dokter` dan `resep_detail`; `nullOnDelete` pada relasi opsional ke user.
- Enum: `jenis_kelamin`, `hari`, status kunjungan/resep/rawat_inap/tempat_tidur,
  `kelas` kamar, `metode_pembayaran`.
- Constraint unik: `no_rm`, `nik`, `no_sip`, `no_str`, kode obat/kamar/spesialisasi,
  `no_transaksi`, `(tanggal_kunjungan, dokter_id, no_antrian)`,
  `(kamar_id, nomor_tempat_tidur)`.
- **Utang teknis yang terdokumentasi (belum diperbaiki):**
  - `dokter.spesialisasi` (string lama) hidup berdampingan dengan
    `dokter.spesialisasi_id` (FK baru) — dua sumber kebenaran.
  - `spesialisasi.nama_spesialisasi` sudah unique tetapi diberi index lagi.
  - `down()` migrasi index pencarian sengaja kosong.
  - Tidak ada constraint unik `(dokter_id, hari, jam_mulai)` pada jadwal dokter,
    dan tidak ada constraint yang mencegah dua `rawat_inap` aktif di satu tempat tidur.
  - `SpesialisasiController::destroy()` hanya mengecek FK `spesialisasi_id`, bukan
    nilai string lama pada `dokter.spesialisasi`.
  - 27 relasi Eloquent di model klinik/billing didefinisikan tetapi belum terpakai.

## 5. Autentikasi, role & permission

- Guard: hanya `web` (session, Eloquent `User`); `Auth::attempt` + `remember`,
  `session()->regenerate()`, `redirect()->intended(route('dashboard'))`.
- Logout: `invalidate()` + `regenerateToken()`; form logout POST + `@csrf`.
- **Tidak ada** register, forgot/reset password, email verification, guard API,
  Policy, atau `Gate::define`.
- Otorisasi: middleware `permission:<modul>.<aksi>` di constructor controller +
  `@can`/`canAny()`/`Gate::allows()` di Blade. Alias `role` dan `role_or_permission`
  terdaftar tetapi tidak dipakai.
- Konvensi permission: `<modul>.<view|create|edit|delete>`; permission khusus:
  `dashboard.view`, `kunjungan.*`, `jadwal.*`, `pemeriksaan.create`,
  `rekam_medis.*`, `rawat_inap.manage`, `obat.manage`, `resep.manage`,
  `farmasi.manage`, `tagihan.view`, `pembayaran.manage`, `laporan.*`,
  `users.manage`, `roles.manage`. Total **59 permission**.
- **7 role** (dari `RolePermissionSeeder.php:58-80`): Super Admin (59), Admin (48,
  tanpa `users.delete`/`roles.delete`), Dokter (7), Perawat (5), Petugas
  Pendaftaran (8), Farmasi (7), Kasir (4). Akun demo dibuat dengan password
  statis di seeder — **nilainya tidak dicantumkan di sini**.
- Permission yang sudah di-seed tetapi **belum punya route/controller/view**:
  `kunjungan.*`, `jadwal.*`, `pemeriksaan.create`, `rekam_medis.*`,
  `rawat_inap.manage`, `obat.manage`, `resep.manage`, `farmasi.manage`,
  `tagihan.view`, `pembayaran.manage`, `laporan.*`, `users.manage`, `roles.manage`.
- **Risiko yang sudah teridentifikasi (belum diperbaiki):**
  - `UserRequest`/`RoleRequest` menerima role/permission apa pun; `syncRoles()`
    dan `syncPermissions()` tanpa hierarki → Admin dapat menaikkan privilege.
  - Proteksi "Super Admin terakhir" dan "role Super Admin tidak bisa dihapus"
    berbasis nama hardcoded; role tersebut masih bisa di-rename.
  - Dashboard menampilkan data lintas modul hanya dengan `dashboard.view`
    (tanpa `can()` per widget).
  - Notifikasi stok obat di header tampil global tanpa `obat.view`.
  - POST `/login` tidak memakai middleware `guest`.
  - `authorize()` pada semua FormRequest selalu `true`.

## 6. Alur kerja tiap role (kondisi aktual)

| Role | Yang benar-benar bisa dilakukan | Menu | Status alur |
|---|---|---|---|
| Super Admin | Dashboard + CRUD 8 master + users + roles; hapus user/role (dengan guard) | Semua | SELESAI |
| Admin | Sama, kecuali hapus user/role; bisa atur permission & role | Semua | SELESAI (dengan catatan risiko eskalasi) |
| Dokter | Lihat daftar/detail pasien + dashboard | Dashboard, Data Pasien | BELUM LENGKAP |
| Perawat | Lihat daftar/detail pasien + dashboard | Dashboard, Data Pasien | BELUM LENGKAP |
| Petugas Pendaftaran | Tambah/ubah/lihat pasien + dashboard | Dashboard, Data Pasien | SEBAGIAN |
| Farmasi | Tambah/ubah/lihat obat + notifikasi stok + dashboard | Dashboard, Data Obat | SEBAGIAN |
| Kasir | Hanya dashboard (pendapatan bulan ini) | Dashboard | BELUM LENGKAP |

Semua role login diarahkan ke dashboard yang sama; tidak ada redirect per role dan
tidak ada filter data per peran/poli. Tombol Tambah/Ubah/Hapus muncul sesuai `@can`
pada `page-header`, `data-table`, dan `show-card`.

## 7. Dashboard & sumber data

Satu halaman: `/` → `DashboardController::index()` → `pages/dashboard.blade.php`,
di-protected `auth` + `permission:dashboard.view`. Tidak ada filter periode dari
request; semua periode hardcoded.

| Widget | Sumber | Periode | Baris controller |
|---|---|---|---|
| Total pasien/dokter/perawat | `count()` Eloquent | all-time | 27-29 |
| Kunjungan hari ini | `Kunjungan::whereDate(...)` | hari ini | 30 |
| Okupansi | `terisi / total tempat tidur` | all-time | 33-38 |
| Stok obat menipis | `Obat::where('stok','<',10)` | all-time | 41, 42-45 |
| Pendapatan | `Pembayaran::sum('jumlah_bayar')` | bulan berjalan | 47-50 |
| Grafik kunjungan | `groupBy(tanggal)` + zero-fill | 7 hari | 91-113 |
| Grafik pendapatan | `groupBy('Y-m')` + zero-fill | 6 bulan | 115-135 |
| Antrean & aktivitas | `Kunjungan::with(['pasien','dokter'])` | hari ini / latest 5 | 55-65 |

Catatan factual yang perlu dirapikan:

- `$rawatInapAktif` (`:31`) dihitung tetapi tidak masuk `compact()`/`view`.
- `lowStockCount` dihitung dua kali (Provider + controller) dengan kriteria identik.
- Label "Okupansi Kamar" sebenarnya rasio **tempat tidur**; `$kamarTersedia`
  juga berisi jumlah tempat tidur tersedia.
- "Aktivitas terbaru" memakai `latest()` = `created_at`, bukan `tanggal_kunjungan`.
- Daftar dibatasi 4/5 tanpa "lihat semua"; tidak ada filter tanggal/poli.
- Widget tidak memeriksa permission spesifik (`tagihan.view`, `laporan.view`, dll.).

## 8. UI/UX, navigasi & konsistensi desain

- Satu master layout `layouts/app.blade.php`; login standalone.
- Sidebar **hardcoded** di `layouts/app.blade.php:17-198`; yang dinamis hanya
  visibilitas via `@can` dan active state via `routeIs()` + Alpine.
- Semua 11 link sidebar memiliki route yang valid. Tidak ada menu untuk permission
  klinik/keuangan.
- Konsistensi baik: seluruh CRUD memakai 9 komponen Blade yang sama, alert session
  terpusat, ikon Lucide, dark mode via `localStorage.simrs-theme`.
- Inkonsistensi yang perlu dirapikan tanpa menghapus fitur:
  1. Dashboard memakai markup inline, bukan komponen bersama.
  2. Warna badge tidak seragam (`data-table` selalu biru; dashboard amber/emerald;
     tombol Ubah amber vs Simpan biru).
  3. Judul halaman tampil dua kali (header layout + `page-header`).
  4. Login memakai hex hardcoded; sidebar `#17365C`; komponen memakai token Tailwind.
  5. Alert login berbeda gaya dari alert layout.
  6. `config('hospital')` belum dipakai di halaman login.
  7. Font `Instrument Sans` dideklarasikan di CSS tetapi tidak dimuat di layout/login.
  8. `[x-cloak]` didefinisikan tetapi tidak dipakai; `x-show` bisa berkedip.
  9. `@stack('scripts')` ada tetapi tidak ada `@push('scripts')`.
  10. Folder `public/sbadmin2/` adalah aset lama yang tidak direferensikan.
- Belum ada toast/modal; konfirmasi hapus memakai native `confirm()`.

## 9. Validasi, keamanan & penanganan error

- **11 FormRequest** aktif; semua `store`/`update` memakai `$request->validated()`.
  Pola: `Rule::unique()->ignore($this->route(...))`, `exists:` untuk FK,
  `Rule::in()` untuk enum, pesan Bahasa Indonesia inline. Tidak ada `lang/`.
- Tidak ada `$this->validate()` / `Validator::make()`; tidak ada upload file.
- `?q=` tidak divalidasi panjang/formatnya (query tetap menggunakan binding).
- CSRF aktif lewat web middleware default Laravel 12 (`ValidateCsrfToken`);
  semua form POST memakai `@csrf`.
- Tidak ada `{!! !!}` di view; `@js`/`@json` dipakai untuk data chart.
- Tidak ada `DB::raw`/`whereRaw`/`selectRaw` dari input user; satu-satunya
  `DB::table()` ada di `AppServiceProvider` untuk hitungan stok.
- `$fillable` membatasi mass assignment; `$hidden` menyembunyikan password dan
  remember token; cast `password => hashed`.
- Delete guard aktif pada 8 master + user + role (relasi masih terpakai, self-delete,
  Super Admin terakhir, role masih dipakai).
- **Belum ada** custom `Handler.php`, `withExceptions` kosong, tidak ada view
  `errors/404`/`errors/500`, dan satu-satunya `try/catch` tidak melakukan logging.
- Throttle hanya pada POST login; tidak ada rate limiting untuk modul lain.

## 10. Testing & kondisi build frontend

- `phpunit.xml`: dua suite (`Unit`, `Feature`), SQLite `:memory:`,
  `RefreshDatabase`, seeder dijalankan di `tests/TestCase.php:13-18`.
- 39 test method di 5 file: auth (benar/salah/remember/logout), redirect guest,
  RBAC 200 vs 403, CRUD 10 modul, validasi, pencarian/pagination, delete guard,
  hash password, sync role/permission, unik `user_id` dokter, master data
  poli/spesialisasi, pemulihan akun Doktertest & filter role Dokter.
- **Belum ada test:** modul klinik, CSRF, throttle, handler error/404/500,
  batas `q`, unit test FormRequest terisolasi, frontend/JS.
- `.phpunit.result.cache` (snapshot 2026-11-24 22:40) mencatat **9 failure**.
  Suite dijalankan ulang 2026-11-26: **39 passed / 277 assertion**, cache diperbarui;
  failure lama tidak terulang. Jumlah test method kini 39 (29 lama + 3 regresi
  `user_id` dokter di `Phase3Test.php:169-281` + 3 regresi master data di
  `Phase3Test.php:283-412` + 4 regresi akun Doktertest di `Phase3Test.php:624-727`).
- Vite: `npm run build` / `npm run dev`; input `resources/css/app.css` +
  `resources/js/app.js`. `public/build/manifest.json` dan aset hasil build ada
  dan lebih baru dari sumber → kondisi build **valid**. Tidak ada `public/hot`,
  `webpack.mix.js`, atau `public/js/app.js`.

## 11. Kekurangan & prioritas pengembangan

**Prioritas 0 — verifikasi & fondasi**

1. Pertahankan test suite tetap hijau (terakhir 39 passed / 277 assertion,
   2026-11-26) bila ada perubahan fitur.
2. Amankan escalation privilege: batasi role/permission yang boleh di-assign dan
   rename role reserved; ganti proteksi berbasis nama dengan mekanisme yang stabil.
3. Lengkapi error handling: custom `Handler`, view 404/500, dan logging pada
   `try/catch` di `AppServiceProvider`.

**Prioritas 1 — alur role yang belum lengkap (urutan yang disarankan)**

1. Jadwal dokter (model & migration sudah ada; `JadwalDokterController` masih stub).
2. Kunjungan + pendaftaran (Petugas Pendaftaran → Dokter → Perawat).
3. Pemeriksaan awal & rekam medis.
4. Resep & farmasi.
5. Rawat inap & tempat tidur.
6. Tagihan, pembayaran, laporan (Kasir).

Setiap modul wajib: permission → route → controller + FormRequest → view →
sidebar `@can` → test. **Dilarang** menambah route tanpa permission middleware.

**Prioritas 2 — kerapian & dokumentasi**

1. Rapikan migrated `.php.php`, index duplikat, `down()` index, dual-field
   `dokter.spesialisasi`.
2. Ekstrak komponen dashboard (`stat-card`, `chart-card`, empty-state) dan
   satukan token warna/badge.
3. Muat font di layout/login, pakai `x-cloak`, hapus aset SB Admin 2 lama hanya
   setelah dipastikan tidak dipakai.
4. Tambah register/forgot-password/verifikasi email bila memang disetujui.
5. Perbarui `README.md` dengan panduan instalasi & konfigurasi (tanpa kredensial).

## 12. Checklist menambah modul baru (wajib)

1. Migration baru (nama standar `.php`, `up()` **dan** `down()` lengkap).
2. Model Eloquent: `$table`, `$fillable`, `$casts`, relasi yang benar-benar dipakai.
3. FormRequest: `rules()` + `messages()` Bahasa Indonesia; `authorize()` sesuai
   aturan otorisasi yang disetujui.
4. Controller: `permission:<modul>.<aksi>` di constructor; gunakan `validated()`;
   `withQueryString()` pada paginasi; guard `destroy()` bila data masih terpakai.
5. Route: `Route::resource()` **di dalam** grup `auth` di `routes/web.php`.
6. View: pakai `<x-page-header>`, `<x-data-table>`, `<x-form-*>`,
   `<x-show-*>`; jangan duplikasi markup.
7. Sidebar: tambah item dengan `@can('<modul>.view')` di `layouts/app.blade.php`.
8. Permission: tambah ke `RolePermissionSeeder.php` dan berikan ke role yang
   tepat; jangan memberi akses lintas peran tanpa kebutuhan.
9. Test Feature: sukses, validasi gagal, 403 untuk role lain, guard hapus.
10. Jalankan `npm run build` bila asset berubah; verifikasi `manifest.json`.

## 13. Definition of Done

- Fitur memiliki route aktif, permission, validasi, view, dan test yang lulus.
- Tidak ada perubahan yang menghapus/menimpa fitur lama.
- Tidak ada kredensial atau isi `.env` yang muncul di kode, test, atau dokumen.
- Query baru tidak menggunakan raw SQL dari input user.
- Perubahan UI memakai komponen bersama atau menambah komponen baru yang dipakai
  ulang, bukan markup sekali pakai.
- Blueprint ini diperbarui pada hari yang sama dengan perubahan status fitur.

## 14. Referensi cepat

| Topik | File |
|---|---|
| Route & middleware grup | `routes/web.php`, `bootstrap/app.php` |
| Role & permission | `database/seeders/RolePermissionSeeder.php`, `config/permission.php` |
| Dashboard & chart | `app/Http/Controllers/DashboardController.php`, `resources/js/app.js` |
| Layout & sidebar | `resources/views/layouts/app.blade.php` |
| Komponen UI | `resources/views/components/` |
| Pencarian | `app/Http/Controllers/Concerns/HasSearch.php` |
| Identitas RS | `config/hospital.php` |
| Test | `tests/TestCase.php`, `tests/Feature/`, `phpunit.xml` |
| Build | `package.json`, `vite.config.js`, `public/build/manifest.json` |

## 15. Protokol sebelum perubahan (wajib untuk setiap AI Agent)

File `AGENTS.md` di root project hanya berfungsi sebagai **penunjuk**. Seluruh aturan
kerja tetap berada di blueprint ini. Sebelum melakukan pekerjaan apa pun, agent wajib:

1. Membaca Bab **0**, **12**, **13**, **14**, dan Bab **15–20** blueprint ini.
2. Membaca indeks `.agent/modules/index.md`, lalu dokumentasi modul yang terkait
   dengan pekerjaan. Daftar lengkap ada di Bab 20.
3. Bila dokumentasi modul belum tersedia, menyatakannya secara eksplisit dan
   memakai kode aktual sebagai sumber kebenaran (Bab 0 poin 1).
4. Untuk modul baru, mengikuti Bab 12 dan Bab 13 — **tidak menyalin ulang**
   checklist tersebut ke file instruksi lain.
5. Tidak mengubah source code, migration, seeder, konfigurasi, atau data
   `simrs_db` tanpa persetujuan eksplisit; tidak menampilkan/menyalin isi `.env`.
6. Memperbarui dokumentasi modul dan blueprint ini pada hari yang sama ketika
   status fitur berubah (selaras Bab 13).

## 16. Peta proses bisnis SIMRS (kondisi aktual)

Diagram berikut memisahkan **alur yang benar-benar berjalan** dari **rencana**.
Modul klinik/billing belumpunya route aktif, sehingga tidak boleh dibaca sebagai
alur yang sudah dapat dijalankan pengguna.

```mermaid
flowchart TD
    A[Tamu] -->|GET /login| B[Form login]
    B -->|POST /login · throttle 5/menit| C{Auth::attempt berhasil?}
    C -- Tidak --> B
    C -- Ya --> D[Sesi regenerated → dashboard]

    D --> E[Dashboard: statistik & grafik]
    D --> F[Sidebar: visibilitas via @can]

    subgraph AKTUAL [KONDISI AKTUAL — 74 route aplikasi]
        F --> G[Master: poli, pasien, dokter, perawat, spesialisasi]
        F --> H[Master: kamar, tempat tidur, obat]
        F --> I[Pengelolaan: users, roles]
        G --> J[CRUD + FormRequest + komponen Blade]
        H --> J
        I --> J
    end

    subgraph RENCANA [RENCANA — BELUM TERSEDIA / BELUM SELESAI]
        J -.-> K[Jadwal dokter · stub controller]
        K -.-> L[Kunjungan / pendaftaran]
        L -.-> M[Pemeriksaan awal → Rekam medis]
        M -.-> N[Resep → Farmasi]
        L -.-> O[Rawat inap]
        M -.-> P[Tagihan → Pembayaran]
        N -.-> P
        O -.-> P
        P -.-> Q[Laporan]
    end

    D --> R[POST /logout · invalidate + regenerate token] --> A
```

Ringkasan alur aktual: tamu login → sesi dibuat → dashboard tunggal untuk semua
role → navigasi dibatasi `@can` → CRUD master memakai validasi, flash message,
dan delete guard → logout menginvalidasi sesi. Tidak ada redirect per role,
tidak ada filter data per peran/poli, dan tidak ada alur klinik yang bisa
dijalankan dari UI saat ini.

## 17. Hubungan antar modul & integritas data

```mermaid
erDiagram
    USERS ||--o| DOKTER : "user_id (nullable, unique, nullOnDelete)"
    USERS ||--o| PERAWAT : "user_id (nullable, unique, nullOnDelete)"
    USERS ||--o{ PEMBAYARAN : "user_id (nullable, nullOnDelete)"
    POLI ||--o{ DOKTER : "poli_id (restrict)"
    SPESIALISASI ||--o{ DOKTER : "spesialisasi_id (nullable, nullOnDelete)"
    DOKTER ||--o{ JADWAL_DOKTER : "dokter_id (cascade)"
    PASIEN ||--o{ KUNJUNGAN : "pasien_id (restrict)"
    DOKTER ||--o{ KUNJUNGAN : "dokter_id (restrict)"
    JADWAL_DOKTER ||--o{ KUNJUNGAN : "jadwal_dokter_id (restrict)"
    KUNJUNGAN ||--o| PEMERIKSAAN_AWAL : "kunjungan_id (unique, restrict)"
    PERAWAT ||--o{ PEMERIKSAAN_AWAL : "perawat_id (nullable, nullOnDelete)"
    KUNJUNGAN ||--o| REKAM_MEDIS : "kunjungan_id (unique, restrict)"
    DOKTER ||--o{ REKAM_MEDIS : "dokter_id (restrict)"
    REKAM_MEDIS ||--o{ RESEP : "rekam_medis_id (restrict)"
    DOKTER ||--o{ RESEP : "dokter_id (restrict)"
    RESEP ||--o{ RESEP_DETAIL : "resep_id (cascade)"
    OBAT ||--o{ RESEP_DETAIL : "obat_id (restrict)"
    KUNJUNGAN ||--o| RAWAT_INAP : "kunjungan_id (unique, restrict)"
    KAMAR ||--o{ TEMPAT_TIDUR : "kamar_id (restrict)"
    TEMPAT_TIDUR ||--o{ RAWAT_INAP : "tempat_tidur_id (restrict)"
    KUNJUNGAN ||--o| TAGIHAN : "kunjungan_id (unique, restrict)"
    TAGIHAN ||--o{ PEMBAYARAN : "tagihan_id (restrict)"
```

Matriks ketergantungan (arah panah = "dibutuhkan oleh"):

| Modul | Bergantung pada | Dipakai oleh | Status dependensi |
|---|---|---|---|
| Poli, Spesialisasi, Users | — | Dokter | SELESAI |
| Pasien | — | Kunjungan | SELESAI (guard hapus aktif) |
| Dokter | Poli, Spesialisasi, Users | Jadwal, Kunjungan, Rekam Medis, Resep | SELESAI (guard hanya cek kunjungan) |
| Perawat | Users | Pemeriksaan Awal | SELESAI (guard cek pemeriksaan) |
| Kamar → Tempat Tidur | — | Rawat Inap | SELESAI (guard cek rawat inap) |
| Obat | — | Resep Detail, dashboard stok | SELESAI (guard cek resep detail) |
| Jadwal Dokter | Dokter | Kunjungan | BELUM SELESAI (stub) |
| Kunjungan | Pasien, Dokter, Jadwal | Pemeriksaan, Rekam Medis, Rawat Inap, Tagihan | BELUM TERSEDIA (dibaca dashboard) |
| Resep → Resep Detail | Rekam Medis, Dokter, Obat | Farmasi, Tagihan (belum ada kode) | BELUM TERSEDIA |
| Tagihan → Pembayaran | Kunjungan, Users | Dashboard pendapatan, Laporan | BELUM TERSEDIA |

**Integritas yang sudah ada di DB:** FK `restrict` pada data transaksi,
`cascade` hanya pada `jadwal_dokter.dokter_id` dan `resep_detail.resep_id`,
`nullOnDelete` pada relasi opsional ke user/perawat/spesialisasi, unique
`no_rm`, `nik`, `no_sip`, `no_str`, kode master, `no_transaksi`,
`(tanggal_kunjungan, dokter_id, no_antrian)`, `(kamar_id, nomor_tempat_tidur)`,
serta unique satu-per-kunjungan untuk pemeriksaan awal, rekam medis, rawat inap,
dan tagihan.

**Belum ada di kode:** constraint bentrok jadwal, kuota antrean, konsistensi
komposit `(dokter_id, jadwal_dokter_id)`, batas nilai vital sign, stok resep,
satu rawat inap aktif per tempat tidur, `total_tagihan` turunan, batas
pembayaran terhadap sisa tagihan, dan `DB::transaction` untuk operasi multi-tabel.

## 18. Matriks role & permission aktual

Sumber: `database/seeders/RolePermissionSeeder.php:14-88`. Total **59 permission**,
**7 role**. Semua role memiliki `dashboard.view`.

| Grup permission | Super Admin | Admin | Dokter | Perawat | Petugas Pendaftaran | Farmasi | Kasir | Dipakai route? |
|---|---|---|---|---|---|---|---|---|
| `dashboard.view` | ✓ | ✓ | ✓ | ✓ | ✓ | ✓ | ✓ | Ya |
| `pasien.*` | V/C/E/D | V/C/E/D | V | V | V/C/E | — | — | Ya |
| `poli.*` | V/C/E/D | V/C/E/D | — | — | — | — | — | Ya |
| `dokter.*` | V/C/E/D | V/C/E/D | — | — | — | — | — | Ya |
| `perawat.*` | V/C/E/D | V/C/E/D | — | — | — | — | — | Ya |
| `spesialisasi.*` | V/C/E/D | V/C/E/D | — | — | — | — | — | Ya |
| `kamar.*` | V/C/E/D | V/C/E/D | — | — | — | — | — | Ya |
| `tempat_tidur.*` | V/C/E/D | V/C/E/D | — | — | — | — | — | Ya |
| `obat.*` | V/C/E/D | V/C/E/D | — | — | — | V/C/E | — | Ya |
| `obat.manage`, `resep.manage`, `farmasi.manage` | ✓ | — | — | — | — | ✓ | — | Tidak |
| `users.*` | V/C/E/D | V/C/E | — | — | — | — | — | Ya |
| `roles.*` | V/C/E/D | V/C/E | — | — | — | — | — | Ya |
| `kunjungan.view/create/edit` | ✓ | ✓ | V/E | V/E | V/C/E | — | — | Tidak |
| `jadwal.view`, `jadwal.manage` | ✓ | ✓ | V | — | V | — | — | Tidak |
| `pemeriksaan.create` | ✓ | — | — | ✓ | — | — | — | Tidak |
| `rekam_medis.view/create` | ✓ | — | ✓ | — | — | — | — | Tidak |
| `rawat_inap.manage` | ✓ | — | — | — | — | — | — | Tidak |
| `tagihan.view` | ✓ | ✓ | — | — | — | — | ✓ | Tidak |
| `pembayaran.manage` | ✓ | ✓ | — | — | — | — | ✓ | Tidak |
| `laporan.view` | ✓ | ✓ | — | — | — | — | ✓ | Tidak |
| `laporan.export` | ✓ | ✓ | — | — | — | — | — | Tidak |
| `users.manage`, `roles.manage` | ✓ | ✓ | — | — | — | — | — | Tidak |

Keterangan: `V` = view, `C` = create, `E` = edit, `D` = delete. Permission
`kunjungan.delete`, `pemeriksaan.view`, `resep.view`, `rawat_inap.view`,
`tagihan.create/edit/delete`, dan `laporan.create` **tidak di-seed**.
Permission pada baris bertanda "Tidak" sudah tersimpan di database tetapi belum
dipakai middleware/route/view mana pun.

Alur per role sesuai kondisi aktual:

| Role | Yang benar-benar bisa dilakukan | Status alur |
|---|---|---|
| Super Admin | Dashboard + CRUD 8 master + users + roles + hapus user/role dengan guard | SELESAI |
| Admin | Sama, kecuali hapus user/role; bisa atur permission & role | SELESAI (risiko eskalasi) |
| Dokter | Lihat daftar/detail pasien + dashboard | BELUM SELESAI |
| Perawat | Lihat daftar/detail pasien + dashboard | BELUM SELESAI |
| Petugas Pendaftaran | Tambah/ubah/lihat pasien + dashboard | BELUM SELESAI |
| Farmasi | Tambah/ubah/lihat obat + notifikasi stok + dashboard | BELUM SELESAI |
| Kasir | Hanya dashboard (pendapatan bulan ini) | BELUM SELESAI |

Risiko otorisasi yang sudah teridentifikasi: `syncRoles()`/`syncPermissions()`
tanpa hierarki, proteksi Super Admin berbasis nama yang bisa di-rename,
`authorize()` FormRequest selalu `true`, dashboard tanpa `@can` per widget,
notifikasi stok global, dan POST `/login` tanpa middleware `guest`.

## 19. Roadmap & milestone pengembangan

Status pada roadmap memakai empat label:

- `SELESAI` — sudah aktif dan memenuhi Bab 13 (dengan catatan `PERLU VERIFIKASI`
  bila bukti test terakhir belum dikonfirmasi).
- `SEDANG DIKERJAKAN` — tahap dokumentasi/verifikasi yang sedang berjalan.
- `RENCANA` — usulan, belum ada implementasi.
- `BELUM TERSEDIA` — tidak ada route/controller/view sama sekali di kode.

### 19.1 Baseline fitur SELESAI (sudah ada hari ini)

| Fitur | Status | Bukti ringkas |
|---|---|---|
| Login, logout, remember me, throttle 5/menit | SELESAI | `Auth/LoginController.php:12-46`, test lulus 2026-11-26 |
| Dashboard statistik & grafik | SELESAI | `DashboardController.php:23-135`, test lulus 2026-11-26 |
| 10 CRUD master & pengelolaan | SELESAI | `routes/web.php:24-33` |
| Master poli (8) & spesialisasi (9) aktif | SELESAI | `MasterDataSeeder.php:14-46,54-125` |
| Akun Doktertest berole Dokter | SELESAI | `users` id 9; `DokterController.php:110-136` |
| RBAC 59 permission + 7 role | SELESAI | `RolePermissionSeeder.php:14-107` |
| Sidebar `@can`, dark mode, 9 komponen Blade | SELESAI | `layouts/app.blade.php` |
| Build frontend Vite | SELESAI | `public/build/manifest.json` |

### 19.2 Milestone

| Milestone | Fokus | Status | Dependensi | Kriteria selesai |
|---|---|---|---|---|
| **M0** | Verifikasi test, protokol agent, dokumentasi modul, kerapian utang teknis minor | **SELESAI** (39 passed / 277 assertion; `AGENTS.md` + 23 file dokumentasi; blueprint diperbarui); perapian teknis minor `RENCANA` | — | 9 failure lama dikonfirmasi ulang; `AGENTS.md` + 23 file dokumentasi ada; blueprint diperbarui |
| **M1** | Jadwal dokter | `BELUM SELESAI` → `RENCANA` | Dokter | 7 method stub diisi, route resource, validasi bentrok/kuota, view, sidebar, test |
| **M2** | Kunjungan / pendaftaran | `BELUM TERSEDIA` → `RENCANA` | Pasien, Dokter, Jadwal | Generator antrean menghormati unique, konsistensi dokter–jadwal, UI antrean, test |
| **M3** | Pemeriksaan awal & rekam medis | `BELUM TERSEDIA` → `RENCANA` | Kunjungan, Perawat, Dokter | Alur Petugas → Perawat → Dokter, vital sign tervalidasi, transisi status kunjungan |
| **M4** | Resep & farmasi | `BELUM TERSEDIA` → `RENCANA` | Rekam Medis, Dokter, Obat | Detail resep, validasi stok, transaksi stok, status farmasi |
| **M5** | Rawat inap | `BELUM TERSEDIA` → `RENCANA` | Kunjungan, Kamar, Tempat Tidur | Constraint satu rawat inap aktif per tempat tidur, sinkronisasi status, integrasi tagihan |
| **M6** | Tagihan → Pembayaran → Laporan | `BELUM TERSEDIA` → `RENCANA` | M2–M5 | `total_tagihan` turunan, generator `no_transaksi`, pembayaran transaksional, ekspor `laporan.export` |
| **M7** | Konsolidasi dashboard, error handling, hardening RBAC, konsistensi UI | `RENCANA` | M0–M6 | Widget per permission, `Handler` + view 404/500, hierarki role, token warna seragam |

**Catatan penting:** seluruh item M1–M7 adalah **rencana**. Tidak satu pun boleh
ditulis seolah-olah sudah tersedia. Perubahan status hanya dilakukan setelah
implementasi nyata dan bukti test sesuai Bab 13.

## 20. Indeks dokumentasi modul

Semua dokumentasi modul berada di `.agent/modules/`. Template penulisan ada di
`.agent/modules/_template.md`; indeks ringkas ada di `.agent/modules/index.md`.

| File | Modul | Status saat ini |
|---|---|---|
| `auth.md` | Login/logout | SELESAI |
| `dashboard.md` | Dashboard | SELESAI |
| `poli.md` | Poliklinik | SELESAI |
| `pasien.md` | Pasien | SELESAI |
| `dokter.md` | Dokter | SELESAI |
| `perawat.md` | Perawat | SELESAI |
| `spesialisasi.md` | Spesialisasi | SELESAI |
| `kamar.md` | Kamar | SELESAI |
| `tempat_tidur.md` | Tempat tidur | SELESAI |
| `obat.md` | Obat | SELESAI |
| `users.md` | Pengguna | SELESAI |
| `roles.md` | Role | SELESAI |
| `jadwal_dokter.md` | Jadwal dokter | BELUM SELESAI |
| `kunjungan.md` | Kunjungan | BELUM TERSEDIA |
| `pemeriksaan_awal.md` | Pemeriksaan awal | BELUM TERSEDIA |
| `rekam_medis.md` | Rekam medis | BELUM TERSEDIA |
| `resep.md` | Resep & resep detail | BELUM TERSEDIA |
| `rawat_inap.md` | Rawat inap | BELUM TERSEDIA |
| `tagihan.md` | Tagihan | BELUM TERSEDIA |
| `pembayaran.md` | Pembayaran | BELUM TERSEDIA |
| `laporan.md` | Laporan | BELUM TERSEDIA |

Aturan penulisan: gunakan bahasa Indonesia profesional; diagram Mermaid untuk
Use Case, Activity, Sequence, dan ER; modul `BELUM TERSEDIA` wajib memberi label
`RENCANA — bukan alur aktif` pada diagram; sertakan referensi `path:baris`; dan
jangan pernah mencantumkan isi `.env` atau kredensial.
