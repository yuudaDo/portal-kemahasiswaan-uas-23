# AGENTS.md — Panduan Kerja Agen AI (Portal Kemahasiswaan)

## 1. Konteks Proyek
Proyek ini adalah **Portal Kemahasiswaan Perguruan Tinggi** (Project #23) dengan fokus modul khusus **Direktori UKM (`clubs`)** dan **Agenda Kegiatan (`club_events`)**. Seluruh kebutuhan fitur merujuk pada `docs/PRD.md`, dan referensi visual merujuk pada hasil ekspor desain di folder `design/`.

## 2. Tech Stack & Standar Kode
- **Framework/Templating:** Laravel 13 & Blade (atau HTML statis terstruktur saat tahap prototipe frontend sebelum integrasi penuh).
- **Styling:** Tailwind CSS (gunakan *utility classes* standar, hindari inline CSS kecuali sangat diperlukan).
- **Interaktivitas:** Alpine.js (untuk menu mobile, filter kategori UKM, pencarian real-time, filter agenda kegiatan, dan modal detail UKM).
- **Database:** MySQL untuk pengembangan lokal, PostgreSQL (Supabase) untuk produksi.

## 3. Aturan Antarmuka & Responsivitas
- Wajib mengutamakan pendekatan **mobile-first**.
- Pastikan tampilan teruji rapi pada lebar **360 px** (tanpa teks terpotong, tanpa tombol menumpuk, dan tanpa *horizontal scroll*) serta **1366 px** (proporsional dengan max-width container yang nyaman dibaca).
- Pertahankan hierarki visual, warna, dan tata letak sesuai hasil ekspor di folder `design/`.
- Gunakan bahasa Indonesia yang baku, komunikatif, dan konsisten untuk seluruh teks antarmuka serta data dummy UKM dan agenda.

## 4. Struktur Direktori Wajib
- `docs/PRD.md`: Spesifikasi produk utama.
- `docs/prompt-desain.md` & `docs/prompt-frontend.md`: Dokumentasi seluruh prompt yang digunakan.
- `design/`: Hasil ekspor desain dari Google Stitch melalui MCP.
- Jangan mengubah atau menghapus file bukti di `docs/` dan `design/` tanpa instruksi eksplisit.

## 5. Aturan Keamanan & Git
- **DILARANG KERAS** menuliskan API key, password database, atau kredensial rahasia langsung di dalam kode maupun file markdown.
- Pastikan `.env` selalu terdaftar di dalam `.gitignore`.
- Setiap perubahan kode harus rapi, modular, dan mudah dijelaskan oleh pengembang (mahasiswa) saat sesi demo.