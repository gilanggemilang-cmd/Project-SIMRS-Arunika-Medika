# Template Dokumentasi Modul

> Gunakan template ini untuk membuat dokumentasi modul baru. Salin struktur
> 13 bagian di bawah, lalu isi dengan fakta source code aktual.
> Induk: [blueprint](../blueprint.md) · Indeks: [index](index.md).

## Frontmatter wajib (di luar numbered section)

```markdown
# Modul <Nama Modul>

> Status: **<SELESAI | SELESAI / PERLU VERIFIKASI | BELUM SELESAI | BELUM TERSEDIA>**
> Sumber kebenaran: source code aktual `C:\xampp\htdocs\management-rumah_sakit`.
> Induk: [`blueprint.md`](../blueprint.md) · Indeks: [`index.md`](index.md).
> Untuk status `BELUM TERSEDIA` / `BELUM SELESAI`, seluruh diagram berlabel
> **RENCANA — bukan alur aktif**.
```

## 1. Deskripsi & Tujuan

Nyatakan tujuan modul berdasarkan judul view, controller, dan migrasi. Jangan
menulis manfaat yang belum diimplementasikan.

## 2. Aktor & Hak Akses

Tabel: role → permission yang dimiliki → aksi yang bisa dilakukan. Sertakan
middleware controller dan `@can` di view bila modul sudah aktif.

## 3. Bisnis Proses (Activity Diagram)

```mermaid
flowchart TD
    A[Mulai] --> B[Aksi]
    B --> C{Kondisi?}
    C -- Ya --> D[Hasil]
    C -- Tidak --> E[Flash error / redirect]
```

## 4. Use Case Diagram

Representasikan aktor dan use case dengan `flowchart` Mermaid (bukan `usecase`,
karena Mermaid tidak menyediakan diagram use case native).

```mermaid
flowchart LR
    U[Aktor] --> UC1[Use case 1]
    U --> UC2[Use case 2]
```

## 5. Sequence Diagram

```mermaid
sequenceDiagram
    participant U as Aktor
    participant C as Controller
    participant M as Model
    U->>C: Request
    C->>M: Query / validasi
    M-->>C: Hasil
    C-->>U: Redirect + flash
```

## 6. Workflow Penggunaan

Narasi alur aplikasi: index → create → store → show → edit → update → destroy,
termasuk redirect dan flash message yang sebenarnya ada di kode.

## 7. Input & Output Data

Tabel field: nama | aturan validasi | pesan kustom | ditampilkan di view mana.
Bedakan input FormRequest dari kolom tabel.

## 8. Validasi & Aturan Bisnis

Unique, exists, enum, tanggal, guard hapus, sinkronisasi data, dan aturan lain
yang ditegakkan kode. Tandai aturan yang hanya ada di UI atau hanya di DB.

## 9. Relasi Database (ER Diagram)

```mermaid
erDiagram
    TABEL_A ||--o{ TABEL_B : "fk_id (restrict)"
```

Cantumkan tipe FK: `restrict`, `cascade`, `nullOnDelete`, nullable, unique.

## 10. Model / Controller / Route / View / FormRequest

Tabel aksi | method HTTP | URI | nama route | middleware | aksi controller | view.
Sertakan path file relatif terhadap root project.

## 11. Panduan Penggunaan Langkah demi Langkah

Langkah UI yang benar-benar bisa dilakukan pengguna hari ini. Untuk modul belum
tersedia, tulis sebagai `PERLU VERIFIKASI` / prasyarat yang harus dibangun.

## 12. Status Implementasi & Catatan Pengembangan

Status, bukti test, utang teknis, dan catatan milestone (rujuk Bab 19 blueprint).

## 13. Referensi Sumber

Daftar `path:baris` yang dipakai, plus tautan ke blueprint dan indeks modul.
