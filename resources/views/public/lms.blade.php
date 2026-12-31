@extends('layouts.public')

@section('title', 'Akses Portal LMS — Universitas Terbuka Nusantara')

@section('content')
<section class="bg-light-primary text-light-on-primary py-section-sm lg:py-section-lg">
  <div class="max-w-7xl mx-auto px-page-margin lg:px-gutter-lg grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-center">
    <div class="lg:col-span-7 flex flex-col gap-gutter-lg">
      <div class="inline-flex items-center gap-gutter-xs px-gutter-md py-gutter-xs rounded-full bg-accent text-on-accent w-fit">
        <span class="material-symbols-outlined text-body-sm" aria-hidden="true">laptop_chromebook</span>
        <span class="font-label text-label-sm">LMS Terpadu • Aktif 24 Jam</span>
      </div>
      <h1 data-design-text-token="display-lg" class="font-headline text-display-lg-mobile lg:text-display-lg">Akses Portal Pembelajaran LMS</h1>
      <p data-design-text-token="body-lg" class="font-body text-body-lg text-light-primary-container max-w-prose">Masuk menggunakan NIM dan kata sandi untuk mengakses modul, forum diskusi, tugas, jadwal webinar, serta kartu hasil studi.</p>
      <div class="flex flex-wrap gap-gutter-sm">
        <a href="{{ route('help-center', ['q' => 'LMS']) }}" class="inline-flex items-center gap-gutter-xs px-gutter-lg py-gutter-sm rounded bg-accent text-on-accent font-label text-label-lg hover:bg-light-surface-container-lowest hover:text-light-primary">
          <span class="material-symbols-outlined text-body-md">help_center</span> Panduan Aktivasi LMS
        </a>
        <a href="{{ route('help-center', ['q' => 'kata sandi']) }}" class="inline-flex items-center gap-gutter-sm px-gutter-lg py-gutter-sm rounded border border-light-primary-container text-light-on-primary font-label text-label-lg hover:bg-light-surface-container-lowest hover:text-light-primary">
          Lupa Kata Sandi?
        </a>
      </div>
    </div>

    <div class="lg:col-span-5 bg-light-surface-container-lowest text-light-on-surface border border-light-outline-variant rounded-lg p-gutter-xl flex flex-col gap-gutter-md">
      <div class="flex flex-col gap-gutter-xs">
        <span class="font-label text-label-sm text-accent uppercase">Masuk Portal</span>
        <h2 class="font-headline text-headline-md text-light-primary">Login Akun UTN</h2>
      </div>
      @if ($errors->any())
        <div class="rounded border border-light-error/30 bg-light-error-container p-gutter-sm text-light-on-error-container text-body-sm">
          @foreach ($errors->all() as $error)<div>{{ $error }}</div>@endforeach
        </div>
      @endif
      <form method="POST" action="{{ route('login') }}" class="flex flex-col gap-gutter-md">
        @csrf
        <label class="flex flex-col gap-gutter-xs">
          <span class="font-label text-label-sm text-light-on-surface-variant">Surel / NIM</span>
          <input type="email" name="email" value="{{ old('email') }}" required autocomplete="username" placeholder="nama@utnusantara.ac.id" class="px-gutter-md py-gutter-sm rounded border border-light-outline-variant text-body-md focus:border-accent focus:ring-0">
        </label>
        <label class="flex flex-col gap-gutter-xs">
          <span class="font-label text-label-sm text-light-on-surface-variant">Kata Sandi</span>
          <input type="password" name="password" required autocomplete="current-password" placeholder="••••••••" class="px-gutter-md py-gutter-sm rounded border border-light-outline-variant text-body-md focus:border-accent focus:ring-0">
        </label>
        <label class="flex items-center gap-gutter-sm font-body text-body-sm text-light-on-surface-variant">
          <input type="checkbox" name="remember" class="rounded border-light-outline-variant text-accent focus:ring-accent"> Ingat saya
        </label>
        <button type="submit" class="inline-flex items-center justify-center gap-gutter-xs px-gutter-lg py-gutter-sm rounded bg-accent text-on-accent hover:bg-light-primary font-label text-label-lg">
          <span class="material-symbols-outlined text-body-md">login</span> Masuk
        </button>
      </form>
      <p class="font-body text-body-sm text-light-on-surface-variant border-t border-light-outline-variant pt-gutter-sm">Akun LMS aktif otomatis maksimal 1x24 jam setelah pembayaran SPP terverifikasi.</p>
    </div>
  </div>
</section>
@endsection
