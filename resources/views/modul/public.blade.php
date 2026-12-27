<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="Direktori Program Unggulan, Jadwal Latihan, dan Status Rekrutmen UKM Politeknik Negeri Banjarmasin.">
  <title>Modul Khusus UKM — Portal Kemahasiswaan Poliban</title>
  @include('partials.tailwind-head')
</head>
<body class="bg-background text-on-background font-body antialiased min-h-screen flex flex-col overflow-x-hidden">

  <!-- NAVBAR -->
  <header class="sticky top-0 z-40 bg-surface border-b border-outline-variant shadow-sm">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 h-16 flex items-center justify-between gap-3">
      <a href="{{ url('/') }}" class="flex items-center gap-2.5 min-w-0">
        <div class="w-9 h-9 rounded-lg bg-navy text-amber flex items-center justify-center shrink-0">
          <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="m22 10-10-5L2 10l10 5 10-5Z"/><path d="M6 12v5c0 0 2.5 2 6 2s6-2 6-2v-5"/>
          </svg>
        </div>
        <div class="min-w-0">
          <p class="font-title text-sm sm:text-base font-bold text-navy truncate leading-tight">Portal Kemahasiswaan</p>
          <p class="font-label text-[11px] font-semibold text-outline truncate">Poliban • Modul UKM</p>
        </div>
      </a>

      <nav class="flex items-center gap-2 sm:gap-3 shrink-0" aria-label="Navigasi Modul UKM">
        <a href="{{ url('/') }}" class="inline-flex items-center px-3 py-2 rounded-lg text-xs sm:text-sm font-label font-semibold text-on-surface-variant hover:text-navy hover:bg-surface-container transition">
          Beranda
        </a>
        @auth
          <a href="{{ route('admin.modul.index') }}" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg bg-primary text-on-primary text-xs sm:text-sm font-label font-semibold hover:opacity-90 transition">
            <span>Panel Admin</span>
          </a>
        @else
          <a href="{{ route('login') }}" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg bg-primary text-on-primary text-xs sm:text-sm font-label font-semibold hover:opacity-90 transition">
            <span>Masuk Admin</span>
          </a>
        @endauth
      </nav>
    </div>
  </header>

  <!-- HERO HEADER -->
  <section class="bg-navy text-on-navy py-10 sm:py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 flex flex-col lg:flex-row lg:items-end justify-between gap-6">
      <div class="max-w-2xl space-y-3">
        <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 border border-white/20 text-xs font-label font-semibold text-primary-container">
          <span class="w-2 h-2 rounded-full bg-amber" aria-hidden="true"></span>
          <span>Modul Khusus Kemahasiswaan</span>
        </span>
        <h1 class="font-display text-2xl sm:text-3xl lg:text-4xl font-extrabold tracking-tight">
          Program Unggulan &amp; Rekrutmen UKM Poliban
        </h1>
        <p class="text-sm sm:text-base text-primary-container leading-relaxed">
          Informasi lengkap jadwal latihan, lokasi kegiatan, program unggulan, prestasi terbaik, kontak PIC, serta status pendaftaran anggota baru UKM.
        </p>
      </div>
      <div class="inline-flex items-center gap-3 px-4 py-3 rounded-xl bg-white/10 border border-white/15 self-start lg:self-auto">
        <div>
          <p class="text-xs text-primary-container">Total Ditampilkan</p>
          <p class="font-headline text-2xl font-bold text-amber tabular-nums">{{ $programs->count() }} UKM</p>
        </div>
      </div>
    </div>
  </section>

  <!-- FILTER & LIST -->
  <main class="flex-1 py-8 sm:py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 space-y-6">

      <!-- Search & Filter Form -->
      <form method="GET" action="{{ route('modul.public') }}" class="bg-surface rounded-2xl border border-outline-variant shadow-sm p-4 sm:p-5">
        <div class="grid grid-cols-1 md:grid-cols-12 gap-3 sm:gap-4 items-end">
          <div class="md:col-span-6">
            <label for="q" class="block text-xs font-label font-semibold text-navy mb-1.5">Cari Program UKM</label>
            <input
              id="q"
              name="q"
              type="search"
              value="{{ $search }}"
              placeholder="Cari nama UKM, kategori, lokasi, atau program unggulan..."
              class="w-full px-3.5 py-2.5 rounded-lg border border-outline-variant bg-background text-sm text-on-surface placeholder:text-outline focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary"
            >
          </div>
          <div class="md:col-span-3">
            <label for="status" class="block text-xs font-label font-semibold text-navy mb-1.5">Status Rekrutmen</label>
            <select
              id="status"
              name="status"
              class="w-full px-3.5 py-2.5 rounded-lg border border-outline-variant bg-background text-sm text-on-surface focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary"
            >
              <option value="">Semua Status</option>
              <option value="Buka" @selected($status === 'Buka')>Buka</option>
              <option value="Tutup" @selected($status === 'Tutup')>Tutup</option>
            </select>
          </div>
          <div class="md:col-span-3 flex items-center gap-2">
            <button type="submit" class="flex-1 inline-flex items-center justify-center px-4 py-2.5 rounded-lg bg-primary text-on-primary text-sm font-label font-semibold hover:opacity-90 transition">
              Terapkan
            </button>
            @if ($search !== '' || $status !== '')
              <a href="{{ route('modul.public') }}" class="inline-flex items-center justify-center px-4 py-2.5 rounded-lg border border-outline-variant bg-surface text-navy text-sm font-label font-semibold hover:bg-surface-container transition">
                Reset
              </a>
            @endif
          </div>
        </div>
      </form>

      <!-- Program Cards -->
      @if ($programs->isEmpty())
        <div class="bg-surface rounded-2xl border border-dashed border-outline/40 p-10 text-center">
          <p class="font-title text-lg font-semibold text-navy">Data UKM belum ditemukan</p>
          <p class="text-sm text-on-surface-variant mt-1">
            Ubah kata kunci pencarian atau pilih filter status rekrutmen yang berbeda.
          </p>
          @if ($search !== '' || $status !== '')
            <a href="{{ route('modul.public') }}" class="mt-4 inline-flex items-center px-4 py-2 rounded-lg bg-primary text-on-primary text-sm font-label font-semibold">
              Tampilkan Semua Data
            </a>
          @endif
        </div>
      @else
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">
          @foreach ($programs as $item)
            <article class="bg-surface rounded-2xl border border-outline-variant shadow-card p-5 sm:p-6 flex flex-col gap-4 hover:border-navy/40 transition-colors">
              <div class="flex flex-wrap items-start justify-between gap-3">
                <div class="min-w-0">
                  <span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-primary-container text-navy text-xs font-label font-semibold mb-2">
                    {{ $item->kategori }}
                  </span>
                  <h2 class="font-headline text-lg sm:text-xl font-bold text-navy leading-snug break-words">
                    {{ $item->nama_ukm }}
                  </h2>
                </div>
                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-label font-semibold shrink-0 {{ $item->status_rekrutmen === 'Buka' ? 'bg-success text-on-success' : 'bg-surface-container-high text-on-surface-variant border border-outline-variant' }}">
                  Rekrutmen: {{ $item->status_rekrutmen }}
                </span>
              </div>

              <div class="rounded-xl bg-surface-container-low border border-outline-variant/80 p-3.5">
                <p class="text-[11px] font-label font-semibold uppercase tracking-wide text-secondary">Program Unggulan</p>
                <p class="text-sm font-medium text-navy mt-1 leading-relaxed break-words">{{ $item->program_unggulan }}</p>
              </div>

              <dl class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-sm">
                <div class="rounded-lg border border-outline-variant/70 p-3">
                  <dt class="text-xs font-label font-semibold text-outline">Jadwal Latihan</dt>
                  <dd class="text-on-surface mt-0.5 break-words">{{ $item->jadwal_latihan }}</dd>
                </div>
                <div class="rounded-lg border border-outline-variant/70 p-3">
                  <dt class="text-xs font-label font-semibold text-outline">Lokasi Latihan</dt>
                  <dd class="text-on-surface mt-0.5 break-words">{{ $item->lokasi_latihan }}</dd>
                </div>
              </dl>

              <div class="text-sm">
                <p class="text-xs font-label font-semibold text-outline mb-1">Prestasi Terbaik</p>
                <p class="text-on-surface-variant leading-relaxed break-words">
                  {{ $item->prestasi_terbaik ?: 'Belum ada catatan prestasi terbaik yang ditambahkan.' }}
                </p>
              </div>

              <div class="pt-3 mt-auto border-t border-outline-variant flex flex-wrap items-center justify-between gap-2 text-xs sm:text-sm">
                <span class="font-label font-semibold text-navy">Kontak PIC:</span>
                <span class="text-on-surface-variant break-all">{{ $item->kontak_pic ?: 'Hubungi Biro Kemahasiswaan' }}</span>
              </div>
            </article>
          @endforeach
        </div>
      @endif
    </div>
  </main>

  <!-- FOOTER -->
  <footer class="bg-navy text-on-navy border-t-4 border-amber py-6">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 flex flex-col sm:flex-row items-center justify-between gap-2 text-xs text-primary-container">
      <p>&copy; 2026 Portal Kemahasiswaan Politeknik Negeri Banjarmasin.</p>
      <a href="{{ url('/') }}" class="text-amber hover:underline font-label font-semibold">Kembali ke Beranda Portal</a>
    </div>
  </footer>

</body>
</html>
