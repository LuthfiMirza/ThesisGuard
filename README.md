# Smart Academic Integrity System (SAIS)

SAIS adalah pondasi aplikasi integritas akademik berbasis Laravel 12 untuk registrasi mahasiswa, dashboard mahasiswa, upload dokumen PDF/DOCX, penyimpanan file via Laravel Storage, dan penyimpanan metadata dokumen ke MySQL. Winnowing Engine sengaja belum diimplementasikan.

## Stack

- Laravel 12, PHP 8.3+
- Filament 4 untuk panel admin-ready
- MySQL
- Tailwind CSS, Vite, Laravel Breeze

## Analisis Kebutuhan

### Aktor

- Mahasiswa: registrasi, login, melihat dashboard, mengunggah dokumen tugas.
- Admin/Dosen: disiapkan via Filament untuk pengelolaan data akademik pada fase berikutnya.

### Fitur Pondasi

- Autentikasi mahasiswa dengan NIM, email, password, dan nomor HP opsional.
- Dashboard mahasiswa berisi ringkasan dokumen dan status sistem.
- Upload dokumen `.pdf` dan `.docx` maksimal 10 MB.
- File disimpan pada disk Laravel Storage `public`.
- Metadata dokumen disimpan ke tabel `documents`, termasuk nama asli, path storage, MIME type, ukuran, SHA-256 hash, status, dan waktu upload.
- Struktur akademik awal: jurusan, mata kuliah, dan tugas.

## Struktur Aplikasi

- `app/Models`: model Eloquent dan relasi domain.
- `app/Enums`: enum status dokumen.
- `app/Http/Controllers/Student`: controller dashboard dan dokumen mahasiswa.
- `app/Http/Requests/Student`: validasi upload dokumen.
- `app/Services`: business logic, saat ini `DocumentUploadService`.
- `app/Repositories`: abstraksi akses data dokumen.
- `database/migrations`: skema database production-ready.
- `resources/views/student`: halaman dokumen mahasiswa.
- `docs/ERD.md`: ERD lengkap dalam format Mermaid.

## ERD

Lihat `docs/ERD.md`.

## Setup Lokal

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan storage:link
php artisan migrate
npm run dev
php artisan serve
```

Konfigurasi database default di `.env.example`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=sais
DB_USERNAME=root
DB_PASSWORD=
FILESYSTEM_DISK=public
```

## Route Utama

- `/register`: registrasi mahasiswa.
- `/login`: login mahasiswa.
- `/dashboard`: dashboard mahasiswa.
- `/student/documents`: daftar dokumen mahasiswa.
- `/student/documents/create`: upload dokumen.
- `/admin`: panel Filament.

## Catatan Arsitektur

- Upload menggunakan Form Request Validation untuk memisahkan validasi dari controller.
- `DocumentUploadService` menangani transaksi domain upload dan metadata.
- `DocumentRepositoryInterface` memisahkan akses data dari business logic.
- Status dokumen menggunakan enum `DocumentStatus` agar siap diperluas ke pipeline analisis Winnowing berikutnya.
