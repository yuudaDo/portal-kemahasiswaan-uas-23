<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>{{ $isEdit ? 'Edit Program UKM' : 'Tambah Program UKM' }} — Admin Kemahasiswaan Poliban</title>
  @include('partials.tailwind-head')
</head>
<body class="bg-background text-on-background font-body antialiased min-h-screen flex flex-col overflow-x-hidden">

  <header class="sticky top-0 z-40 bg-navy text-on-navy border-b-4 border-amber shadow-sm">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 py-3 flex items-center justify-between gap-3">
      <div class="min-w-0">
        <p class="font-title text-sm sm:text-base font-bold truncate">Panel Admin Modul UKM</p>
        <p class="text-xs text-primary-container truncate">{{ $isEdit ? 'Perbarui data program UKM' : 'Tambah data program UKM baru' }}</p>
      </div>
      <a href="{{ route('admin.modul.index') }}" class="inline-flex items-center px-3.5 py-2 rounded-lg border border-white/25 text-xs sm:text-sm font-label font-semibold text-on-navy hover:bg-white/10 transition shrink-0">
        &larr; Kembali
      </a>
    </div>
  </header>

  <main class="flex-1 py-8 sm:py-10">
    <div class="max-w-3xl mx-auto px-4 sm:px-6">
      <div class="bg-surface rounded-2xl border border-outline-variant shadow-card p-6 sm:p-8">
        <div class="mb-6 pb-4 border-b border-outline-variant">
          <p class="text-xs font-label font-semibold uppercase tracking-wide text-secondary">Formulir Modul Khusus</p>
          <h1 class="font-headline text-xl sm:text-2xl font-bold text-navy mt-1">
            {{ $isEdit ? 'Edit Program UKM: ' . $program->nama_ukm : 'Tambah Program UKM Baru' }}
          </h1>
        </div>

        @if ($errors->any())
          <div class="mb-6 rounded-xl bg-red-50 text-error border border-error/25 px-4 py-3 text-sm">
            <p class="font-semibold mb-1">Periksa kembali isian formulir:</p>
            <ul class="list-disc list-inside space-y-1">
              @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
              @endforeach
            </ul>
          </div>
        @endif

        <form
          method="POST"
          action="{{ $isEdit ? route('admin.modul.update', $program) : route('admin.modul.store') }}"
          class="space-y-5"
        >
          @csrf
          @if ($isEdit)
            @method('PUT')
          @endif

          <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div class="sm:col-span-2">
              <label for="nama_ukm" class="block text-sm font-label font-semibold text-navy mb-1.5">
                Nama UKM <span class="text-error">*</span>
              </label>
              <input
                id="nama_ukm"
                name="nama_ukm"
                type="text"
                maxlength="120"
                required
                value="{{ old('nama_ukm', $program->nama_ukm) }}"
                placeholder="Contoh: UKM Robotika Poliban"
                class="w-full px-3.5 py-2.5 rounded-lg border border-outline-variant bg-background text-sm text-on-surface focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary"
              >
            </div>

            <div>
              <label for="kategori" class="block text-sm font-label font-semibold text-navy mb-1.5">
                Kategori <span class="text-error">*</span>
              </label>
              <input
                id="kategori"
                name="kategori"
                type="text"
                list="kategori-options"
                maxlength="60"
                required
                value="{{ old('kategori', $program->kategori) }}"
                placeholder="Contoh: Penalaran"
                class="w-full px-3.5 py-2.5 rounded-lg border border-outline-variant bg-background text-sm text-on-surface focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary"
              >
              <datalist id="kategori-options">
                <option value="Olahraga">
                <option value="Seni & Budaya">
                <option value="Penalaran">
                <option value="Kerohanian">
                <option value="Minat Khusus">
              </datalist>
            </div>

            <div>
              <label for="status_rekrutmen" class="block text-sm font-label font-semibold text-navy mb-1.5">
                Status Rekrutmen <span class="text-error">*</span>
              </label>
              <select
                id="status_rekrutmen"
                name="status_rekrutmen"
                required
                class="w-full px-3.5 py-2.5 rounded-lg border border-outline-variant bg-background text-sm text-on-surface focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary"
              >
                <option value="Buka" @selected(old('status_rekrutmen', $program->status_rekrutmen ?: 'Buka') === 'Buka')>Buka</option>
                <option value="Tutup" @selected(old('status_rekrutmen', $program->status_rekrutmen) === 'Tutup')>Tutup</option>
              </select>
            </div>

            <div>
              <label for="jadwal_latihan" class="block text-sm font-label font-semibold text-navy mb-1.5">
                Jadwal Latihan <span class="text-error">*</span>
              </label>
              <input
                id="jadwal_latihan"
                name="jadwal_latihan"
                type="text"
                maxlength="120"
                required
                value="{{ old('jadwal_latihan', $program->jadwal_latihan) }}"
                placeholder="Contoh: Sabtu, 09.00 - 14.00 WITA"
                class="w-full px-3.5 py-2.5 rounded-lg border border-outline-variant bg-background text-sm text-on-surface focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary"
              >
            </div>

            <div>
              <label for="lokasi_latihan" class="block text-sm font-label font-semibold text-navy mb-1.5">
                Lokasi Latihan <span class="text-error">*</span>
              </label>
              <input
                id="lokasi_latihan"
                name="lokasi_latihan"
                type="text"
                maxlength="150"
                required
                value="{{ old('lokasi_latihan', $program->lokasi_latihan) }}"
                placeholder="Contoh: Lab Mekatronika Poliban"
                class="w-full px-3.5 py-2.5 rounded-lg border border-outline-variant bg-background text-sm text-on-surface focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary"
              >
            </div>

            <div class="sm:col-span-2">
              <label for="program_unggulan" class="block text-sm font-label font-semibold text-navy mb-1.5">
                Program Unggulan <span class="text-error">*</span>
              </label>
              <input
                id="program_unggulan"
                name="program_unggulan"
                type="text"
                maxlength="180"
                required
                value="{{ old('program_unggulan', $program->program_unggulan) }}"
                placeholder="Contoh: Klinik Riset Kontes Robot Indonesia (KRI)"
                class="w-full px-3.5 py-2.5 rounded-lg border border-outline-variant bg-background text-sm text-on-surface focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary"
              >
            </div>

            <div class="sm:col-span-2">
              <label for="prestasi_terbaik" class="block text-sm font-label font-semibold text-navy mb-1.5">
                Prestasi Terbaik <span class="text-xs font-normal text-outline">(opsional)</span>
              </label>
              <textarea
                id="prestasi_terbaik"
                name="prestasi_terbaik"
                rows="3"
                placeholder="Tuliskan capaian prestasi terbaik UKM..."
                class="w-full px-3.5 py-2.5 rounded-lg border border-outline-variant bg-background text-sm text-on-surface focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary"
              >{{ old('prestasi_terbaik', $program->prestasi_terbaik) }}</textarea>
            </div>

            <div class="sm:col-span-2">
              <label for="kontak_pic" class="block text-sm font-label font-semibold text-navy mb-1.5">
                Kontak PIC <span class="text-xs font-normal text-outline">(opsional, maks. 80 karakter)</span>
              </label>
              <input
                id="kontak_pic"
                name="kontak_pic"
                type="text"
                maxlength="80"
                value="{{ old('kontak_pic', $program->kontak_pic) }}"
                placeholder="Contoh: WA: 0812-5100-2026 | IG: @ukmpoliban"
                class="w-full px-3.5 py-2.5 rounded-lg border border-outline-variant bg-background text-sm text-on-surface focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary"
              >
            </div>
          </div>

          <div class="pt-4 border-t border-outline-variant flex flex-col sm:flex-row items-stretch sm:items-center justify-end gap-3">
            <a href="{{ route('admin.modul.index') }}" class="inline-flex items-center justify-center px-5 py-2.5 rounded-lg border border-outline-variant bg-surface text-navy text-sm font-label font-semibold hover:bg-surface-container transition">
              Batal
            </a>
            <button type="submit" class="inline-flex items-center justify-center px-5 py-2.5 rounded-lg bg-primary text-on-primary text-sm font-label font-semibold hover:opacity-90 transition shadow-sm">
              {{ $isEdit ? 'Simpan Perubahan' : 'Simpan Data' }}
            </button>
          </div>
        </form>
      </div>
    </div>
  </main>

</body>
</html>
