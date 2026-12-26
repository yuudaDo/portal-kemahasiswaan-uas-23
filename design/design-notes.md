# Catatan Desain UI — Portal Kemahasiswaan Poliban

Dokumen ini merangkum sistem desain (palet warna, tipografi, token layout, dan komponen utama) dari hasil ekspor Google Stitch untuk proyek **Portal Kemahasiswaan** (`projects/10833525014615610625`) berdasarkan file:
- [desktop-1366.html](file:///e:/IMK-UAS/portal-kemahasiswaan-poliban/design/desktop-1366.html) (`1366 × 4855`, `DESKTOP`)
- [mobile-390.html](file:///e:/IMK-UAS/portal-kemahasiswaan-poliban/design/mobile-390.html) (`390 × 8341`, `MOBILE`)
- [stitch-metadata.json](file:///e:/IMK-UAS/portal-kemahasiswaan-poliban/design/stitch-metadata.json)

---

## 1. Palet Warna (`tailwind.config`)

Kedua file HTML menggunakan konfigurasi Tailwind CSS yang identik untuk seluruh token warna:

### A. Warna Identitas & Aksen Utama
| Token | Hex | Penggunaan Utama |
| :--- | :--- | :--- |
| `navy` / `primary` | `#0F2A4A` | Latar Navbar brand icon, Hero section, Footer, Visi card, tab aktif, tombol utama (`Masuk Admin`, `Lihat Detail`), kotak tanggal agenda |
| `on-navy` / `on-primary` | `#FFFFFF` | Teks dan ikon di atas latar `navy` / `primary` |
| `amber` | `#F59E0B` | Tombol CTA utama (`Jelajahi Direktori UKM`), border atas footer (`border-t-4`), angka statistik hero, aksen ikon/judul footer, badge kategori Seni & Budaya |
| `on-amber` | `#0F2A4A` | Teks di atas latar `amber` |
| `primary-container` | `#EBF1FF` | Latar badge info peminjaman fasilitas, ikon Prodi, badge nama UKM pada agenda, teks sekunder terang di atas latar `navy` |
| `on-primary-container` | `#0F2A4A` | Teks di atas `primary-container` |
| `secondary` | `#855300` | Label kategori section (*eyebrow text*), ikon jadwal/lokasi pada kartu UKM & agenda, tanggal berita |
| `on-secondary` | `#FFFFFF` | Teks di atas `secondary` |
| `secondary-container` | `#FFEEDE` | Latar badge pengumuman kategori `Beasiswa` |
| `on-secondary-container` | `#653E00` | Teks di atas `secondary-container` |

### B. Warna Netral, Permukaan & Garis
| Token | Hex | Penggunaan Utama |
| :--- | :--- | :--- |
| `background` | `#F8FAFC` | Latar dasar `<body>`, section Berita & Pengumuman, section Fasilitas |
| `on-background` | `#0B1C30` | Warna teks utama di atas `background` |
| `surface` | `#FFFFFF` | Kartu UKM, kartu agenda, kartu berita, panel pengumuman, navbar sticky, modal detail |
| `on-surface` | `#0B1C30` | Teks utama di atas `surface` |
| `surface-container-low` | `#F8FAFC` | Footer kartu UKM & fasilitas, kotak Misi Utama, panel info jadwal di modal |
| `surface-container` | `#F1F5F9` | Latar section Direktori UKM, badge pengumuman `Edaran` |
| `surface-container-high` | `#E2E8F0` | Kotak tanggal & badge status agenda `Selesai` |
| `on-surface-variant` | `#43474E` | Teks deskripsi paragraf, link navigasi non-aktif, subteks |
| `outline` | `#64748B` | Border kartu UKM, kartu agenda, input pencarian, garis pemisah di Hero/Footer |
| `outline-variant` | `#CBD5E1` | Border halus antar section, kartu berita, panel pengumuman, kartu Prodi |

### C. Warna Status Semantik
| Token | Hex | Penggunaan Utama |
| :--- | :--- | :--- |
| `success` / `on-success` | `#047857` / `#FFFFFF` | Badge status agenda `Berlangsung`, badge UKM kategori `Minat Khusus` |
| `success-container` / `on-success-container` | `#D1FAE5` / `#065F46` | Badge pengumuman `Kompetisi` |
| `info` / `on-info` | `#0369A1` / `#FFFFFF` | Badge status agenda `Akan Datang`, badge UKM kategori `Olahraga` |
| `info-container` / `on-info-container` | `#E0F2FE` / `#075985` | Token kontainer info tambahan |
| `error` / `on-error` | `#BA1A1A` / `#FFFFFF` | Token status error |

---

## 2. Tipografi & Skala Ukuran

### A. Keluarga Font (Google Fonts)
- **`display` / `headline` / `title` / `label`:** `"Plus Jakarta Sans", sans-serif` (bobot `600`, `700`, `800`)
- **`body`:** `"Be Vietnam Pro", sans-serif` (bobot `400`, `500`)
- **`mono`:** `"Fira Code", monospace` (bobot `500`)
- **Ikon:** `Material Symbols Outlined` (`wght,FILL@100..700,0..1`), dengan helper CSS `.material-symbols-outlined` untuk perataan vertikal dan ukuran `1em`.

### B. Skala `fontSize`
| Token | Ukuran / Line Height | Letter Spacing | Weight |
| :--- | :--- | :--- | :--- |
| `display-lg` | `44px` / `52px` | `-0.5px` | `800` |
| `display-lg-mobile` | `30px` / `38px` | `-0.25px` | `800` |
| `headline-lg` | `32px` / `40px` | `-0.25px` | `700` |
| `headline-md` | `24px` / `32px` | `-0.15px` | `700` |
| `headline-sm` | `20px` / `28px` | `0` | `600` |
| `title-lg` | `18px` / `26px` | `0` | `600` |
| `title-md` | `16px` / `24px` | `0` | `600` |
| `body-lg` | `16px` / `26px` | `0` | `400` |
| `body-md` | `14px` / `22px` | `0` | `400` |
| `body-sm` | `12px` / `18px` | `0` | `400` |
| `label-lg` | `14px` / `20px` | `0` | `600` |
| `label-md` | `12px` / `16px` | `0` | `600` |
| `label-sm` | `12px` / `14px` | `0.25px` | `600` |
| `mono-md` | `14px` / `20px` | `0` | `500` |

---

## 3. Token Layout, Spacing, Radius & Transisi

- **Container Desktop:** `max-w-7xl mx-auto` dengan padding horizontal `page-margin-mobile` (`16px`) di mobile dan `page-margin` (`24px`) pada breakpoint `lg`.
- **Padding Vertikal Section:** `section-y-mobile` (`40px`) dan `section-y` (`64px` pada `lg`).
- **Gutter Spacing:** `gutter-xs` (`4px`), `gutter-sm` (`8px`), `gutter-md` (`16px`), `gutter-lg` (`24px`), `gutter-xl` (`32px`).
- **Border Radius:** `sm` (`6px`), `DEFAULT` (`8px`), `md` (`12px`), `lg` (`16px`), `xl` (`24px`), `full` (`9999px`).
- **Transisi:**
  - `state-change`: durasi `150ms`, delay `0ms`, timing `ease-out`
  - `surface-enter`: durasi `250ms`, delay `0ms`, timing `cubic-bezier(0.2, 0, 0, 1)`

---

## 4. Ringkasan 9 Bagian & Komponen Utama

1. **Navbar Sticky (`<header>`):**
   - Logo ikon `school` + teks `Portal Kemahasiswaan Poliban`.
   - Desktop (`lg:flex`): 6 tautan navigasi (`Beranda`, `Tentang`, `Berita`, `UKM`, `Agenda`, `Fasilitas`) + tombol `Masuk Admin` (`data-component-id="button-with-icon"`).
   - Mobile: tombol hamburger `#mobile-menu-toggle` (`data-component-id="button-icon"`) yang membuka drawer `#mobile-nav-drawer`.
2. **Hero Section (`#beranda`):**
   - Latar `bg-navy`, badge pil `Biro Kemahasiswaan Poliban`, headline `display-lg`, deskripsi singkat.
   - 2 CTA: `Jelajahi Direktori UKM` (`button-secondary`, `bg-amber`) dan `Lihat Agenda Kegiatan` (`button-tertiary`, outline).
   - Grid 3 kolom statistik ringkas (`24+ UKM Aktif`, `120+ Agenda/Tahun`, `5.000+ Mahasiswa Aktif`) + gambar kampus (`aspect-video` / `aspect-[4/3]`).
3. **Sambutan Pimpinan (`#tentang`):**
   - Layout responsif foto profil Wakil Rektor Bidang Kemahasiswaan & Alumni (`Dr. H. Ahmad Fauzan, M.T.`) dan blok kutipan sambutan.
4. **Modul Khusus 1 — Direktori UKM (`#ukm`):**
   - Input pencarian `#ukm-search-input` (`data-component-id="input-field-icon"`).
   - 6 tab filter kategori (`Semua`, `Olahraga`, `Seni & Budaya`, `Penalaran`, `Kerohanian`, `Minat Khusus`).
   - Grid kartu UKM (`grid-cols-1 md:grid-cols-2 lg:grid-cols-3`, `data-component-id="card-action"`) memuat 6 contoh UKM (Robotika, Paduan Suara, Mapala, Futsal, Kewirausahaan, Fotografi & Sinema) lengkap dengan ikon, badge kategori, deskripsi 2 baris (`line-clamp-2`), jadwal rutin, dan tombol `Lihat Detail`.
   - **Modal Detail UKM (`#ukm-modal`):** Tersedia di `desktop-1366.html` untuk menampilkan judul, deskripsi lengkap, dan jadwal/lokasi UKM saat tombol `.ukm-detail-btn` diklik.
5. **Modul Khusus 2 — Agenda Kegiatan UKM (`#agenda`):**
   - 4 tab filter status (`Semua`, `Akan Datang`, `Berlangsung`, `Selesai`).
   - Grid kartu agenda (`grid-cols-1 lg:grid-cols-2`) dengan kotak tanggal (`28 OKT`, `25 OKT`, `04 NOV`, `12 OKT`), badge penyelenggara, badge status berwarna (`info`, `success`, `surface-container-high`), waktu, dan lokasi.
6. **Berita & Pengumuman (`#berita`):**
   - Layout 12 kolom (`lg:col-span-7` untuk 3 kartu berita `card-elevated` + `lg:col-span-5` untuk panel `Pengumuman Penting` berisi 4 item berlabel `Beasiswa`, `Pendaftaran UKM`, `Edaran`, `Kompetisi`).
7. **Visi, Misi & Program Studi:**
   - 2 kartu sejajar (`Visi Kemahasiswaan` berlatar `bg-navy` dan `Misi Utama` berlatar `bg-surface-container-low`).
   - Grid 6 kartu Program Studi (`card-interactive`): Teknik Informatika, Sistem Informasi, Manajemen, Akuntansi, Desain Komunikasi Visual, Ilmu Komunikasi.
8. **Fasilitas Kemahasiswaan (`#fasilitas`):**
   - Badge informasi `Pengajuan pinjam ruang H-3 kegiatan`.
   - Grid 4 kartu fasilitas (`Sekretariat UKM`, `Gelanggang Olahraga`, `Aula Mahasiswa`, `Ruang Kreatif`) dengan foto, deskripsi singkat, serta footer kapasitas dan jam operasional.
9. **Footer:**
   - Latar `bg-navy` dengan aksen garis atas `border-t-4 border-amber`, alamat Biro Administrasi Kemahasiswaan & Alumni, jam layanan, tautan cepat, kontak resmi (`kemahasiswaan@poliban.ac.id`, `(0511) 3305052`, `poliban.ac.id`), ikon SVG Instagram & YouTube, dan teks hak cipta.

---

## 5. Catatan Perbedaan Desktop vs Mobile & Panduan Implementasi Laravel + Alpine.js

1. **Modal Detail UKM:** Pada `desktop-1366.html`, elemen `#ukm-modal` dan atribut `data-detail-title` / `data-detail-desc` / `data-detail-schedule` sudah tersedia pada tombol `.ukm-detail-btn`, sedangkan di `mobile-390.html` tombol `Lihat Detail` belum terhubung ke modal. Saat konversi ke Blade + Alpine.js, gunakan satu komponen `#ukm-modal` berbasis Alpine.js agar berfungsi penuh di viewport 360px maupun 1366px.
2. **Interaktivitas:** Prototipe Stitch menggunakan vanilla JS di bagian bawah dokumen untuk toggle menu mobile, filter kategori + pencarian UKM, filter status agenda, dan modal detail UKM. Pada tahap implementasi Laravel 13, logika tersebut dipindahkan ke state **Alpine.js** (`x-data`, `x-show`, `@click`, `x-model`) sesuai `docs/PRD.md` dan `AGENTS.md`.
3. **Aset Gambar:** URL gambar pada HTML ekspor berasal dari `lh3.googleusercontent.com/aida/...` hasil generate Stitch; untuk versi produksi Laravel/Vercel dapat dipertahankan sebagai fallback atau diganti aset lokal / URL gambar dari database.
