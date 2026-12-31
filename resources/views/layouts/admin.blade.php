<!DOCTYPE html>
<html lang="id">
<head>
  @include('partials.head')
</head>
<body class="bg-light-surface text-light-on-surface font-body antialiased">
  <div class="min-h-screen flex flex-col lg:flex-row">
    <aside class="w-full lg:w-64 bg-light-primary text-light-on-primary flex flex-col justify-between shrink-0 min-h-0 lg:min-h-screen p-gutter-lg border-r border-light-outline-variant">
      <div class="flex flex-col gap-gutter-xl">
        <div class="flex items-center gap-gutter-sm">
          <span class="w-10 h-10 rounded bg-accent text-on-accent flex items-center justify-center shrink-0">
            <span class="material-symbols-outlined" aria-hidden="true">admin_panel_settings</span>
          </span>
          <div class="flex flex-col">
            <span data-design-text-token="title-md" class="font-title text-title-md text-light-on-primary leading-tight">Admin UTN</span>
            <span data-design-text-token="label-sm" class="font-label text-label-sm text-accent-container">Pusat Bantuan</span>
          </div>
        </div>

        <nav aria-label="Menu Admin" class="flex flex-col gap-gutter-xs">
          <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-gutter-sm px-gutter-md py-gutter-sm rounded {{ request()->routeIs('admin.dashboard') && request('tab') !== 'kategori' ? 'bg-accent text-on-accent' : 'text-light-primary-container hover:bg-accent/20 transition-colors duration-state-change' }}">
            <span class="material-symbols-outlined text-body-lg" aria-hidden="true">help_center</span>
            <span data-design-text-token="label-lg" class="font-label text-label-lg">Manajemen FAQ</span>
          </a>
          <a href="{{ route('admin.dashboard', ['tab' => 'kategori']) }}" class="flex items-center gap-gutter-sm px-gutter-md py-gutter-sm rounded {{ request('tab') === 'kategori' ? 'bg-accent text-on-accent' : 'text-light-primary-container hover:bg-accent/20 transition-colors duration-state-change' }}">
            <span class="material-symbols-outlined text-body-lg" aria-hidden="true">folder_open</span>
            <span data-design-text-token="label-lg" class="font-label text-label-lg">Kategori FAQ</span>
          </a>
          <a href="{{ route('admin.news') }}" class="flex items-center gap-gutter-sm px-gutter-md py-gutter-sm rounded {{ request()->routeIs('admin.news') ? 'bg-accent text-on-accent' : 'text-light-primary-container hover:bg-accent/20 transition-colors duration-state-change' }}">
            <span class="material-symbols-outlined text-body-lg" aria-hidden="true">newspaper</span>
            <span data-design-text-token="label-lg" class="font-label text-label-lg">Berita &amp; Pengumuman</span>
          </a>
          <a href="{{ route('admin.feedback') }}" class="flex items-center gap-gutter-sm px-gutter-md py-gutter-sm rounded {{ request()->routeIs('admin.feedback') ? 'bg-accent text-on-accent' : 'text-light-primary-container hover:bg-accent/20 transition-colors duration-state-change' }}">
            <span class="material-symbols-outlined text-body-lg" aria-hidden="true">thumb_up</span>
            <span data-design-text-token="label-lg" class="font-label text-label-lg">Umpan Balik Artikel</span>
          </a>
          <a href="{{ route('admin.profile') }}" class="flex items-center gap-gutter-sm px-gutter-md py-gutter-sm rounded {{ request()->routeIs('admin.profile') ? 'bg-accent text-on-accent' : 'text-light-primary-container hover:bg-accent/20 transition-colors duration-state-change' }}">
            <span class="material-symbols-outlined text-body-lg" aria-hidden="true">settings</span>
            <span data-design-text-token="label-lg" class="font-label text-label-lg">Profil &amp; Konten</span>
          </a>
          <a href="{{ route('home') }}" class="flex items-center gap-gutter-sm px-gutter-md py-gutter-sm rounded text-light-primary-container hover:bg-accent/20 transition-colors duration-state-change">
            <span class="material-symbols-outlined text-body-lg" aria-hidden="true">public</span>
            <span data-design-text-token="label-lg" class="font-label text-label-lg">Lihat Portal</span>
          </a>
        </nav>
      </div>

      <div class="hidden lg:flex flex-col gap-gutter-xs pt-gutter-lg border-t border-light-on-primary/20">
        <span data-design-text-token="label-sm" class="font-label text-label-sm text-light-primary-container">Masuk sebagai</span>
        <span data-design-text-token="title-md" class="font-title text-title-md text-light-on-primary">{{ auth()->user()?->name }}</span>
        <span data-design-text-token="body-sm" class="font-body text-body-sm text-accent-container">Editor Pusat Bantuan</span>
        <form method="POST" action="{{ route('logout') }}" class="pt-gutter-sm">
          @csrf
          <button type="submit" class="inline-flex items-center gap-gutter-xs font-label text-label-sm text-light-primary-container hover:text-light-on-primary">
            <span class="material-symbols-outlined text-body-sm" aria-hidden="true">logout</span> Keluar
          </button>
        </form>
      </div>
    </aside>

    <main class="flex-1 p-gutter-lg lg:p-gutter-xl flex flex-col gap-gutter-xl max-w-6xl">
      @if (session('success'))
        <div x-data="{ show: true }" x-show="show" role="status" class="flex items-center justify-between gap-gutter-md rounded-md border border-success/30 bg-success-container px-gutter-md py-gutter-sm text-on-success-container">
          <span class="flex items-center gap-gutter-sm font-label text-label-lg"><span class="material-symbols-outlined text-body-lg">check_circle</span>{{ session('success') }}</span>
          <button type="button" @click="show = false" aria-label="Tutup notifikasi"><span class="material-symbols-outlined text-body-sm">close</span></button>
        </div>
      @endif
      @if ($errors->any())
        <div role="alert" class="rounded-md border border-light-error/30 bg-light-error-container px-gutter-md py-gutter-sm text-light-on-error-container flex flex-col gap-gutter-xs">
          <span class="font-label text-label-lg flex items-center gap-gutter-xs"><span class="material-symbols-outlined text-body-sm">error</span>Periksa kembali isian Anda:</span>
          <ul class="list-disc pl-gutter-lg text-body-sm">
            @foreach ($errors->all() as $error)
              <li>{{ $error }}</li>
            @endforeach
          </ul>
        </div>
      @endif
      @yield('content')
    </main>
  </div>
  <script src="{{ asset('js/admin.js') }}" defer></script>
  @stack('scripts')
</body>
</html>
