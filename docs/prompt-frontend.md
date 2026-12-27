# Prompt Frontend — Portal Kemahasiswaan (Project #23)

## Instruksi untuk Agen OpenCode
Baca `AGENTS.md`, `docs/PRD.md`, dan seluruh file referensi tampilan yang ada di folder `design/`.

Bangun halaman publik lengkap pada file `index.html` untuk **Portal Kemahasiswaan** menggunakan **HTML5, Tailwind CSS (CDN), dan Alpine.js (CDN)** dengan ketentuan berikut:

1. **Kesesuaian Desain & Bahasa:**
   - Ikuti skema warna (Biru Navy `#0F2A4A`, aksen Amber `#F59E0B`, latar putih/abu terang), tipografi (Plus Jakarta Sans / Inter), dan tata letak dari folder `design/`.
   - Gunakan bahasa Indonesia yang baku dan data dummy yang realistis untuk mahasiswa perguruan tinggi.

2. **Seluruh Fitur Dasar Wajib:**
   - **Navbar Sticky:** Logo Portal Kemahasiswaan, menu navigasi (Beranda, Sambutan, UKM, Agenda, Berita, Prodi, Fasilitas), serta tombol mobile hamburger yang berfungsi buka-tutup menggunakan Alpine.js (`x-data`, `x-show`).
   - **Hero Section:** Headline inspiratif, subjudul, 2 tombol CTA (scroll halus ke Direktori UKM dan Agenda Kegiatan), serta statistik ringkas (24+ UKM Aktif, 120+ Agenda/Tahun, 5.000+ Mahasiswa).
   - **Sambutan Pimpinan:** Foto/avatar Wakil Rektor III Bidang Kemahasiswaan, nama, jabatan, dan kutipan sambutan.
   - **Berita & Pengumuman:** 3 kartu Berita Kemahasiswaan (dengan modal baca berita lengkap menggunakan Alpine.js) berdampingan dengan daftar 4 Pengumuman terbaru (beasiswa, jadwal kegiatan, edaran).
   - **Visi & Misi:** Kartu Visi dan daftar poin Misi Kemahasiswaan.
   - **Program Studi:** Grid 6 Program Studi yang dinaungi kampus (Teknik Informatika, Sistem Informasi, Manajemen, Akuntansi, DKV, Ilmu Komunikasi).
   - **Fasilitas Kemahasiswaan:** Grid 4 fasilitas (Sekretariat UKM, Gelanggang Olahraga, Aula Mahasiswa, Ruang Kreatif).
   - **Footer:** Alamat kantor kemahasiswaan, email, telepon, tautan cepat, dan hak cipta.

3. **Modul Khusus (Wajib Interaktif dengan Alpine.js):**
   - **Direktori UKM (`clubs`):**
     - Minimal 8 data UKM beragam kategori (`Olahraga`, `Seni & Budaya`, `Penalaran`, `Kerohanian`, `Minat Khusus`).
     - Wajib punya **input pencarian nama UKM secara real-time** dan **tombol filter kategori** (Semua + 5 kategori) yang benar-benar memfilter daftar kartu.
     - Tombol **"Lihat Detail"** pada setiap kartu UKM yang membuka **modal detail UKM** berisi profil lengkap, jadwal rutin, kontak pengurus, dan daftar agenda milik UKM tersebut.
   - **Agenda Kegiatan UKM (`club_events`):**
     - Minimal 6 data agenda kegiatan yang terhubung dengan nama UKM di atas, memuat tanggal, waktu, lokasi, dan status (`Akan Datang`, `Berlangsung`, `Selesai`) dengan badge warna kontras.
     - Wajib punya **filter status kegiatan** (`Semua`, `Akan Datang`, `Berlangsung`, `Selesai`) menggunakan Alpine.js.

4. **Syarat Teknis & Responsivitas:**
   - Wajib rapi, terbaca jelas, dan **bebas horizontal scroll (`overflow-x-hidden`)** saat diuji pada lebar layar **360 px** (mobile) dan **1366 px** (desktop).
   - Pastikan tidak ada gambar yang rusak (gunakan ikon SVG atau placeholder gambar yang stabil) dan tidak ada error pada Console browser.