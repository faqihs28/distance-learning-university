@extends('layouts.public')

@section('title', 'Program Studi — Universitas Terbuka Nusantara')

@section('content')
<section class="bg-light-primary text-light-on-primary py-section-sm">
  <div class="max-w-7xl mx-auto px-page-margin lg:px-gutter-lg flex flex-col gap-gutter-sm">
    <span data-design-text-token="label-sm" class="font-label text-label-sm px-gutter-md py-gutter-xs rounded-full bg-accent text-on-accent w-fit">Akademik &amp; Kurikulum</span>
    <h1 data-design-text-token="display-lg" class="font-headline text-display-lg-mobile lg:text-display-lg">Program Studi Jarak Jauh</h1>
    <p data-design-text-token="body-lg" class="font-body text-body-lg text-light-primary-container max-w-2xl">Tersedia {{ $programs->count() }} program studi dengan sistem SKS fleksibel untuk mahasiswa penuh waktu maupun profesional bekerja.</p>
  </div>
</section>

<section class="py-section-sm lg:py-section-lg bg-light-surface">
  <div class="max-w-7xl mx-auto px-page-margin lg:px-gutter-lg grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-gutter-lg">
    @foreach ($programs as $program)
      <article class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-gutter-lg flex flex-col justify-between gap-gutter-md h-full">
        <div class="flex flex-col gap-gutter-sm">
          <header class="flex items-center justify-between gap-gutter-xs">
            <span data-design-text-token="label-sm" class="font-label text-label-sm px-gutter-sm py-gutter-xs rounded-full bg-accent-container text-on-accent-container">{{ $program->accreditation }}</span>
            <span data-design-text-token="mono-sm" class="font-mono text-mono-sm text-light-outline tabular-nums">{{ $program->sks }}</span>
          </header>
          <h2 data-design-text-token="headline-sm" class="font-headline text-headline-sm text-light-on-surface">{{ $program->name }}</h2>
          <p data-design-text-token="body-md" class="font-body text-body-md text-light-on-surface-variant">{{ $program->description }}</p>
        </div>
        <footer class="pt-gutter-sm border-t border-light-outline-variant">
          <a href="{{ route('programs.show', $program) }}" class="inline-flex items-center gap-gutter-xs font-label text-label-lg text-accent hover:text-light-primary">
            <span>Detail Kurikulum</span>
            <span class="material-symbols-outlined text-body-sm" aria-hidden="true">arrow_forward</span>
          </a>
        </footer>
      </article>
    @endforeach
  </div>
</section>
@endsection
