# Indeks Dokumentasi Modul SIMRS Arunika Medika

> Induk dokumen: [`.agent/blueprint.md`](../blueprint.md), khususnya Bab 15–20.
> Template penulisan: [`_template.md`](_template.md).
> Analisis berdasarkan source code aktual per 2026-11-26. Tidak ada kredensial
> atau isi `.env` yang dicantumkan di seluruh dokumentasi modul.

## Daftar modul

| File | Modul | Status | Ringkasan bukti |
|---|---|---|---|
| [`auth.md`](auth.md) | Autentikasi / login | SELESAI | `Auth/LoginController.php:12-46`, `LoginRequest.php`; test terverifikasi 2026-11-26 |
| [`dashboard.md`](dashboard.md) | Dashboard | SELESAI | `DashboardController.php:23-135`; test terverifikasi 2026-11-26 |
| [`poli.md`](poli.md) | Poliklinik | SELESAI | `routes/web.php:24`; 8 master aktif via `MasterDataSeeder.php` |
| [`pasien.md`](pasien.md) | Pasien | SELESAI | `routes/web.php:25` |
| [`dokter.md`](dokter.md) | Dokter | SELESAI | `routes/web.php:26`; dropdown master & akun role Dokter dari DB, test 2026-11-26 |
| [`perawat.md`](perawat.md) | Perawat | SELESAI | `routes/web.php:27` |
| [`spesialisasi.md`](spesialisasi.md) | Spesialisasi | SELESAI | `routes/web.php:28`; 9 master aktif via `MasterDataSeeder.php` |
| [`kamar.md`](kamar.md) | Kamar | SELESAI | `routes/web.php:29` |
| [`tempat_tidur.md`](tempat_tidur.md) | Tempat tidur | SELESAI | `routes/web.php:30` |
| [`obat.md`](obat.md) | Obat | SELESAI | `routes/web.php:31` |
| [`users.md`](users.md) | Pengguna | SELESAI | `routes/web.php:32`; akun Doktertest dipulihkan 2026-11-26 |
| [`roles.md`](roles.md) | Role | SELESAI | `routes/web.php:33` |
| [`jadwal_dokter.md`](jadwal_dokter.md) | Jadwal dokter | BELUM SELESAI | 7 method stub, tidak di-routing |
| [`kunjungan.md`](kunjungan.md) | Kunjungan | BELUM TERSEDIA | Migration + model + dibaca dashboard |
| [`pemeriksaan_awal.md`](pemeriksaan_awal.md) | Pemeriksaan awal | BELUM TERSEDIA | Migration + model + guard perawat |
| [`rekam_medis.md`](rekam_medis.md) | Rekam medis | BELUM TERSEDIA | Migration + model |
| [`resep.md`](resep.md) | Resep & detail resep | BELUM TERSEDIA | Migration + model + guard obat |
| [`rawat_inap.md`](rawat_inap.md) | Rawat inap | BELUM TERSEDIA | Migration + model + guard tempat tidur |
| [`tagihan.md`](tagihan.md) | Tagihan | BELUM TERSEDIA | Migration + model |
| [`pembayaran.md`](pembayaran.md) | Pembayaran | BELUM TERSEDIA | Migration + model + dibaca dashboard |
| [`laporan.md`](laporan.md) | Laporan | BELUM TERSEDIA | Hanya permission `laporan.view/export` |

## Legenda status

| Status | Arti |
|---|---|
| `SELESAI` | Route, controller, FormRequest, view, permission, dan test aktif. |
| `SELESAI / PERLU VERIFIKASI` | Fitur aktif, tetapi snapshot test terakhir belum dikonfirmasi ulang. |
| `BELUM SELESAI` | Sebagian artefak ada, belum memenuhi Definition of Done Bab 13. |
| `BELUM TERSEDIA` | Skema/model/permission ada, tetapi tanpa route/controller/view aktif. |

## Aturan penggunaan dokumentasi

1. Sebelum mengubah modul, baca file modul yang bersangkutan dan Bab 0/12/13
   blueprint. Lihat juga `AGENTS.md` di root project.
2. Diagram Use Case direpresentasikan dengan `flowchart` Mermaid (Mermaid tidak
   menyediakan diagram use case native); Activity memakai `flowchart`, Sequence
   memakai `sequenceDiagram`, relasi data memakai `erDiagram`.
3. Untuk modul `BELUM TERSEDIA` / `BELUM SELESAI`, semua diagram wajib berlabel
   `RENCANA — bukan alur aktif`. Jangan menulis workflow yang tidak ada di kode
   seolah-olah sudah berjalan.
4. Setiap pernyataan faktual disertakan `path:baris`. Jika tidak dapat diverifikasi,
   tandai `PERLU VERIFIKASI`.
5. Perbarui file modul dan blueprint pada hari yang sama saat status berubah.
