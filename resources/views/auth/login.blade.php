@extends('layouts.public')

@section('title', 'Login — Universitas Terbuka Nusantara')

@section('content')
<section class="bg-light-primary text-light-on-primary py-section-sm lg:py-section-lg">
  <div class="max-w-7xl mx-auto px-page-margin lg:px-gutter-lg grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-center">
    <div class="lg:col-span-7 flex flex-col gap-gutter-lg">
      <span class="font-label text-label-sm px-gutter-md py-gutter-xs rounded-full bg-accent text-on-accent w-fit">Portal Resmi UT Nusantara</span>
      <h1 class="font-headline text-display-lg-mobile lg:text-display-lg">Masuk ke Portal Universitas</h1>
      <p class="font-body text-body-lg text-light-primary-container max-w-prose">Gunakan akun admin untuk mengelola FAQ, kategori, berita, dan konten portal. Mahasiswa dapat masuk untuk mengakses dasbor LMS.</p>
      <div class="bg-accent/20 border border-light-primary-container rounded-md p-gutter-lg flex flex-col gap-gutter-xs max-w-md">
        <span class="font-label text-label-sm text-accent-container uppercase">Akun Demo</span>
        <p class="font-body text-body-sm text-light-primary-container">Admin: <code class="font-mono">admin@utnusantara.ac.id</code> / <code class="font-mono">password</code></p>
        <p class="font-body text-body-sm text-light-primary-container">Mahasiswa: <code class="font-mono">mahasiswa@utnusantara.ac.id</code> / <code class="font-mono">password</code></p>
      </div>
    </div>

    <div class="lg:col-span-5 bg-light-surface-container-lowest text-light-on-surface border border-light-outline-variant rounded-lg p-gutter-xl flex flex-col gap-gutter-md">
      <div class="flex flex-col gap-gutter-xs">
        <span class="font-label text-label-sm text-accent uppercase">Autentikasi</span>
        <h2 class="font-headline text-headline-md text-light-primary">Login</h2>
      </div>

      @if (session('error'))
        <div role="alert" class="rounded border border-light-error/30 bg-light-error-container px-gutter-md py-gutter-sm font-body text-body-sm text-light-on-error-container">{{ session('error') }}</div>
      @endif
      @if ($errors->any())
        <div role="alert" class="rounded border border-light-error/30 bg-light-error-container px-gutter-md py-gutter-sm font-body text-body-sm text-light-on-error-container">
          @foreach ($errors->all() as $error)<div>{{ $error }}</div>@endforeach
        </div>
      @endif

      <form method="POST" action="{{ route('login') }}" class="flex flex-col gap-gutter-md">
        @csrf
        <label class="flex flex-col gap-gutter-xs">
          <span class="font-label text-label-sm text-light-on-surface-variant">Alamat Surel</span>
          <input type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username" placeholder="admin@utnusantara.ac.id" class="px-gutter-md py-gutter-sm rounded border border-light-outline-variant text-body-md focus:border-accent focus:ring-0">
        </label>
        <label class="flex flex-col gap-gutter-xs">
          <span class="font-label text-label-sm text-light-on-surface-variant">Kata Sandi</span>
          <input type="password" name="password" required autocomplete="current-password" placeholder="••••••••" class="px-gutter-md py-gutter-sm rounded border border-light-outline-variant text-body-md focus:border-accent focus:ring-0">
        </label>
        <label class="flex items-center gap-gutter-sm font-body text-body-sm text-light-on-surface-variant">
          <input type="checkbox" name="remember" class="rounded border-light-outline-variant text-accent focus:ring-accent"> Ingat saya
        </label>
        <button type="submit" class="inline-flex items-center justify-center gap-gutter-xs px-gutter-lg py-gutter-sm rounded bg-light-primary text-light-on-primary hover:bg-accent font-label text-label-lg">
          <span class="material-symbols-outlined text-body-md">login</span> Masuk
        </button>
      </form>
      <a href="{{ route('home') }}" class="font-label text-label-sm text-accent hover:text-light-primary pt-gutter-xs">← Kembali ke Beranda</a>
    </div>
  </div>
</section>
@endsection
