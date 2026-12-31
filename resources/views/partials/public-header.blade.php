@php
    $profile = $profile ?? \App\Models\InstitutionProfile::first();
    $current = request()->route()?->getName() ?? '';
@endphp
<header class="sticky top-0 z-40 bg-light-surface-container-lowest border-b border-light-outline-variant">
  <div class="max-w-7xl mx-auto px-page-margin lg:px-gutter-lg py-gutter-sm flex items-center justify-between gap-gutter-sm">
    <a href="{{ route('home') }}" class="flex items-center gap-gutter-sm min-w-0">
      <span class="w-9 h-9 lg:w-10 lg:h-10 rounded bg-light-primary text-light-on-primary flex items-center justify-center shrink-0">
        <span class="material-symbols-outlined text-body-lg" aria-hidden="true">school</span>
      </span>
      <div class="flex flex-col min-w-0">
        <span data-design-text-token="title-md" class="font-title text-title-md text-light-primary leading-tight truncate">{{ $profile?->name ?? 'Universitas Terbuka Nusantara' }}</span>
        <span data-design-text-token="label-sm" class="font-label text-label-sm text-accent">{{ $profile?->tagline ?? 'Portal Pendidikan Jarak Jauh' }}</span>
      </div>
    </a>

    <nav aria-label="Navigasi Utama" class="hidden lg:flex items-center gap-gutter-lg">
      @foreach ([
          'home' => ['Beranda', route('home')],
          'profile' => ['Profil', route('profile')],
          'programs' => ['Program Studi', route('programs')],
          'news' => ['Berita', route('news')],
          'help-center' => ['Pusat Bantuan', route('help-center')],
      ] as $name => [$label, $url])
        <a href="{{ $url }}" data-design-text-token="label-lg"
           class="font-label text-label-lg py-gutter-xs transition-colors duration-state-change {{ $current === $name || ($name === 'programs' && str_starts_with($current, 'programs.')) || ($name === 'news' && str_starts_with($current, 'news.')) ? 'text-accent border-b-2 border-accent' : 'text-light-on-surface-variant hover:text-light-primary' }}">{{ $label }}</a>
      @endforeach
    </nav>

    <div class="flex items-center gap-gutter-xs lg:gap-gutter-sm shrink-0">
      @auth
        @if (auth()->user()->is_admin)
          <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center justify-center gap-gutter-xs px-gutter-sm py-gutter-xs lg:px-gutter-md lg:py-gutter-sm rounded bg-light-primary text-light-on-primary hover:bg-accent transition-colors duration-state-change">
            <span class="material-symbols-outlined text-body-md" aria-hidden="true">admin_panel_settings</span>
            <span class="font-label text-label-sm lg:text-label-lg">Admin</span>
          </a>
        @else
          <a href="{{ route('lms') }}" class="inline-flex items-center justify-center px-gutter-sm py-gutter-xs lg:px-gutter-md lg:py-gutter-sm rounded bg-light-primary text-light-on-primary hover:bg-accent">
            <span class="font-label text-label-sm lg:text-label-lg">Dasbor LMS</span>
          </a>
        @endif
        <form method="POST" action="{{ route('logout') }}">
          @csrf
          <button type="submit" class="hidden lg:inline-flex items-center px-gutter-sm py-gutter-xs rounded border border-light-outline-variant text-light-on-surface-variant hover:text-light-error hover:border-light-error font-label text-label-sm">
            <span class="material-symbols-outlined text-body-sm" aria-hidden="true">logout</span>
          </button>
        </form>
      @else
        <a href="{{ route('login') }}" data-component-id="button-primary" data-component-type="button" data-component-variant="primary" class="inline-flex items-center justify-center gap-gutter-xs px-gutter-sm py-gutter-xs lg:px-gutter-md lg:py-gutter-sm rounded bg-light-primary text-light-on-primary hover:bg-accent transition-colors duration-state-change">
          <span class="material-symbols-outlined text-body-md hidden lg:inline" aria-hidden="true">login</span>
          <span data-design-text-token="label-lg" class="font-label text-label-sm lg:text-label-lg">Login</span>
        </a>
      @endauth
      <button id="mobile-menu-btn" type="button" aria-label="Buka menu navigasi" aria-expanded="false" aria-controls="mobile-drawer" class="lg:hidden inline-flex items-center justify-center w-9 h-9 rounded bg-light-surface-container-low text-light-primary border border-light-outline-variant">
        <span class="material-symbols-outlined" aria-hidden="true">menu</span>
      </button>
    </div>
  </div>

  <nav id="mobile-drawer" aria-label="Menu Seluler" hidden class="lg:hidden bg-light-surface-container-lowest border-t border-light-outline-variant px-page-margin py-gutter-md flex flex-col gap-gutter-xs">
    <a href="{{ route('home') }}" class="font-label text-label-lg text-accent py-gutter-xs">Beranda</a>
    <a href="{{ route('profile') }}" class="font-label text-label-lg text-light-on-surface py-gutter-xs">Profil</a>
    <a href="{{ route('programs') }}" class="font-label text-label-lg text-light-on-surface py-gutter-xs">Program Studi</a>
    <a href="{{ route('news') }}" class="font-label text-label-lg text-light-on-surface py-gutter-xs">Berita</a>
    <a href="{{ route('help-center') }}" class="font-label text-label-lg text-light-on-surface py-gutter-xs">Pusat Bantuan</a>
    <a href="{{ route('lms') }}" class="font-label text-label-lg text-light-on-surface py-gutter-xs">Akses Portal LMS</a>
    @auth
      <form method="POST" action="{{ route('logout') }}" class="pt-gutter-xs border-t border-light-outline-variant">
        @csrf
        <button type="submit" class="font-label text-label-lg text-light-error py-gutter-xs">Keluar</button>
      </form>
    @endauth
  </nav>
</header>
<script>
  (function () {
    const btn = document.getElementById('mobile-menu-btn');
    const drawer = document.getElementById('mobile-drawer');
    if (!btn || !drawer) return;
    btn.addEventListener('click', () => {
      const open = drawer.hasAttribute('hidden');
      if (open) { drawer.removeAttribute('hidden'); } else { drawer.setAttribute('hidden', 'true'); }
      btn.setAttribute('aria-expanded', String(open));
    });
    drawer.querySelectorAll('a').forEach((link) => {
      link.addEventListener('click', () => { drawer.setAttribute('hidden', 'true'); btn.setAttribute('aria-expanded', 'false'); });
    });
  })();
</script>
