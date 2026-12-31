@extends('layouts.public')

@section('title', 'Profil & Fasilitas — Universitas Terbuka Nusantara')

@section('content')
<section class="bg-light-primary text-light-on-primary py-section-sm">
  <div class="max-w-7xl mx-auto px-page-margin lg:px-gutter-lg flex flex-col gap-gutter-sm">
    <span data-design-text-token="label-sm" class="font-label text-label-sm px-gutter-md py-gutter-xs rounded-full bg-accent text-on-accent w-fit">Profil Institusi</span>
    <h1 data-design-text-token="display-lg" class="font-headline text-display-lg-mobile lg:text-display-lg">{{ $profile?->name }}</h1>
    <p data-design-text-token="body-lg" class="font-body text-body-lg text-light-primary-container">{{ $profile?->accreditation }}</p>
  </div>
</section>

<section class="py-section-sm lg:py-section-lg bg-light-surface">
  <div class="max-w-7xl mx-auto px-page-margin lg:px-gutter-lg grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-start">
    <article class="lg:col-span-7 bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-gutter-xl flex flex-col md:flex-row gap-gutter-lg items-start">
      <img src="{{ asset('images/rector_portrait.jpg') }}" alt="{{ $profile?->rector_name }}" class="w-24 h-32 lg:w-44 lg:h-56 object-cover rounded-md shrink-0 border border-light-outline-variant">
      <div class="flex flex-col gap-gutter-sm">
        <span class="font-label text-label-sm text-accent uppercase">Sambutan Pimpinan</span>
        <h2 class="font-headline text-headline-md text-light-on-surface">Membuka Akses Pendidikan Tinggi Tanpa Batas Geografis</h2>
        <p class="font-body text-body-md text-light-on-surface-variant">&#34;{{ $profile?->rector_quote }}&#34;</p>
        <div>
          <p class="font-title text-title-md text-light-primary">{{ $profile?->rector_name }}</p>
          <p class="font-body text-body-sm text-light-on-surface-variant">{{ $profile?->rector_title }}</p>
        </div>
      </div>
    </article>
    <div class="lg:col-span-5 flex flex-col gap-gutter-md">
      <article class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-gutter-lg flex flex-col gap-gutter-sm">
        <span class="font-label text-label-sm text-accent uppercase">Visi Universitas</span>
        <p class="font-body text-body-md text-light-on-surface-variant">{{ $profile?->vision_text }}</p>
      </article>
      <article class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-gutter-lg flex flex-col gap-gutter-sm">
        <span class="font-label text-label-sm text-accent uppercase">Misi Utama</span>
        <ul class="list-disc pl-gutter-lg flex flex-col gap-gutter-xs text-body-md text-light-on-surface-variant">
          @foreach ($profile?->mission_items ?? [] as $mission)
            <li>{{ $mission }}</li>
          @endforeach
        </ul>
      </article>
    </div>
  </div>
</section>

<section class="py-section-sm lg:py-section-lg bg-light-surface-container-low border-y border-light-outline-variant">
  <div class="max-w-7xl mx-auto px-page-margin lg:px-gutter-lg flex flex-col gap-gutter-lg">
    <div>
      <span class="font-label text-label-sm text-accent uppercase">Ekosistem Belajar</span>
      <h2 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-light-on-surface">Fasilitas Digital &amp; Sentra Layanan</h2>
    </div>
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-gutter-md">
      @foreach ($facilities as $facility)
        <div class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-gutter-md flex items-start gap-gutter-sm">
          <span class="material-symbols-outlined text-accent shrink-0" aria-hidden="true">{{ $facility->icon }}</span>
          <div>
            <h3 class="font-title text-title-md text-light-on-surface">{{ $facility->title }}</h3>
            <p class="font-body text-body-sm text-light-on-surface-variant">{{ $facility->description }}</p>
          </div>
        </div>
      @endforeach
    </div>
  </div>
</section>
@endsection
