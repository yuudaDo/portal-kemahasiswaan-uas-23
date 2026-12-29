<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="Portal resmi kemahasiswaan Politeknik Negeri Banjarmasin. Temukan informasi UKM, agenda kegiatan, berita, dan layanan mahasiswa.">
  <title>Portal Kemahasiswaan Poliban</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = {
      theme: {
        extend: {
          colors: {
            navy: '#0F2A4A',
            'on-navy': '#FFFFFF',
            amber: '#F59E0B',
            'on-amber': '#0F2A4A',
            primary: '#0F2A4A',
            'on-primary': '#FFFFFF',
            'primary-container': '#EBF1FF',
            'on-primary-container': '#0F2A4A',
            secondary: '#855300',
            'on-secondary': '#FFFFFF',
            'secondary-container': '#FFEEDE',
            'on-secondary-container': '#653E00',
            background: '#F8FAFC',
            'on-background': '#0B1C30',
            surface: '#FFFFFF',
            'on-surface': '#0B1C30',
            'surface-container-low': '#F8FAFC',
            'surface-container': '#F1F5F9',
            'surface-container-high': '#E2E8F0',
            'on-surface-variant': '#43474E',
            outline: '#64748B',
            'outline-variant': '#CBD5E1',
            success: '#047857',
            'on-success': '#FFFFFF',
            'success-container': '#D1FAE5',
            'on-success-container': '#065F46',
            info: '#0369A1',
            'on-info': '#FFFFFF',
            'info-container': '#E0F2FE',
            error: '#BA1A1A'
          },
          fontFamily: {
            display: ['"Plus Jakarta Sans"', 'sans-serif'],
            headline: ['"Plus Jakarta Sans"', 'sans-serif'],
            title: ['"Plus Jakarta Sans"', 'sans-serif'],
            label: ['"Plus Jakarta Sans"', 'sans-serif'],
            body: ['"Be Vietnam Pro"', 'sans-serif']
          },
          boxShadow: {
            card: '0 1px 2px rgba(15,42,74,0.06), 0 6px 16px rgba(15,42,74,0.06)'
          }
        }
      }
    }
  </script>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@600;700;800&family=Be+Vietnam+Pro:wght@400;500&display=swap" rel="stylesheet">
  <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
  <style>
    [x-cloak] { display: none !important; }
    .material-symbol { width: 1em; height: 1em; display: inline-block; vertical-align: -0.125em; }
  </style>
