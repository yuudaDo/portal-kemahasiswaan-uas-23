Portal Kemahasiswaan Poliban (Absen 23)

Proyek Ujian Akhir Semester (UAS) mata kuliah Interaksi Manusia dan Komputer (IMK) — sebuah portal informasi berbasis web untuk Unit Kegiatan Mahasiswa (UKM) dan organisasi kemahasiswaan di Politeknik Negeri Banjarmasin (Poliban).

Aplikasi ini dibangun menggunakan Laravel 13, di-deploy secara serverless di Vercel, dan menggunakan database PostgreSQL di Supabase.

Identitas Mahasiswa

Nama: Yuda Pangestu

NIM: C030325106

Nomor Absen: 23

Mata Kuliah: Interaksi Manusia dan Komputer (IMK)

Live Demo (Vercel): https://portal-kemahasiswaan-uas-23-945u-rho.vercel.app/

Video Presentasi: https://youtu.be/YC4PVuc84tM

Fitur Utama

1. Halaman Publik

Beranda Portal (/): Menampilkan profil umum UKM (clubs), agenda kegiatan (club_events), serta navigasi langsung menuju modul khusus.

Modul Khusus Program & Jadwal UKM (/modul-ukm):

Menampilkan seluruh Kolom Modul Khusus sebagai pembeda penilaian:

jadwal_latihan (Jadwal latihan rutin UKM)

lokasi_latihan (Lokasi/gedung latihan)

program_unggulan (Program kerja unggulan)

prestasi_terbaik (Sorotan prestasi terbaik)

status_rekrutmen (Badge status Buka / Tutup)

Dilengkapi fitur Pencarian (case-insensitive untuk MySQL & PostgreSQL), Filter Status Rekrutmen, dan tombol Reset.

Tampilan responsif untuk perangkat desktop maupun mobile.

2. Panel Admin CRUD (/admin/modul)

Autentikasi Admin (/admin/login): Dilindungi middleware auth bawaan Laravel dengan session cookie yang aman di lingkungan serverless Vercel.

CRUD Lengkap (Create, Read, Update, Delete): Mengelola seluruh data dan Kolom Modul Khusus pada tabel ukm_programs.

Penerapan Prinsip IMK: Validasi input form, notifikasi status (flash message), serta dialog konfirmasi sebelum penghapusan data (error prevention).

Teknologi yang Digunakan

Framework Backend: Laravel 13 (PHP)

Frontend & Styling: Blade Template, Tailwind CSS, Vite

Database: PostgreSQL (Supabase — Production) & MySQL (Laragon — Local Development)

Deployment: Vercel (vercel-php@0.7.4, Node.js 20.x)

Development Tools: Antigravity IDE, Stitch (Perancangan UI/IMK), Git & GitHub

Struktur Proyek Penting

portal-kemahasiswaan-poliban/
├── api/
│   └── index.php                  # Entrypoint serverless PHP untuk Vercel
├── app/
│   ├── Http/Controllers/
│   │   ├── AdminAuthController.php
│   │   └── UkmProgramController.php
│   └── Models/
│       └── UkmProgram.php         # Model Modul Khusus (ukm_programs)
├── database/
│   ├── migrations/                # Skema tabel clubs, club_events, ukm_programs
│   └── seeders/
│       └── UkmProgramSeeder.php   # Data awal UKM & akun admin
├── resources/views/
│   ├── modul/public.blade.php     # Halaman publik Modul Khusus
│   └── admin/                     # Login & halaman CRUD Admin
├── routes/web.php                 # Routing publik, autentikasi, dan admin CRUD
├── vercel.json                    # Konfigurasi build, outputDirectory, & routing Vercel
└── .gitignore                     # Mengecualikan vendor/, node_modules/, .env, dll.


Panduan Instalasi Lokal

Clone repositori

git clone https://github.com/username/portal-kemahasiswaan-uas-23.git
cd portal-kemahasiswaan-uas-23


Install dependensi PHP & JavaScript

composer install
npm install


Konfigurasi Environment
Salin file .env.example menjadi .env, lalu sesuaikan koneksi database lokal (DB_CONNECTION=mysql atau pgsql untuk Supabase):

cp .env.example .env
php artisan key:generate


Jalankan Migrasi & Seeder

php artisan migrate
php artisan db:seed --class=UkmProgramSeeder


Build Aset & Jalankan Server Lokal

npm run build
php artisan serve


Akses aplikasi di http://127.0.0.1:8000 dan halaman modul khusus di http://127.0.0.1:8000/modul-ukm.

Akun Demo Admin

Untuk menguji fitur CRUD di /admin/login:

Email: admin@poliban.ac.id

Password: poliban2026

Catatan Deployment Vercel

outputDirectory pada vercel.json diarahkan ke public agar aset hasil build Vite dapat diakses dengan benar.

Seluruh kredensial sensitif (APP_KEY, APP_URL, DB_HOST, DB_DATABASE, DB_USERNAME, DB_PASSWORD) disimpan melalui Environment Variables di dashboard Vercel.
