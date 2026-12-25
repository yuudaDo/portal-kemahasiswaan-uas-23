# Product Requirements Document (PRD)
# Portal Kemahasiswaan — Poliban

## 1. Ringkasan Proyek
Portal Kemahasiswaan adalah situs web resmi unit kemahasiswaan perguruan tinggi yang menyajikan informasi kelembagaan, berita, pengumuman, layanan mahasiswa, serta modul utama berupa **Direktori Unit Kegiatan Mahasiswa (UKM)** dan **Agenda Kegiatan Mahasiswa**.

## 2. Stack & Spesifikasi Teknis
- **Framework & Frontend:** Laravel 13, Blade, Tailwind CSS, Alpine.js
- **Database:** MySQL (lokal), PostgreSQL di Supabase (produksi)
- **Hosting / Deployment:** Vercel
- **Responsivitas Wajib:** Tampilan rapi tanpa *horizontal scroll* pada lebar layar **360 px** (mobile) dan **1366 px** (desktop).

## 3. Aktor & Hak Akses (Role-Based Access)
| Role | Hak Akses |
| :--- | :--- |
| **Pengunjung / Mahasiswa (Publik)** | Melihat seluruh halaman publik, mencari & memfilter direktori UKM, melihat detail UKM, serta memfilter agenda kegiatan UKM tanpa login. |
| **Admin Kemahasiswaan** | Login ke dashboard admin, mengelola konten dasar portal (berita, pengumuman, visi-misi, prodi, fasilitas), serta melakukan CRUD penuh pada data `clubs` (UKM) dan `club_events` (Agenda Kegiatan). |

## 4. Fitur Publik (Halaman Pengunjung)
### A. Fitur Dasar Portal
1. **Navbar & Hero Section:** Navigasi responsif (menu *hamburger* di mobile 360 px), banner utama dengan judul portal, deskripsi singkat, dan tombol aksi cepat menuju Direktori UKM & Agenda Kegiatan.
2. **Sambutan Pimpinan:** Foto, nama, jabatan (Wakil Rektor III / Kepala Biro Kemahasiswaan), dan pesan sambutan singkat.
3. **Berita Kemahasiswaan:** Daftar berita prestasi/kegiatan mahasiswa terbaru (judul, thumbnail, tanggal, ringkasan, halaman/modal baca detail).
4. **Pengumuman:** Daftar pengumuman penting (beasiswa, jadwal kegiatan, surat edaran) lengkap dengan tanggal publikasi.
5. **Visi & Misi:** Bagian khusus yang menampilkan visi, misi, dan nilai inti bidang kemahasiswaan.
6. **Program Studi:** Ringkasan daftar program studi di kampus (nama prodi, jenjang, deskripsi singkat) yang dinaungi layanan kemahasiswaan.
7. **Fasilitas Kemahasiswaan:** Informasi sarana pendukung mahasiswa (sekretariat UKM, gelanggang olahraga, aula, ruang kreatif, klinik kampus).
8. **Footer:** Alamat kantor kemahasiswaan, kontak (email/telepon), tautan cepat, media sosial, dan hak cipta.

### B. Modul Khusus: Direktori UKM & Agenda Kegiatan
1. **Direktori UKM (`clubs`):**
   - Menampilkan kartu (card) seluruh UKM aktif (logo/ikon, nama UKM, kategori, deskripsi singkat, jadwal rutin).
   - Fitur **pencarian nama UKM** dan **filter kategori** (Olahraga, Seni & Budaya, Penalaran & Riset, Kerohanian, Minat Khusus) secara interaktif menggunakan Alpine.js.
   - Modal atau halaman detail UKM yang menampilkan profil lengkap, jadwal pertemuan, kontak pengurus, dan daftar agenda milik UKM tersebut.
2. **Agenda Kegiatan (`club_events`):**
   - Menampilkan daftar agenda kegiatan UKM lengkap dengan tanggal, waktu, lokasi, nama UKM penyelenggara, dan status kegiatan (*Akan Datang*, *Berlangsung*, *Selesai*).
   - Filter agenda berdasarkan **status** atau **UKM penyelenggara** agar mahasiswa mudah menemukan acara terdekat.

## 5. Fitur Admin (Panel Pengelola)
- Autentikasi login/logout khusus Admin Kemahasiswaan.
- Ringkasan statistik dashboard (total UKM aktif, total agenda bulan ini, jumlah berita & pengumuman).
- **CRUD Direktori UKM (`clubs`):** Tambah, ubah, lihat, nonaktifkan, dan hapus data UKM.
- **CRUD Agenda Kegiatan (`club_events`):** Tambah, ubah, lihat, dan hapus agenda kegiatan yang berelasi dengan UKM tertentu.
- **CRUD Konten Dasar:** Manajemen berita, pengumuman, program studi, dan fasilitas.

## 6. Rancangan Data Utama
### Tabel `clubs` (Direktori UKM)
- `id` (BigInt, Primary Key)
- `name` (Varchar 150) — Nama UKM
- `slug` (Varchar 160, Unique)
- `category` (Varchar 50) — Olahraga, Seni, Penalaran, Kerohanian, Minat Khusus
- `description` (Text) — Profil dan tujuan UKM
- `schedule` (Varchar 150) — Jadwal rutin (misal: "Rabu & Jumat, 16.00 WITA")
- `contact_info` (Varchar 150) — Email/Instagram/WhatsApp narahubung
- `logo_url` (Varchar 255, Nullable)
- `is_active` (Boolean, Default: true)
- `created_at`, `updated_at` (Timestamps)

### Tabel `club_events` (Agenda Kegiatan UKM)
- `id` (BigInt, Primary Key)
- `club_id` (BigInt, Foreign Key -> `clubs.id`, Cascade Delete)
- `title` (Varchar 200) — Judul kegiatan
- `description` (Text) — Detail acara
- `event_date` (Date) — Tanggal pelaksanaan
- `event_time` (Varchar 50) — Waktu pelaksanaan
- `location` (Varchar 150) — Lokasi / gedung
- `status` (Enum: `upcoming`, `ongoing`, `completed`)
- `poster_url` (Varchar 255, Nullable)
- `created_at`, `updated_at` (Timestamps)

*(Tabel pendukung portal: `users`, `news`, `announcements`, `study_programs`, `facilities`)*

## 7. Kriteria Selesai (Definition of Done)
1. Seluruh fitur dasar portal dan modul khusus (Direktori UKM + Agenda Kegiatan) tampil dan berfungsi sesuai desain hasil ekspor Google Stitch.
2. Filter kategori UKM, pencarian UKM, dan filter agenda kegiatan berjalan lancar tanpa error di konsol browser.
3. Tata letak teruji rapi, terbaca jelas, dan bebas *horizontal overflow* pada resolusi **360 px** (mobile) dan **1366 px** (desktop).
4. Kode bersih, terstruktur (Blade/HTML, Tailwind CSS, Alpine.js), tidak mengandung `.env` atau API key di repositori GitHub.
5. Aplikasi dapat diakses secara online (Vercel) tanpa perlu login.