</head>
<body class="bg-background text-on-background font-body antialiased overflow-x-hidden" x-data="portalApp()" x-effect="document.body.style.overflow = (selectedUkm || selectedNews) ? 'hidden' : ''" x-cloak>

  <!-- NAVBAR -->
  <header class="sticky top-0 z-40 bg-surface border-b border-outline-variant shadow-sm">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-6 h-16 lg:h-20 flex items-center justify-between gap-4">
      <a href="#beranda" class="flex items-center gap-2.5 shrink-0 min-w-0">
        <div class="w-10 h-10 rounded-lg bg-navy text-amber flex items-center justify-center shrink-0">
          <span class="inline-flex" aria-hidden="true" x-html="icon('school','w-5 h-5')"></span>
        </div>
        <div class="flex flex-col min-w-0">
          <span class="font-title text-sm sm:text-base font-bold text-navy leading-tight truncate">Portal Kemahasiswaan</span>
          <span class="font-label text-xs font-semibold text-outline truncate">Poliban</span>
        </div>
      </a>

      <nav aria-label="Navigasi Utama" class="hidden lg:flex items-center gap-6">
        <a href="#beranda" class="font-label text-sm font-semibold text-navy hover:text-secondary transition-colors">Beranda</a>
        <a href="#sambutan" class="font-label text-sm font-semibold text-on-surface-variant hover:text-navy transition-colors">Tentang</a>
        <a href="#berita" class="font-label text-sm font-semibold text-on-surface-variant hover:text-navy transition-colors">Berita</a>
        <a href="#ukm" class="font-label text-sm font-semibold text-on-surface-variant hover:text-navy transition-colors">UKM</a>
        <a href="#agenda" class="font-label text-sm font-semibold text-on-surface-variant hover:text-navy transition-colors">Agenda</a>
        <a href="#fasilitas" class="font-label text-sm font-semibold text-on-surface-variant hover:text-navy transition-colors">Fasilitas</a>
        <a href="{{ route('modul.public') }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-primary-container text-navy font-label text-sm font-semibold hover:bg-amber hover:text-on-amber transition-colors">
          <span>Modul UKM</span>
        </a>
      </nav>

      <div class="flex items-center gap-2 shrink-0">
        <a href="{{ route('login') }}" class="hidden lg:inline-flex items-center justify-center px-4 py-2 rounded-lg bg-primary text-on-primary text-sm font-label font-semibold hover:opacity-90 transition">
          Masuk Admin
        </a>
        <button type="button" @@click="mobileMenu = !mobileMenu" :aria-expanded="mobileMenu.toString()" aria-controls="mobile-nav-drawer" aria-label="Buka menu navigasi" class="lg:hidden inline-flex items-center justify-center w-10 h-10 rounded-lg border border-outline-variant bg-surface text-navy hover:bg-surface-container-low transition">
          <span class="inline-flex" aria-hidden="true" x-html="icon(mobileMenu ? 'close' : 'menu', 'w-5 h-5')"></span>
        </button>
      </div>
    </div>

    <div id="mobile-nav-drawer" x-show="mobileMenu" x-transition class="lg:hidden bg-surface border-t border-outline-variant px-4 py-3">
      <nav aria-label="Navigasi Mobile" class="flex flex-col gap-1">
        <a href="#beranda" @@click="mobileMenu = false" class="py-2 font-label text-sm font-semibold text-navy">Beranda</a>
        <a href="#sambutan" @@click="mobileMenu = false" class="py-2 font-label text-sm font-semibold text-on-surface-variant">Tentang</a>
        <a href="#berita" @@click="mobileMenu = false" class="py-2 font-label text-sm font-semibold text-on-surface-variant">Berita</a>
        <a href="#ukm" @@click="mobileMenu = false" class="py-2 font-label text-sm font-semibold text-on-surface-variant">UKM</a>
        <a href="#agenda" @@click="mobileMenu = false" class="py-2 font-label text-sm font-semibold text-on-surface-variant">Agenda</a>
        <a href="#fasilitas" @@click="mobileMenu = false" class="py-2 font-label text-sm font-semibold text-on-surface-variant">Fasilitas</a>
        <a href="{{ route('modul.public') }}" class="mt-1 inline-flex items-center justify-center px-4 py-2 rounded-lg bg-primary-container text-navy font-label text-sm font-semibold">Modul UKM</a>
        <a href="{{ route('login') }}" class="mt-1 inline-flex items-center justify-center px-4 py-2 rounded-lg bg-primary text-on-primary font-label text-sm font-semibold">Masuk Admin</a>
      </nav>
    </div>
  </header>

  <!-- HERO -->
  <section id="beranda" class="bg-navy text-on-navy relative overflow-hidden">
    <div class="absolute inset-0 opacity-10 pointer-events-none" aria-hidden="true">
      <div class="absolute -top-24 -right-24 w-72 h-72 rounded-full bg-amber blur-3xl"></div>
      <div class="absolute bottom-0 left-0 w-64 h-64 rounded-full bg-white blur-3xl"></div>
    </div>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-6 py-12 sm:py-16 lg:py-20 relative">
      <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-8 items-center">
        <div class="lg:col-span-7 flex flex-col gap-6">
          <div class="inline-flex items-center gap-2 self-start px-3 py-1.5 rounded-full bg-white/10 border border-white/20 text-primary-container">
            <span class="w-2 h-2 rounded-full bg-amber" aria-hidden="true"></span>
            <span class="font-label text-xs sm:text-sm font-semibold tracking-wide">Biro Kemahasiswaan Poliban</span>
          </div>
          <h1 class="font-display text-3xl sm:text-4xl lg:text-[44px] lg:leading-[52px] font-extrabold tracking-tight text-balance">
            Wadah Pengembangan Bakat, Kepemimpinan, dan Prestasi Mahasiswa
          </h1>
          <p class="font-body text-base sm:text-lg leading-relaxed text-primary-container max-w-2xl">
            Temukan unit kegiatan mahasiswa yang sesuai minat Anda, ikuti agenda kampus terkini, dan raih prestasi bersama komunitas mahasiswa Politeknik Negeri Banjarmasin.
          </p>
          <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3 pt-1">
            <a href="#ukm" class="inline-flex items-center justify-center gap-2 px-6 py-3 rounded-lg bg-amber text-on-amber font-label font-semibold hover:brightness-95 transition shadow-sm">
              <span class="inline-flex" aria-hidden="true" x-html="icon('groups','w-5 h-5')"></span>
              <span>Jelajahi Direktori UKM</span>
            </a>
            <a href="#agenda" class="inline-flex items-center justify-center gap-2 px-6 py-3 rounded-lg border border-white/40 text-on-navy font-label font-semibold hover:bg-white/10 transition">
              <span class="inline-flex" aria-hidden="true" x-html="icon('calendar_month','w-5 h-5')"></span>
              <span>Lihat Agenda Kegiatan</span>
            </a>
          </div>
          <div class="grid grid-cols-3 gap-4 pt-6 border-t border-white/20 mt-2">
            <div>
              <p class="font-headline text-2xl sm:text-3xl font-bold text-amber tabular-nums">24+</p>
              <p class="text-xs sm:text-sm text-primary-container mt-1">UKM Aktif</p>
            </div>
            <div>
              <p class="font-headline text-2xl sm:text-3xl font-bold text-amber tabular-nums">120+</p>
              <p class="text-xs sm:text-sm text-primary-container mt-1">Agenda/Tahun</p>
            </div>
            <div>
              <p class="font-headline text-2xl sm:text-3xl font-bold text-amber tabular-nums">5.000+</p>
              <p class="text-xs sm:text-sm text-primary-container mt-1">Mahasiswa Aktif</p>
            </div>
          </div>
        </div>
        <div class="lg:col-span-5">
          <div class="rounded-2xl overflow-hidden border border-white/15 shadow-2xl bg-surface/5">
            <img src="https://images.unsplash.com/photo-1523580494863-6f3031224c94?auto=format&fit=crop&w=1200&q=80" alt="Mahasiswa Politeknik Negeri Banjarmasin berkolaborasi dalam kegiatan kampus" class="w-full aspect-[4/3] object-cover" loading="eager" fetchpriority="high">
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- SAMBUTAN -->
  <section id="sambutan" class="bg-surface py-14 sm:py-16 lg:py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-6">
      <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-center">
        <div class="lg:col-span-4">
          <div class="max-w-sm mx-auto lg:mx-0">
            <div class="rounded-2xl overflow-hidden border border-outline-variant shadow-card bg-surface-container">
              <img src="https://images.unsplash.com/photo-1560250097-0b93528c311a?auto=format&fit=crop&w=900&q=80" alt="Foto pimpinan bidang kemahasiswaan Poliban" class="w-full aspect-[4/5] object-cover object-top" loading="lazy">
            </div>
            <div class="mt-4 text-center lg:text-left">
              <p class="font-headline text-lg font-bold text-navy">Dr. H. Ahmad Fauzan, M.T.</p>
              <p class="text-sm text-on-surface-variant">Wakil Rektor III Bidang Kemahasiswaan</p>
            </div>
          </div>
        </div>
        <div class="lg:col-span-8">
          <p class="font-label text-sm font-semibold text-secondary tracking-wide uppercase mb-3">Sambutan Pimpinan</p>
          <h2 class="font-headline text-2xl sm:text-3xl lg:text-[32px] lg:leading-[40px] font-bold text-navy mb-6 text-balance">Membangun Karakter Unggul, Kreatif, dan Berdaya Saing</h2>
          <div class="relative bg-surface-container-low border border-outline-variant rounded-2xl p-6 sm:p-8">
            <span class="absolute top-4 left-4 text-amber/30 select-none" aria-hidden="true" x-html="icon('format_quote','w-12 h-12')"></span>
            <div class="relative space-y-4 text-on-surface-variant leading-relaxed">
              <p>Selamat datang di Portal Kemahasiswaan Politeknik Negeri Banjarmasin. Kami berkomitmen menghadirkan ekosistem kampus yang mendukung mahasiswa untuk berkembang tidak hanya secara akademik, tetapi juga dalam kepemimpinan, kreativitas, dan kepedulian sosial.</p>
              <p>Melalui berbagai Unit Kegiatan Mahasiswa dan agenda pembinaan yang terarah, kami mengajak seluruh mahasiswa untuk aktif berkarya, berorganisasi, dan meraih prestasi di tingkat regional maupun nasional. Mari manfaatkan fasilitas dan peluang yang ada untuk masa depan yang gemilang.</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- DIREKTORI UKM -->
  <section id="ukm" class="bg-surface-container py-14 sm:py-16 lg:py-20 border-y border-outline-variant">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-6">
      <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-6 mb-8">
        <div class="max-w-2xl">
          <p class="font-label text-sm font-semibold text-secondary tracking-wide uppercase mb-2">Direktori Unit Kegiatan Mahasiswa</p>
          <h2 class="font-headline text-2xl sm:text-3xl lg:text-[32px] lg:leading-[40px] font-bold text-navy text-balance">Temukan Komunitas &amp; Minat Anda</h2>
          <p class="mt-3 text-on-surface-variant leading-relaxed">Jelajahi UKM aktif di Poliban, cari berdasarkan nama, dan filter sesuai kategori minat Anda.</p>
        </div>
        <div class="w-full lg:w-80">
          <label for="ukm-search" class="sr-only">Cari nama UKM</label>
          <div class="relative">
            <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-outline inline-flex" aria-hidden="true" x-html="icon('search','w-5 h-5')"></span>
            <input id="ukm-search" x-model="searchUkm" type="search" placeholder="Cari nama UKM..." class="w-full pl-11 pr-4 py-3 rounded-lg border border-outline/40 bg-surface text-on-surface placeholder:text-outline/90 focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary shadow-sm">
          </div>
        </div>
      </div>

      <div class="flex flex-wrap items-center gap-2 mb-8" aria-label="Filter kategori UKM">
        <template x-for="cat in ukmCategories" :key="cat">
          <button @@click="activeUkmCategory = cat" :class="activeUkmCategory === cat ? 'bg-navy text-on-navy border-navy shadow-sm' : 'bg-surface text-navy border-outline/40 hover:bg-primary-container'" class="inline-flex items-center px-4 py-2 rounded-full border text-sm font-label font-semibold transition-colors">
            <span x-text="cat"></span>
          </button>
        </template>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5 lg:gap-6">
        <template x-for="ukm in filteredUkms" :key="ukm.id">
          <article class="bg-surface rounded-xl border border-outline/25 shadow-card overflow-hidden flex flex-col h-full hover:border-navy/40 transition-colors">
            <div class="p-5 flex flex-col gap-4 flex-1">
              <div class="flex items-start justify-between gap-3">
                <div class="w-12 h-12 rounded-xl bg-navy text-amber flex items-center justify-center shrink-0">
                  <span class="inline-flex" aria-hidden="true" x-html="icon(ukm.icon,'w-6 h-6')"></span>
                </div>
                <span class="inline-flex items-center px-3 py-1 rounded-full text-[11px] font-label font-semibold border" :class="categoryBadge(ukm.category)">
                  <span x-text="ukm.category"></span>
                </span>
              </div>
              <div>
                <h3 class="font-title text-lg font-semibold text-navy leading-snug" x-text="ukm.name"></h3>
                <p class="mt-2 text-sm text-on-surface-variant leading-relaxed line-clamp-2" x-text="ukm.short"></p>
              </div>
            </div>
            <div class="px-5 py-4 bg-surface-container-low border-t border-outline-variant flex flex-wrap items-center justify-between gap-3 mt-auto">
              <div class="flex items-center gap-2 text-navy min-w-0">
                <span class="text-secondary shrink-0 inline-flex" aria-hidden="true" x-html="icon('schedule','w-[18px] h-[18px]')"></span>
                <span class="text-xs sm:text-sm truncate" x-text="ukm.schedule"></span>
              </div>
              <button @@click="openUkm(ukm)" class="shrink-0 inline-flex items-center px-4 py-2 rounded-lg bg-primary text-on-primary text-sm font-label font-semibold hover:opacity-90 transition">
                Lihat Detail
              </button>
            </div>
          </article>
        </template>
      </div>
      <div x-show="filteredUkms.length === 0" class="mt-6 bg-surface border border-dashed border-outline/40 rounded-xl p-8 text-center">
        <span class="text-outline mb-2 inline-flex justify-center" aria-hidden="true" x-html="icon('search_off','w-10 h-10')"></span>
        <p class="font-title text-navy font-semibold">UKM tidak ditemukan</p>
        <p class="text-sm text-on-surface-variant mt-1">Coba kata kunci lain atau pilih kategori berbeda.</p>
      </div>
    </div>
  </section>

  <!-- AGENDA KEGIATAN -->
  <section id="agenda" class="bg-surface py-14 sm:py-16 lg:py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-6">
      <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-6 mb-8">
        <div class="max-w-2xl">
          <p class="font-label text-sm font-semibold text-secondary tracking-wide uppercase mb-2">Kalender Aktivitas Kampus</p>
          <h2 class="font-headline text-2xl sm:text-3xl lg:text-[32px] lg:leading-[40px] font-bold text-navy text-balance">Agenda Kegiatan UKM</h2>
          <p class="mt-3 text-on-surface-variant leading-relaxed">Pantau jadwal lomba, seminar, pelatihan, dan kegiatan komunitas UKM Poliban.</p>
        </div>
        <div class="flex flex-wrap items-center gap-2" aria-label="Filter status agenda">
          <template x-for="st in agendaStatuses" :key="st">
            <button @@click="activeAgendaStatus = st" :class="activeAgendaStatus === st ? 'bg-navy text-on-navy border-navy shadow-sm' : 'bg-surface text-navy border-outline/40 hover:bg-primary-container'" class="px-4 py-2 rounded-full border text-sm font-label font-semibold transition-colors">
              <span x-text="st"></span>
            </button>
          </template>
        </div>
      </div>

      <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 lg:gap-5">
        <template x-for="ev in filteredAgenda" :key="ev.id">
          <article class="bg-surface rounded-xl border border-outline/25 shadow-card p-4 sm:p-5 flex gap-4 hover:border-navy/40 transition-colors">
            <div class="w-16 h-16 sm:w-20 sm:h-20 rounded-xl flex flex-col items-center justify-center shrink-0 border"
                 :class="ev.status === 'Selesai' ? 'bg-surface-container-high border-outline/30 text-navy' : 'bg-navy border-navy text-on-navy'">
              <span class="font-headline text-2xl sm:text-3xl font-bold tabular-nums leading-none" :class="ev.status === 'Selesai' ? 'text-navy' : 'text-amber'" x-text="ev.day"></span>
              <span class="font-label text-[11px] font-semibold uppercase mt-1 tracking-wide" x-text="ev.month"></span>
            </div>
            <div class="flex-1 min-w-0">
              <div class="flex flex-wrap items-center gap-2 mb-2">
                <span class="inline-flex items-center px-2.5 py-1 rounded-full bg-primary-container text-navy border border-outline-variant/60 text-[11px] font-label font-semibold" x-text="ev.club"></span>
                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-label font-semibold" :class="statusBadge(ev.status)" x-text="ev.status"></span>
              </div>
              <h3 class="font-title text-base sm:text-lg font-semibold text-navy leading-snug" x-text="ev.title"></h3>
              <div class="mt-3 flex flex-col sm:flex-row sm:flex-wrap gap-2 sm:gap-x-5 sm:gap-y-2 text-sm text-on-surface-variant">
                <span class="inline-flex items-center gap-1.5 min-w-0">
                  <span class="text-secondary shrink-0 inline-flex" aria-hidden="true" x-html="icon('schedule','w-[18px] h-[18px]')"></span>
                  <span class="truncate" x-text="ev.time"></span>
                </span>
                <span class="inline-flex items-center gap-1.5 min-w-0">
                  <span class="text-secondary shrink-0 inline-flex" aria-hidden="true" x-html="icon('location_on','w-[18px] h-[18px]')"></span>
                  <span class="truncate" x-text="ev.location"></span>
                </span>
              </div>
            </div>
          </article>
        </template>
      </div>
      <div x-show="filteredAgenda.length === 0" class="mt-6 bg-surface-container-low border border-dashed border-outline/40 rounded-xl p-8 text-center">
        <p class="font-title text-navy font-semibold">Belum ada agenda untuk status ini.</p>
      </div>
    </div>
  </section>

  <!-- PROGRAM UNGGULAN & JADWAL LATIHAN UKM -->
  <section id="program-ukm" class="bg-surface-container py-14 sm:py-16 lg:py-20 border-t border-outline-variant">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-6">
      <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-6 mb-8">
        <div class="max-w-2xl">
          <p class="font-label text-sm font-semibold text-secondary tracking-wide uppercase mb-2">Modul Khusus UKM</p>
          <h2 class="font-headline text-2xl sm:text-3xl lg:text-[32px] lg:leading-[40px] font-bold text-navy text-balance">Program Unggulan &amp; Jadwal Latihan UKM</h2>
          <p class="mt-3 text-on-surface-variant leading-relaxed">Ringkasan program unggulan, jadwal dan lokasi latihan, prestasi terbaik, serta status rekrutmen terbaru UKM Poliban.</p>
        </div>
        <a href="{{ route('modul.public') }}" class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-lg bg-primary text-on-primary text-sm font-label font-semibold hover:opacity-90 transition shadow-sm self-start lg:self-auto shrink-0">
          <span>Lihat Semua &amp; Cari</span>
          <span class="inline-flex" aria-hidden="true" x-html="icon('arrow_forward','w-[18px] h-[18px]')"></span>
        </a>
      </div>

      @if ($ukmPrograms->isEmpty())
        <div class="bg-surface border border-dashed border-outline/40 rounded-xl p-8 text-center">
          <p class="font-title text-navy font-semibold">Belum ada data program unggulan UKM.</p>
          <p class="text-sm text-on-surface-variant mt-1">Data program unggulan UKM akan tampil di sini setelah ditambahkan oleh admin.</p>
        </div>
      @else
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5 lg:gap-6">
          @foreach ($ukmPrograms as $program)
            <article class="bg-surface rounded-xl border border-outline/25 shadow-card overflow-hidden flex flex-col h-full hover:border-navy/40 transition-colors">
              <div class="p-5 flex flex-col gap-4 flex-1">
                <div class="flex flex-wrap items-start justify-between gap-2">
                  <span class="inline-flex items-center px-3 py-1 rounded-full bg-primary-container text-navy border border-outline-variant/60 text-[11px] font-label font-semibold">
                    {{ $program->kategori }}
                  </span>
                  <span class="inline-flex items-center px-3 py-1 rounded-full text-[11px] font-label font-semibold {{ $program->status_rekrutmen === 'Buka' ? 'bg-success text-on-success' : 'bg-surface-container-high text-navy border border-outline/30' }}">
                    Rekrutmen: {{ $program->status_rekrutmen }}
                  </span>
                </div>

                <div>
                  <h3 class="font-title text-lg font-semibold text-navy leading-snug break-words">{{ $program->nama_ukm }}</h3>
                </div>

                <div class="rounded-lg bg-surface-container-low border border-outline-variant/80 p-3.5">
                  <p class="text-[11px] font-label font-semibold uppercase tracking-wide text-secondary">Program Unggulan</p>
                  <p class="text-sm text-navy font-medium mt-1 leading-relaxed break-words">{{ $program->program_unggulan }}</p>
                </div>

                <div class="space-y-2 text-sm text-on-surface-variant">
                  <div class="flex items-start gap-2 min-w-0">
                    <span class="text-secondary shrink-0 mt-0.5 inline-flex" aria-hidden="true" x-html="icon('schedule','w-[18px] h-[18px]')"></span>
                    <span class="break-words"><strong class="font-label text-navy">Jadwal:</strong> {{ $program->jadwal_latihan }}</span>
                  </div>
                  <div class="flex items-start gap-2 min-w-0">
                    <span class="text-secondary shrink-0 mt-0.5 inline-flex" aria-hidden="true" x-html="icon('location_on','w-[18px] h-[18px]')"></span>
                    <span class="break-words"><strong class="font-label text-navy">Lokasi:</strong> {{ $program->lokasi_latihan }}</span>
                  </div>
                </div>
              </div>

              <div class="px-5 py-4 bg-surface-container-low border-t border-outline-variant mt-auto">
                <p class="text-[11px] font-label font-semibold uppercase tracking-wide text-outline mb-1">Prestasi Terbaik</p>
                <p class="text-xs sm:text-sm text-on-surface-variant leading-relaxed break-words">
                  {{ $program->prestasi_terbaik ?: 'Belum ada catatan prestasi terbaik.' }}
                </p>
              </div>
            </article>
          @endforeach
        </div>
      @endif
    </div>
  </section>

  <!-- BERITA & PENGUMUMAN -->
  <section id="berita" class="bg-background py-14 sm:py-16 lg:py-20 border-y border-outline-variant">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-6">
      <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-8">
        <div>
          <p class="font-label text-sm font-semibold text-secondary tracking-wide uppercase mb-2">Informasi Terkini</p>
          <h2 class="font-headline text-2xl sm:text-3xl lg:text-[32px] lg:leading-[40px] font-bold text-navy">Berita &amp; Pengumuman</h2>
        </div>
        <a href="#berita" class="inline-flex items-center gap-1 text-sm font-label font-semibold text-navy hover:text-secondary transition-colors">
          <span>Lihat semua informasi</span>
          <span class="inline-flex" aria-hidden="true" x-html="icon('arrow_forward','w-[18px] h-[18px]')"></span>
        </a>
      </div>
      <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-8">
        <div class="lg:col-span-7">
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
            <template x-for="(news, idx) in newsList" :key="news.id">
              <article class="bg-surface rounded-xl border border-outline-variant shadow-sm overflow-hidden flex flex-col" :class="idx === 0 ? 'sm:col-span-2 sm:flex-row' : ''">
                <div :class="idx === 0 ? 'sm:w-5/12' : ''" class="overflow-hidden bg-surface-container-high">
                  <img :src="news.image" :alt="news.title" class="w-full h-48 sm:h-full min-h-[180px] object-cover hover:scale-[1.02] transition-transform duration-300" loading="lazy">
                </div>
                <div class="p-5 flex flex-col" :class="idx === 0 ? 'sm:w-7/12' : 'flex-1'">
                  <div class="flex items-center gap-2 text-xs text-secondary font-label font-semibold mb-2">
                    <span class="inline-flex" aria-hidden="true" x-html="icon('calendar_today','w-4 h-4')"></span>
                    <span x-text="news.date"></span>
                  </div>
                  <h3 class="font-title text-base sm:text-lg font-semibold text-navy leading-snug" x-text="news.title"></h3>
                  <p class="mt-2 text-sm text-on-surface-variant leading-relaxed line-clamp-3" x-text="news.excerpt"></p>
                  <button @@click="openNews(news)" class="mt-4 inline-flex items-center gap-1 text-sm font-label font-semibold text-navy hover:text-secondary transition-colors self-start">
                    <span>Baca selengkapnya</span>
                    <span class="inline-flex" aria-hidden="true" x-html="icon('arrow_outward','w-4 h-4')"></span>
                  </button>
                </div>
              </article>
            </template>
          </div>
        </div>
        <div class="lg:col-span-5">
          <div class="bg-surface rounded-xl border border-outline-variant shadow-sm p-5 sm:p-6 h-full">
            <div class="flex items-center justify-between gap-3 mb-5">
              <h3 class="font-headline text-xl font-bold text-navy">Pengumuman Penting</h3>
              <span class="inline-flex items-center justify-center w-9 h-9 rounded-full bg-primary-container text-navy">
                <span class="inline-flex" aria-hidden="true" x-html="icon('campaign','w-5 h-5')"></span>
              </span>
            </div>
            <div class="space-y-4">
              <template x-for="ann in announcements" :key="ann.id">
                <article class="flex gap-4 pb-4 border-b border-outline-variant/70 last:border-b-0 last:pb-0">
                  <div class="w-11 h-11 rounded-lg flex items-center justify-center shrink-0" :class="ann.iconBg">
                    <span class="inline-flex" aria-hidden="true" x-html="icon(ann.icon,'w-5 h-5')"></span>
                  </div>
                  <div class="min-w-0">
                    <div class="flex flex-wrap items-center gap-2 mb-1">
                      <span class="inline-flex px-2 py-0.5 rounded-full text-[10px] font-label font-semibold" :class="ann.badgeClass" x-text="ann.tag"></span>
                      <span class="text-[11px] text-on-surface-variant" x-text="ann.date"></span>
                    </div>
                    <h4 class="font-title text-sm font-semibold text-navy leading-snug" x-text="ann.title"></h4>
                    <p class="text-xs text-on-surface-variant mt-1 leading-relaxed" x-text="ann.desc"></p>
                  </div>
                </article>
              </template>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- VISI MISI & PRODI -->
  <section id="prodi" class="bg-surface py-14 sm:py-16 lg:py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-6">
      <div class="grid grid-cols-1 lg:grid-cols-2 gap-5 lg:gap-6 mb-12">
        <div class="bg-navy text-on-navy rounded-2xl p-6 sm:p-8 shadow-card">
          <div class="flex items-center gap-3 mb-4">
            <span class="text-amber inline-flex" aria-hidden="true" x-html="icon('visibility','w-7 h-7')"></span>
            <h2 class="font-headline text-2xl font-bold">Visi Kemahasiswaan</h2>
          </div>
          <p class="text-primary-container leading-relaxed text-base sm:text-lg">
            Mewujudkan kemahasiswaan Politeknik Negeri Banjarmasin yang berkarakter, berprestasi, mandiri, dan berdaya saing nasional melalui pembinaan kegiatan yang inklusif dan berkelanjutan.
          </p>
        </div>
        <div class="bg-surface-container-low border border-outline-variant rounded-2xl p-6 sm:p-8">
          <div class="flex items-center gap-3 mb-4">
            <span class="text-secondary inline-flex" aria-hidden="true" x-html="icon('track_changes','w-7 h-7')"></span>
            <h2 class="font-headline text-2xl font-bold text-navy">Misi Utama</h2>
          </div>
          <ul class="space-y-3">
            <template x-for="(misi, i) in misiList" :key="i">
              <li class="flex gap-3 text-sm sm:text-base text-on-surface-variant leading-relaxed">
                <span class="mt-0.5 w-6 h-6 rounded-full bg-amber/15 text-secondary flex items-center justify-center shrink-0 font-label text-xs font-bold" x-text="i+1"></span>
                <span x-text="misi"></span>
              </li>
            </template>
          </ul>
        </div>
      </div>

      <div class="flex items-end justify-between gap-4 mb-6">
        <div>
          <p class="font-label text-sm font-semibold text-secondary tracking-wide uppercase mb-2">Layanan Lintas Program Studi</p>
          <h3 class="font-headline text-2xl sm:text-3xl font-bold text-navy">Program Studi yang Dilayani</h3>
        </div>
      </div>
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
        <template x-for="prodi in prodiList" :key="prodi.name">
          <article class="bg-surface rounded-xl border border-outline-variant p-5 flex gap-4 hover:border-navy/40 hover:shadow-sm transition">
            <div class="w-11 h-11 rounded-lg bg-primary-container text-navy flex items-center justify-center shrink-0">
              <span class="inline-flex" aria-hidden="true" x-html="icon(prodi.icon,'w-[22px] h-[22px]')"></span>
            </div>
            <div class="min-w-0">
              <div class="flex flex-wrap items-center gap-2">
                <h4 class="font-title text-base font-semibold text-navy" x-text="prodi.name"></h4>
                <span class="text-[10px] font-label font-semibold px-2 py-0.5 rounded-full bg-surface-container text-on-surface-variant border border-outline-variant" x-text="prodi.jenjang"></span>
              </div>
              <p class="mt-1.5 text-sm text-on-surface-variant leading-relaxed" x-text="prodi.desc"></p>
            </div>
          </article>
        </template>
      </div>
    </div>
  </section>

  <!-- FASILITAS -->
  <section id="fasilitas" class="bg-background py-14 sm:py-16 lg:py-20 border-t border-outline-variant">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-6">
      <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-5 mb-8">
        <div class="max-w-2xl">
          <p class="font-label text-sm font-semibold text-secondary tracking-wide uppercase mb-2">Sarana Pendukung Mahasiswa</p>
          <h2 class="font-headline text-2xl sm:text-3xl lg:text-[32px] lg:leading-[40px] font-bold text-navy">Fasilitas Kemahasiswaan</h2>
          <p class="mt-3 text-on-surface-variant leading-relaxed">Fasilitas kampus yang mendukung kegiatan organisasi, kreativitas, olahraga, dan pengembangan minat bakat mahasiswa.</p>
        </div>
        <div class="inline-flex items-center gap-2 self-start px-4 py-2.5 rounded-lg bg-info-container text-on-info-container border border-info/20 text-sm">
          <span class="inline-flex" aria-hidden="true" x-html="icon('info','w-[18px] h-[18px]')"></span>
          <span>Peminjaman ruang diajukan minimal H-3 sebelum kegiatan.</span>
        </div>
      </div>
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
        <template x-for="f in facilities" :key="f.name">
          <article class="bg-surface rounded-xl border border-outline-variant shadow-sm overflow-hidden flex flex-col">
            <div class="aspect-[4/3] bg-surface-container-high overflow-hidden">
              <img :src="f.image" :alt="f.name" class="w-full h-full object-cover" loading="lazy">
            </div>
            <div class="p-5 flex flex-col flex-1">
              <h3 class="font-title text-base font-semibold text-navy" x-text="f.name"></h3>
              <p class="mt-2 text-sm text-on-surface-variant leading-relaxed flex-1" x-text="f.desc"></p>
              <div class="mt-4 pt-4 border-t border-outline-variant space-y-2 text-xs text-on-surface-variant">
                <div class="flex items-center gap-2">
                  <span class="text-secondary inline-flex" aria-hidden="true" x-html="icon('groups','w-4 h-4')"></span>
                  <span x-text="f.capacity"></span>
                </div>
                <div class="flex items-center gap-2">
                  <span class="text-secondary inline-flex" aria-hidden="true" x-html="icon('schedule','w-4 h-4')"></span>
                  <span x-text="f.hours"></span>
                </div>
              </div>
            </div>
          </article>
        </template>
      </div>
    </div>
  </section>

  <!-- FOOTER -->
  <footer id="kontak" class="bg-navy text-on-navy border-t-4 border-amber">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-6 py-12 lg:py-14">
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-8 lg:gap-10">
        <div class="lg:col-span-4">
          <div class="flex items-center gap-3 mb-4">
            <div class="w-10 h-10 rounded-lg bg-white/10 text-amber flex items-center justify-center">
              <span class="inline-flex" aria-hidden="true" x-html="icon('school','w-[22px] h-[22px]')"></span>
            </div>
            <div>
              <p class="font-headline font-bold text-base">Portal Kemahasiswaan</p>
              <p class="text-xs text-primary-container">Politeknik Negeri Banjarmasin</p>
            </div>
          </div>
          <p class="text-sm text-primary-container leading-relaxed max-w-sm">Pusat informasi kegiatan, organisasi mahasiswa, dan layanan pembinaan kemahasiswaan Politeknik Negeri Banjarmasin.</p>
        </div>
        <div class="lg:col-span-3">
          <h3 class="font-title font-semibold text-amber mb-4">Alamat Kantor</h3>
          <ul class="space-y-3 text-sm text-primary-container">
            <li class="flex gap-3">
              <span class="text-amber shrink-0 mt-0.5 inline-flex" aria-hidden="true" x-html="icon('location_on','w-[18px] h-[18px]')"></span>
              <span>Gedung Pusat Lantai 2, Kampus Politeknik Negeri Banjarmasin, Jl. Brigjen H. Hasan Basri, Kayu Tangi, Banjarmasin 70123</span>
            </li>
            <li class="flex gap-3">
              <span class="text-amber shrink-0 mt-0.5 inline-flex" aria-hidden="true" x-html="icon('schedule','w-[18px] h-[18px]')"></span>
              <span>Senin - Jumat, 08.00 - 16.00 WITA</span>
            </li>
          </ul>
        </div>
        <div class="lg:col-span-2">
          <h3 class="font-title font-semibold text-amber mb-4">Tautan Cepat</h3>
          <ul class="space-y-2 text-sm">
            <li><a href="#ukm" class="text-primary-container hover:text-amber transition-colors">Direktori UKM</a></li>
            <li><a href="#agenda" class="text-primary-container hover:text-amber transition-colors">Agenda Kegiatan</a></li>
            <li><a href="#berita" class="text-primary-container hover:text-amber transition-colors">Berita &amp; Pengumuman</a></li>
            <li><a href="#fasilitas" class="text-primary-container hover:text-amber transition-colors">Fasilitas</a></li>
            <li><a href="#beranda" class="text-primary-container hover:text-amber transition-colors">Kembali ke Atas</a></li>
          </ul>
        </div>
        <div class="lg:col-span-3">
          <h3 class="font-title font-semibold text-amber mb-4">Kontak Resmi</h3>
          <ul class="space-y-3 text-sm text-primary-container">
            <li class="flex gap-3 items-center">
              <span class="text-amber shrink-0 inline-flex" aria-hidden="true" x-html="icon('mail','w-[18px] h-[18px]')"></span>
              <a href="mailto:kemahasiswaan@poliban.ac.id" class="hover:text-amber transition-colors break-all">kemahasiswaan@poliban.ac.id</a>
            </li>
            <li class="flex gap-3 items-center">
              <span class="text-amber shrink-0 inline-flex" aria-hidden="true" x-html="icon('call','w-[18px] h-[18px]')"></span>
              <a href="tel:+625113305052" class="hover:text-amber transition-colors">(0511) 3305052</a>
            </li>
            <li class="flex gap-3 items-center">
              <span class="text-amber shrink-0 inline-flex" aria-hidden="true" x-html="icon('language','w-[18px] h-[18px]')"></span>
              <span>poliban.ac.id</span>
            </li>
          </ul>
          <div class="flex items-center gap-3 mt-5">
            <a href="https://www.instagram.com/" target="_blank" rel="noopener noreferrer" aria-label="Instagram Poliban" class="w-10 h-10 rounded-full bg-white/10 hover:bg-amber hover:text-on-amber flex items-center justify-center transition-colors">
              <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M7 2C4.24 2 2 4.24 2 7v10c0 2.76 2.24 5 5 5h10c2.76 0 5-2.24 5-5V7c0-2.76-2.24-5-5-5H7zm0 2h10c1.66 0 3 1.34 3 3v10c0 1.66-1.34 3-3 3H7c-1.66 0-3-1.34-3-3V7c0-1.66 1.34-3 3-3zm11 1.5a1 1 0 100 2 1 1 0 000-2zM12 7a5 5 0 100 10 5 5 0 000-10zm0 2a3 3 0 110 6 3 3 0 010-6z"/></svg>
            </a>
            <a href="https://www.youtube.com/" target="_blank" rel="noopener noreferrer" aria-label="YouTube Poliban" class="w-10 h-10 rounded-full bg-white/10 hover:bg-amber hover:text-on-amber flex items-center justify-center transition-colors">
              <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M23.5 6.2a3 3 0 00-2.11-2.13C19.55 3.57 12 3.57 12 3.57s-7.55 0-9.39.5A3 3 0 00.5 6.2 31.2 31.2 0 000 12a31.2 31.2 0 00.61 5.8 3 3 0 002.11 2.13c1.84.5 9.39.5 9.39.5s7.55 0 9.39-.5a3 3 0 002.11-2.13A31.2 31.2 0 0024 12a31.2 31.2 0 00-.5-5.8zM9.55 15.57V8.43L15.82 12l-6.27 3.57z"/></svg>
            </a>
          </div>
        </div>
      </div>
      <div class="mt-10 pt-6 border-t border-white/15 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs text-primary-container/90">
        <p>&copy; 2026 Portal Kemahasiswaan Politeknik Negeri Banjarmasin. Seluruh hak cipta dilindungi.</p>
        <p>Dikelola oleh Biro Kemahasiswaan &amp; Alumni Poliban.</p>
      </div>
    </div>
  </footer>

  <!-- MODAL DETAIL UKM -->
  <div x-show="selectedUkm" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4" role="dialog" aria-modal="true" aria-labelledby="ukm-modal-title">
    <div class="absolute inset-0 bg-navy/60" @@click="selectedUkm=null"></div>
    <div x-show="selectedUkm" x-transition class="relative w-full max-w-2xl bg-surface rounded-2xl shadow-2xl border border-outline-variant overflow-hidden max-h-[90vh] overflow-y-auto">
      <div class="p-5 sm:p-6 border-b border-outline-variant flex items-start justify-between gap-4">
        <div class="flex items-start gap-4 min-w-0">
          <div class="w-12 h-12 rounded-xl bg-navy text-amber flex items-center justify-center shrink-0">
            <span class="inline-flex" aria-hidden="true" x-html="icon(selectedUkm?.icon,'w-6 h-6')"></span>
          </div>
          <div class="min-w-0">
            <p class="text-xs font-label font-semibold text-secondary uppercase tracking-wide mb-1" x-text="selectedUkm?.category"></p>
            <h3 id="ukm-modal-title" class="font-headline text-xl sm:text-2xl font-bold text-navy leading-tight" x-text="selectedUkm?.name"></h3>
          </div>
        </div>
        <button @@click="selectedUkm=null" class="w-10 h-10 rounded-lg border border-outline-variant text-navy hover:bg-surface-container flex items-center justify-center shrink-0" aria-label="Tutup detail UKM">
          <span class="inline-flex" aria-hidden="true" x-html="icon('close','w-5 h-5')"></span>
        </button>
      </div>
      <div class="p-5 sm:p-6 space-y-5">
        <div>
          <h4 class="font-title font-semibold text-navy mb-2">Profil UKM</h4>
          <p class="text-sm sm:text-base text-on-surface-variant leading-relaxed" x-text="selectedUkm?.description"></p>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
          <div class="bg-surface-container-low border border-outline-variant rounded-xl p-4">
            <div class="flex items-center gap-2 text-navy mb-1">
              <span class="text-secondary inline-flex" aria-hidden="true" x-html="icon('schedule','w-[18px] h-[18px]')"></span>
              <span class="font-label text-sm font-semibold">Jadwal Rutin</span>
            </div>
            <p class="text-sm text-on-surface-variant" x-text="selectedUkm?.schedule"></p>
          </div>
          <div class="bg-surface-container-low border border-outline-variant rounded-xl p-4">
            <div class="flex items-center gap-2 text-navy mb-1">
              <span class="text-secondary inline-flex" aria-hidden="true" x-html="icon('contact_mail','w-[18px] h-[18px]')"></span>
              <span class="font-label text-sm font-semibold">Kontak Pengurus</span>
            </div>
            <p class="text-sm text-on-surface-variant break-words" x-text="selectedUkm?.contact"></p>
          </div>
        </div>
        <div>
          <h4 class="font-title font-semibold text-navy mb-3">Agenda Kegiatan UKM</h4>
          <div class="space-y-3" x-show="selectedUkm && ukmAgenda(selectedUkm.name).length > 0">
            <template x-for="ev in (selectedUkm ? ukmAgenda(selectedUkm.name) : [])" :key="ev.id">
              <div class="flex items-start gap-3 p-3 rounded-lg border border-outline-variant bg-white">
                <div class="w-11 h-11 rounded-lg bg-primary-container text-navy flex flex-col items-center justify-center shrink-0">
                  <span class="text-sm font-bold leading-none" x-text="ev.day"></span>
                  <span class="text-[9px] font-semibold uppercase mt-0.5" x-text="ev.month"></span>
                </div>
                <div class="min-w-0 flex-1">
                  <div class="flex flex-wrap items-center gap-2 mb-1">
                    <p class="font-title text-sm font-semibold text-navy" x-text="ev.title"></p>
                    <span class="px-2 py-0.5 rounded-full text-[10px] font-label font-semibold" :class="statusBadge(ev.status)" x-text="ev.status"></span>
                  </div>
                  <p class="text-xs text-on-surface-variant" x-text="ev.time + ' ? ' + ev.location"></p>
                </div>
              </div>
            </template>
          </div>
          <p x-show="selectedUkm && ukmAgenda(selectedUkm.name).length === 0" class="text-sm text-on-surface-variant italic">Belum ada agenda terdaftar untuk UKM ini.</p>
        </div>
      </div>
      <div class="px-5 sm:px-6 py-4 bg-surface-container-low border-t border-outline-variant flex justify-end">
        <button @@click="selectedUkm=null" class="px-5 py-2.5 rounded-lg bg-primary text-on-primary text-sm font-label font-semibold hover:opacity-90">Tutup</button>
      </div>
    </div>
  </div>

  <!-- MODAL BERITA -->
  <div x-show="selectedNews" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4" role="dialog" aria-modal="true" aria-labelledby="news-modal-title">
    <div class="absolute inset-0 bg-navy/60" @@click="selectedNews=null"></div>
    <div x-show="selectedNews" x-transition class="relative w-full max-w-2xl bg-surface rounded-2xl shadow-2xl border border-outline-variant overflow-hidden max-h-[90vh] overflow-y-auto">
      <div class="aspect-[16/8] bg-surface-container-high overflow-hidden">
        <img :src="selectedNews?.image" :alt="selectedNews?.title || 'Berita'" class="w-full h-full object-cover">
      </div>
      <div class="p-5 sm:p-6">
        <div class="flex items-start justify-between gap-4 mb-3">
          <div>
            <p class="text-xs font-label font-semibold text-secondary mb-2 flex items-center gap-1.5"><span class="inline-flex" aria-hidden="true" x-html="icon('calendar_today','w-4 h-4')"></span><span x-text="selectedNews?.date"></span></p>
            <h3 id="news-modal-title" class="font-headline text-xl sm:text-2xl font-bold text-navy leading-tight" x-text="selectedNews?.title"></h3>
          </div>
          <button @@click="selectedNews=null" class="w-10 h-10 rounded-lg border border-outline-variant text-navy hover:bg-surface-container flex items-center justify-center shrink-0" aria-label="Tutup berita">
            <span class="inline-flex" aria-hidden="true" x-html="icon('close','w-5 h-5')"></span>
          </button>
        </div>
        <div class="space-y-4 text-sm sm:text-base text-on-surface-variant leading-relaxed">
          <p x-text="selectedNews?.excerpt"></p>
          <p x-text="selectedNews?.content"></p>
        </div>
        <div class="mt-6 flex justify-end">
          <button @@click="selectedNews=null" class="px-5 py-2.5 rounded-lg bg-primary text-on-primary text-sm font-label font-semibold hover:opacity-90">Tutup</button>
        </div>
      </div>
    </div>
  </div>

  <script>
    function portalApp() {
      const svg = (content, cls) => `<svg xmlns="http://www.w3.org/2000/svg" class="${cls}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">${content}</svg>`;
      const icons = {
        groups: '<path d="M17 20v-1a4 4 0 0 0-4-4h-2a4 4 0 0 0-4 4v1"/><circle cx="12" cy="8" r="3"/><path d="M22 20v-1a3 3 0 0 0-2.4-2.94"/><path d="M17 4.1a3 3 0 0 1 0 5.8"/><path d="M2 20v-1a3 3 0 0 1 2.4-2.94"/><path d="M7 4.1a3 3 0 0 0 0 5.8"/>',
        calendar_month: '<rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/><path d="M8 14h.01M12 14h.01M16 14h.01M8 17h.01M12 17h.01"/>',
        format_quote: '<path d="M3 21c3 0 7-1 7-8V5c0-1.1-.9-2-2-2H5a2 2 0 0 0-2 2v6c0 1.1.9 2 2 2h4c0 3-1 4-4 4.5V21z"/><path d="M15 21c3 0 7-1 7-8V5c0-1.1-.9-2-2-2h-3a2 2 0 0 0-2 2v6c0 1.1.9 2 2 2h4c0 3-1 4-4 4.5V21z"/>',
        search: '<circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/>',
        search_off: '<circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/><path d="m4 4 16 16"/>',
        schedule: '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 3"/>',
        location_on: '<path d="M20 10c0 6-8 11-8 11S4 16 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="3"/>',
        arrow_forward: '<path d="M5 12h14"/><path d="m12 5 7 7-7 7"/>',
        arrow_outward: '<path d="M7 17 17 7"/><path d="M7 7h10v10"/>',
        campaign: '<path d="m3 11 14-5v12L3 13v-2Z"/><path d="M11 6v12"/><path d="M7 14v4a2 2 0 0 0 2 2h2"/><path d="M19 8a3 3 0 0 1 0 8"/><path d="M22 5a7 7 0 0 1 0 14"/>',
        visibility: '<path d="M2 12s3.5-6 10-6 10 6 10 6-3.5 6-10 6-10-6-10-6Z"/><circle cx="12" cy="12" r="2.8"/>',
        track_changes: '<circle cx="12" cy="12" r="8"/><circle cx="12" cy="12" r="4"/><circle cx="12" cy="12" r="1.5" fill="currentColor" stroke="none"/><path d="M12 2v2M22 12h-2"/>',
        info: '<circle cx="12" cy="12" r="9"/><path d="M12 16v-4"/><path d="M12 8h.01"/>',
        school: '<path d="m22 10-10-5L2 10l10 5 10-5Z"/><path d="M6 12v5c0 0 2.5 2 6 2s6-2 6-2v-5"/>',
        mail: '<rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/>',
        call: '<path d="M22 16.9v3a2 2 0 0 1-2.18 2 19.8 19.8 0 0 1-8.63-3.07A19.5 19.5 0 0 1 5.17 12.8 19.8 19.8 0 0 1 2.11 4.14 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.72c.13 1 .37 1.98.72 2.92a2 2 0 0 1-.45 2.11L8.1 10a16 16 0 0 0 5.9 5.9l1.27-1.27a2 2 0 0 1 2.11-.45c.94.35 1.92.59 2.92.72A2 2 0 0 1 22 16.9Z"/>',
        language: '<circle cx="12" cy="12" r="9"/><path d="M3 12h18"/><path d="M12 3a15 15 0 0 1 4 9 15 15 0 0 1-4 9 15 15 0 0 1-4-9 15 15 0 0 1 4-9Z"/>',
        close: '<path d="M18 6 6 18"/><path d="m6 6 12 12"/>',
        menu: '<path d="M4 6h16M4 12h16M4 18h16"/>',
        contact_mail: '<rect x="2" y="5" width="14" height="14" rx="2"/><path d="m2 7 7 5 7-5"/><path d="M20 9v6"/><path d="M17 12h6"/>',
        calendar_today: '<rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/>',
        smart_toy: '<rect x="4" y="7" width="16" height="12" rx="3"/><path d="M9 7V4h6v3"/><circle cx="9" cy="13" r="1.2" fill="currentColor" stroke="none"/><circle cx="15" cy="13" r="1.2" fill="currentColor" stroke="none"/><path d="M9 17h6"/><path d="M12 2v2"/>',
        music_note: '<path d="M9 18V5l10-2v13"/><circle cx="7" cy="18" r="2"/><circle cx="17" cy="16" r="2"/>',
        landscape: '<path d="m8 3 4 8 5-5 5 15H2L8 3Z"/><path d="m8 3 4 8 5-5"/>',
        sports_soccer: '<circle cx="12" cy="12" r="9"/><path d="m12 7 3 2.2-1.1 3.6H10.1L9 9.2 12 7Z"/><path d="M12 3v4M9 9.2 5.3 7.8M10.1 12.8 7.6 16.8M13.9 12.8l2.5 4M15 9.2l3.7-1.4"/>',
        storefront: '<path d="M3 9V7l2-4h14l2 4v2a3 3 0 0 1-6 0 3 3 0 0 1-6 0 3 3 0 0 1-6 0Z"/><path d="M5 22V12.5"/><path d="M19 22V12.5"/><path d="M9 22v-6h6v6"/>',
        photo_camera: '<path d="M14.5 4h-5L7 7H4a2 2 0 0 0-2 2v8a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V9a2 2 0 0 0-2-2h-3l-2.5-3Z"/><circle cx="12" cy="13" r="3.2"/>',
        mosque: '<path d="M12 3c2 2 4 3.5 4 6H8c0-2.5 2-4 4-6Z"/><path d="M7 9h10v2H7z"/><path d="M5 11h14v9H5z"/><path d="M10 20v-3a2 2 0 1 1 4 0v3"/><path d="M3 20h18"/>',
        translate: '<path d="m5 8 6 6"/><path d="M4 14c4 0 6-2 8-6"/><path d="M2 8h12"/><path d="M7 4h1"/><path d="m14 20 4-9 4 9"/><path d="M15.5 17h5"/>',
        how_to_reg: '<path d="M16 21v-1a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v1"/><circle cx="9" cy="7" r="4"/><path d="m16 11 2 2 4-5"/>',
        description: '<path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8Z"/><path d="M14 2v6h6"/><path d="M16 13H8M16 17H8M10 9H8"/>',
        emoji_events: '<path d="M8 4h8v3a4 4 0 1 1-8 0V4Z"/><path d="M6 4h2v3a5 5 0 0 0 1 3H8a4 4 0 0 1-2-3V4Z"/><path d="M18 4h-2v3a5 5 0 0 1-1 3h1a4 4 0 0 0 2-3V4Z"/><path d="M12 11v3"/><path d="M9 20h6"/><path d="M10 14h4v2a2 2 0 0 1-4 0v-2Z"/>',
        code: '<path d="m16 18 6-6-6-6"/><path d="m8 6-6 6 6 6"/><path d="m13 4-2 16"/>',
        apartment: '<path d="M3 22V8l7-5 7 5v14"/><path d="M7 22v-4h4v4"/><path d="M7 10h.01M11 10h.01M7 14h.01M11 14h.01M17 14h.01M17 18h.01"/>',
        precision_manufacturing: '<path d="M14 7 9 2 2 9l5 5 7-7Z"/><path d="m7 14 3 3"/><path d="M3.5 10.5 7 14"/><path d="m14 7 3 3-4 4-3-3"/><path d="M17 10h4v10"/><path d="M15 20h8"/>',
        business_center: '<rect x="2" y="7" width="20" height="13" rx="2"/><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"/><path d="M2 12h20"/>',
        calculate: '<rect x="5" y="3" width="14" height="18" rx="2"/><path d="M8 7h8"/><path d="M8 11h.01M12 11h.01M16 11h.01M8 15h.01M12 15h.01M16 15h.01"/>',
        bolt: '<path d="M13 2 3 14h9l-1 8 10-12h-9l1-8Z"/>',
      };
      return {
        icon(name, cls='w-5 h-5') { return svg(icons[name] || icons.info, cls); },
        mobileMenu: false,
        searchUkm: '',
        activeUkmCategory: 'Semua',
        activeAgendaStatus: 'Semua',
        selectedUkm: null,
        selectedNews: null,
        ukmCategories: ['Semua', 'Olahraga', 'Seni & Budaya', 'Penalaran', 'Kerohanian', 'Minat Khusus'],
        agendaStatuses: ['Semua', 'Akan Datang', 'Berlangsung', 'Selesai'],
        ukms: @json($clubs),
        agenda: @json($events),
        newsList: [
          { id: 1, date: '20 Mei 2026', title: 'Tim Robotika Poliban Raih Juara pada Kompetisi Inovasi Teknologi Regional', excerpt: 'Tim UKM Robotika Poliban berhasil meraih juara pada ajang inovasi teknologi regional setelah melalui proses seleksi dan presentasi karya yang ketat.', content: 'Prestasi ini diraih berkat kolaborasi lintas program studi, pembinaan rutin dari dosen pendamping, serta dukungan fasilitas laboratorium kampus. Pihak kemahasiswaan berharap capaian ini memotivasi UKM lain untuk terus mengembangkan karya dan membawa nama baik Poliban di tingkat nasional.', image: 'https://images.unsplash.com/photo-1581092160607-ee22621dd758?auto=format&fit=crop&w=1200&q=80' },
          { id: 2, date: '18 Mei 2026', title: 'Poliban Buka Pendaftaran Beasiswa Prestasi Mahasiswa Semester Genap', excerpt: 'Biro Kemahasiswaan membuka kesempatan beasiswa prestasi bagi mahasiswa aktif yang memenuhi persyaratan akademik dan nonakademik.', content: 'Pendaftaran dilakukan melalui unit kemahasiswaan dengan melampirkan berkas akademik, portofolio prestasi, dan surat rekomendasi. Proses seleksi akan mempertimbangkan capaian prestasi, keaktifan organisasi, serta kondisi ekonomi mahasiswa.', image: 'https://images.unsplash.com/photo-1523240795612-9a054b0db644?auto=format&fit=crop&w=1200&q=80' },
          { id: 3, date: '15 Mei 2026', title: 'Mahasiswa Poliban Gelar Aksi Peduli Lingkungan di Kawasan Kampus', excerpt: 'Kegiatan kolaborasi beberapa UKM ini mengajak civitas akademika menjaga kebersihan dan ruang hijau kampus secara berkelanjutan.', content: 'Aksi ini melibatkan Mapala, UKM Kewirausahaan, dan relawan mahasiswa dari berbagai jurusan. Selain bersih lingkungan, kegiatan juga diisi edukasi pemilahan sampah dan penanaman tanaman hias di area fasilitas mahasiswa.', image: 'https://images.unsplash.com/photo-1531482615713-2afd69097998?auto=format&fit=crop&w=1200&q=80' }
        ],
        announcements: [
          { id: 1, tag: 'Beasiswa', date: '24 Mei 2026', title: 'Pendaftaran Beasiswa KIP Kuliah Tahap 2', desc: 'Lengkapi berkas pada loket kemahasiswaan sebelum batas akhir pendaftaran.', icon: 'school', iconBg: 'bg-secondary-container text-on-secondary-container', badgeClass: 'bg-secondary-container text-on-secondary-container' },
          { id: 2, tag: 'Pendaftaran UKM', date: '23 Mei 2026', title: 'Open Recruitment Anggota Baru UKM 2026', desc: 'Mahasiswa semester 1-4 dapat mendaftar melalui sekretariat UKM masing-masing.', icon: 'how_to_reg', iconBg: 'bg-primary-container text-navy', badgeClass: 'bg-primary-container text-navy border border-outline-variant' },
          { id: 3, tag: 'Edaran', date: '21 Mei 2026', title: 'Pengajuan Proposal Kegiatan UKM Semester Genap', desc: 'Proposal kegiatan diajukan paling lambat 14 hari sebelum pelaksanaan acara.', icon: 'description', iconBg: 'bg-surface-container text-navy', badgeClass: 'bg-surface-container-high text-navy' },
          { id: 4, tag: 'Kompetisi', date: '19 Mei 2026', title: 'Seleksi Delegasi Mahasiswa Berprestasi Tingkat Kampus', desc: 'Pendaftaran dibuka untuk mahasiswa aktif dengan capaian akademik dan prestasi unggul.', icon: 'emoji_events', iconBg: 'bg-success-container text-on-success-container', badgeClass: 'bg-success-container text-on-success-container' }
        ],
        misiList: [
          'Menyelenggarakan pembinaan minat, bakat, dan kepemimpinan mahasiswa secara terstruktur.',
          'Mendorong prestasi mahasiswa di bidang akademik, seni, olahraga, dan inovasi teknologi.',
          'Memperkuat karakter mahasiswa yang beretika, adaptif, dan berjiwa sosial.',
          'Menyediakan layanan kemahasiswaan yang responsif, inklusif, dan mudah diakses.'
        ],
        prodiList: [
          { name: 'Teknik Informatika', jenjang: 'D4', icon: 'code', desc: 'Pengembangan kompetensi teknologi, perangkat lunak, dan inovasi digital mahasiswa.' },
          { name: 'Sistem Informasi Kota Cerdas', jenjang: 'D4', icon: 'apartment', desc: 'Kolaborasi proyek digital untuk kebutuhan layanan dan informasi masyarakat.' },
          { name: 'Teknik Mesin', jenjang: 'D3', icon: 'precision_manufacturing', desc: 'Pembinaan kreativitas manufaktur, riset terapan, dan prestasi kompetisi teknik.' },
          { name: 'Administrasi Bisnis', jenjang: 'D4', icon: 'business_center', desc: 'Penguatan jiwa kewirausahaan, manajemen, dan komunikasi profesional mahasiswa.' },
          { name: 'Akuntansi', jenjang: 'D3', icon: 'calculate', desc: 'Dukungan pengembangan kompetensi keuangan, lomba, dan kegiatan profesi mahasiswa.' },
          { name: 'Teknik Listrik', jenjang: 'D3', icon: 'bolt', desc: 'Fasilitasi riset energi, otomasi, dan kegiatan organisasi berbasis teknologi terapan.' }
        ],
        facilities: [
          { name: 'Sekretariat UKM', desc: 'Ruang koordinasi pengurus UKM untuk administrasi, rapat kerja, dan pengelolaan program kegiatan.', capacity: 'Kapasitas 20 orang', hours: 'Senin - Jumat, 08.00 - 16.00 WITA', image: 'https://images.unsplash.com/photo-1497366216548-37526070297c?auto=format&fit=crop&w=900&q=80' },
          { name: 'Gelanggang Olahraga', desc: 'Sarana latihan futsal, basket, dan aktivitas olahraga mahasiswa untuk pembinaan prestasi.', capacity: 'Kapasitas 200 orang', hours: 'Senin - Sabtu, 08.00 - 21.00 WITA', image: 'https://images.unsplash.com/photo-1574629810360-7efbbe195018?auto=format&fit=crop&w=900&q=80' },
          { name: 'Aula Mahasiswa', desc: 'Ruang serbaguna untuk seminar, wisuda UKM, pentas seni, dan kegiatan kemahasiswaan skala besar.', capacity: 'Kapasitas 350 orang', hours: 'Sesuai jadwal peminjaman', image: 'https://images.unsplash.com/photo-1492684223066-81342ee5ff30?auto=format&fit=crop&w=900&q=80' },
          { name: 'Ruang Kreatif', desc: 'Ruang kolaborasi untuk diskusi komunitas, produksi konten, desain, dan inkubasi ide mahasiswa.', capacity: 'Kapasitas 30 orang', hours: 'Senin - Jumat, 09.00 - 17.00 WITA', image: 'https://images.unsplash.com/photo-1522071820081-009f0129c71c?auto=format&fit=crop&w=900&q=80' }
        ],
        get filteredUkms() {
          const q = this.searchUkm.toLowerCase().trim();
          return this.ukms.filter(u => {
            const matchCat = this.activeUkmCategory === 'Semua' || u.category === this.activeUkmCategory;
            const hay = (u.name + ' ' + u.category + ' ' + u.short).toLowerCase();
            const matchQ = !q || hay.includes(q);
            return matchCat && matchQ;
          });
        },
        get filteredAgenda() {
          if (this.activeAgendaStatus === 'Semua') return this.agenda;
          return this.agenda.filter(e => e.status === this.activeAgendaStatus);
        },
        ukmAgenda(clubName) {
          return this.agenda.filter(e => e.club === clubName);
        },
        openUkm(ukm) { this.selectedUkm = ukm; this.selectedNews = null; },
        openNews(news) { this.selectedNews = news; this.selectedUkm = null; },
        closeAllModals() { this.selectedUkm = null; this.selectedNews = null; this.mobileMenu = false; },
        categoryBadge(cat) {
          const map = {
            'Olahraga': 'bg-info text-on-info border-info',
            'Seni & Budaya': 'bg-amber text-on-amber border-amber',
            'Penalaran': 'bg-primary text-on-primary border-primary',
            'Kerohanian': 'bg-secondary-container text-on-secondary-container border-secondary/20',
            'Minat Khusus': 'bg-success text-on-success border-success'
          };
          return map[cat] || 'bg-surface-container text-navy border-outline-variant';
        },
        statusBadge(status) {
          const map = {
            'Akan Datang': 'bg-info text-on-info',
            'Berlangsung': 'bg-success text-on-success',
            'Selesai': 'bg-surface-container-high text-navy border border-outline/30'
          };
          return map[status] || 'bg-surface-container text-navy';
        }
      }
    }
    // keep body scroll in sync when modals close via state
    
  </script>
</body>
</html>
