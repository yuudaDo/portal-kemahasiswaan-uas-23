<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Kelola Modul UKM — Admin Kemahasiswaan Poliban</title>
  @include('partials.tailwind-head')
</head>
<body class="bg-background text-on-background font-body antialiased min-h-screen flex flex-col overflow-x-hidden">

  <!-- TOP BAR ADMIN -->
  <header class="sticky top-0 z-40 bg-navy text-on-navy border-b-4 border-amber shadow-sm">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 py-3 flex flex-wrap items-center justify-between gap-3">
      <div class="flex items-center gap-3 min-w-0">
        <div class="w-9 h-9 rounded-lg bg-amber text-on-amber flex items-center justify-center shrink-0">
          <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="m22 10-10-5L2 10l10 5 10-5Z"/><path d="M6 12v5c0 0 2.5 2 6 2s6-2 6-2v-5"/>
          </svg>
        </div>
        <div class="min-w-0">
          <p class="font-title text-sm sm:text-base font-bold leading-tight truncate">Panel Admin Modul UKM</p>
          <p class="text-xs text-primary-container truncate">{{ auth()->user()->name ?? 'Admin' }} ({{ auth()->user()->email ?? '' }})</p>
        </div>
      </div>

      <div class="flex flex-wrap items-center gap-2">
        <a href="{{ route('modul.public') }}" class="inline-flex items-center px-3 py-2 rounded-lg border border-white/25 text-xs sm:text-sm font-label font-semibold text-on-navy hover:bg-white/10 transition">
          Lihat Publik
        </a>
        <a href="{{ url('/') }}" class="inline-flex items-center px-3 py-2 rounded-lg border border-white/25 text-xs sm:text-sm font-label font-semibold text-on-navy hover:bg-white/10 transition">
          Beranda
        </a>
        <form method="POST" action="{{ route('admin.logout') }}">
          @csrf
          <button type="submit" class="inline-flex items-center px-3.5 py-2 rounded-lg bg-amber text-on-amber text-xs sm:text-sm font-label font-semibold hover:brightness-95 transition">
            Keluar
          </button>
        </form>
      </div>
    </div>
  </header>

  <main class="flex-1 py-8 sm:py-10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 space-y-6">

      <!-- Heading & Action -->
      <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
          <p class="text-xs font-label font-semibold uppercase tracking-wide text-secondary">CRUD Modul Khusus</p>
          <h1 class="font-headline text-2xl sm:text-3xl font-bold text-navy mt-1">Manajemen Program UKM Poliban</h1>
        </div>
        <a href="{{ route('admin.modul.create') }}" class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-lg bg-primary text-on-primary text-sm font-label font-semibold hover:opacity-90 transition shadow-sm self-start sm:self-auto">
          <span>+ Tambah Program UKM</span>
        </a>
      </div>

      <!-- Flash Message -->
      @if (session('success'))
        <div class="rounded-xl bg-success-container text-on-success-container border border-success/25 px-4 py-3 text-sm font-medium">
          {{ session('success') }}
        </div>
      @endif

      <!-- Statistik -->
      <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="bg-surface rounded-xl border border-outline-variant p-4 shadow-sm">
          <p class="text-xs font-label font-semibold text-outline">Total Program UKM</p>
          <p class="font-headline text-2xl font-bold text-navy mt-1 tabular-nums">{{ $totalCount }}</p>
        </div>
        <div class="bg-surface rounded-xl border border-outline-variant p-4 shadow-sm">
          <p class="text-xs font-label font-semibold text-outline">Rekrutmen Buka</p>
          <p class="font-headline text-2xl font-bold text-success mt-1 tabular-nums">{{ $openCount }}</p>
        </div>
        <div class="bg-surface rounded-xl border border-outline-variant p-4 shadow-sm">
          <p class="text-xs font-label font-semibold text-outline">Rekrutmen Tutup</p>
          <p class="font-headline text-2xl font-bold text-on-surface-variant mt-1 tabular-nums">{{ $closedCount }}</p>
        </div>
      </div>

      <!-- Tabel Data -->
      <div class="bg-surface rounded-2xl border border-outline-variant shadow-card overflow-hidden">
        @if ($programs->isEmpty())
          <div class="p-10 text-center">
            <p class="font-title text-lg font-semibold text-navy">Belum ada data program UKM</p>
            <p class="text-sm text-on-surface-variant mt-1">Klik tombol Tambah Program UKM untuk mulai menambahkan data.</p>
          </div>
        @else
          <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-outline-variant text-sm text-left">
              <thead class="bg-surface-container text-navy font-label text-xs uppercase tracking-wide">
                <tr>
                  <th class="px-4 py-3.5 whitespace-nowrap">Nama UKM</th>
                  <th class="px-4 py-3.5 whitespace-nowrap">Kategori</th>
                  <th class="px-4 py-3.5 whitespace-nowrap">Jadwal Latihan</th>
                  <th class="px-4 py-3.5 whitespace-nowrap">Lokasi Latihan</th>
                  <th class="px-4 py-3.5 min-w-[220px]">Program Unggulan</th>
                  <th class="px-4 py-3.5 min-w-[200px]">Prestasi Terbaik</th>
                  <th class="px-4 py-3.5 whitespace-nowrap">Status</th>
                  <th class="px-4 py-3.5 whitespace-nowrap">Kontak PIC</th>
                  <th class="px-4 py-3.5 whitespace-nowrap text-right">Aksi</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-outline-variant/70">
                @foreach ($programs as $item)
                  <tr class="hover:bg-surface-container-low align-top">
                    <td class="px-4 py-3.5 font-semibold text-navy min-w-[170px]">{{ $item->nama_ukm }}</td>
                    <td class="px-4 py-3.5 whitespace-nowrap">
                      <span class="inline-flex px-2.5 py-0.5 rounded-full bg-primary-container text-navy text-xs font-label font-semibold">
                        {{ $item->kategori }}
                      </span>
                    </td>
                    <td class="px-4 py-3.5 text-on-surface-variant min-w-[160px]">{{ $item->jadwal_latihan }}</td>
                    <td class="px-4 py-3.5 text-on-surface-variant min-w-[170px]">{{ $item->lokasi_latihan }}</td>
                    <td class="px-4 py-3.5 text-on-surface">{{ $item->program_unggulan }}</td>
                    <td class="px-4 py-3.5 text-on-surface-variant">{{ $item->prestasi_terbaik ?: '-' }}</td>
                    <td class="px-4 py-3.5 whitespace-nowrap">
                      <span class="inline-flex px-2.5 py-1 rounded-full text-xs font-label font-semibold {{ $item->status_rekrutmen === 'Buka' ? 'bg-success-container text-on-success-container' : 'bg-surface-container-high text-on-surface-variant' }}">
                        {{ $item->status_rekrutmen }}
                      </span>
                    </td>
                    <td class="px-4 py-3.5 text-on-surface-variant min-w-[150px] break-words">{{ $item->kontak_pic ?: '-' }}</td>
                    <td class="px-4 py-3.5 whitespace-nowrap text-right">
                      <div class="inline-flex items-center gap-2">
                        <a href="{{ route('admin.modul.edit', $item) }}" class="inline-flex items-center px-3 py-1.5 rounded-lg border border-outline-variant bg-surface text-navy text-xs font-label font-semibold hover:bg-primary-container transition">
                          Edit
                        </a>
                        <form method="POST" action="{{ route('admin.modul.destroy', $item) }}" onsubmit="return confirm('Yakin ingin menghapus data UKM ini?');">
                          @csrf
                          @method('DELETE')
                          <button type="submit" class="inline-flex items-center px-3 py-1.5 rounded-lg bg-red-600 text-white text-xs font-label font-semibold hover:bg-red-700 transition">
                            Hapus
                          </button>
                        </form>
                      </div>
                    </td>
                  </tr>
                @endforeach
              </tbody>
            </table>
          </div>
        @endif
      </div>
    </div>
  </main>

</body>
</html>
