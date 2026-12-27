<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Masuk Admin — Portal Kemahasiswaan Poliban</title>
  @include('partials.tailwind-head')
</head>
<body class="bg-background text-on-background font-body antialiased min-h-screen flex flex-col justify-center px-4 py-10">

  <div class="w-full max-w-md mx-auto">
    <div class="text-center mb-6">
      <div class="w-12 h-12 rounded-xl bg-navy text-amber flex items-center justify-center mx-auto mb-3 shadow-sm">
        <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
          <path d="m22 10-10-5L2 10l10 5 10-5Z"/><path d="M6 12v5c0 0 2.5 2 6 2s6-2 6-2v-5"/>
        </svg>
      </div>
      <h1 class="font-headline text-2xl font-bold text-navy">Masuk Panel Admin</h1>
      <p class="text-sm text-on-surface-variant mt-1">Portal Kemahasiswaan Poliban — Pengelola Modul UKM</p>
    </div>

    <div class="bg-surface rounded-2xl border border-outline-variant shadow-card p-6 sm:p-7">
      @if (session('success'))
        <div class="mb-4 rounded-xl bg-success-container text-on-success-container border border-success/20 px-4 py-3 text-sm font-medium">
          {{ session('success') }}
        </div>
      @endif

      @if ($errors->any())
        <div class="mb-4 rounded-xl bg-red-50 text-error border border-error/25 px-4 py-3 text-sm">
          <ul class="list-disc list-inside space-y-1">
            @foreach ($errors->all() as $error)
              <li>{{ $error }}</li>
            @endforeach
          </ul>
        </div>
      @endif

      <form method="POST" action="{{ route('admin.login.submit') }}" class="space-y-4">
        @csrf

        <div>
          <label for="email" class="block text-sm font-label font-semibold text-navy mb-1.5">Email Admin</label>
          <input
            id="email"
            name="email"
            type="email"
            value="{{ old('email') }}"
            required
            autofocus
            placeholder="admin@poliban.ac.id"
            class="w-full px-3.5 py-2.5 rounded-lg border border-outline-variant bg-background text-sm text-on-surface placeholder:text-outline focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary"
          >
        </div>

        <div>
          <label for="password" class="block text-sm font-label font-semibold text-navy mb-1.5">Kata Sandi</label>
          <input
            id="password"
            name="password"
            type="password"
            required
            placeholder="Masukkan kata sandi"
            class="w-full px-3.5 py-2.5 rounded-lg border border-outline-variant bg-background text-sm text-on-surface placeholder:text-outline focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary"
          >
        </div>

        <div class="flex items-center justify-between pt-1">
          <label class="inline-flex items-center gap-2 text-sm text-on-surface-variant cursor-pointer">
            <input type="checkbox" name="remember" value="1" class="rounded border-outline-variant text-navy focus:ring-primary/30">
            <span>Ingat sesi saya</span>
          </label>
        </div>

        <button type="submit" class="w-full py-2.5 px-4 rounded-lg bg-primary text-on-primary text-sm font-label font-semibold hover:opacity-90 transition shadow-sm">
          Masuk ke Dashboard
        </button>
      </form>
    </div>

    <div class="mt-5 flex items-center justify-center gap-4 text-xs sm:text-sm font-label font-semibold text-navy">
      <a href="{{ route('modul.public') }}" class="hover:text-secondary transition">Lihat Halaman Publik</a>
      <span class="text-outline-variant">•</span>
      <a href="{{ url('/') }}" class="hover:text-secondary transition">Kembali ke Beranda</a>
    </div>
  </div>

</body>
</html>
