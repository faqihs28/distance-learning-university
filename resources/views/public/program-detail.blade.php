@extends('layouts.public')

@section('title', $program->name.' — Detail Kurikulum')

@section('content')
<section class="bg-light-primary text-light-on-primary py-section-sm">
  <div class="max-w-5xl mx-auto px-page-margin lg:px-gutter-lg flex flex-col gap-gutter-sm">
    <a href="{{ route('programs') }}" class="inline-flex items-center gap-gutter-xs font-label text-label-sm text-accent-container hover:text-light-on-primary w-fit">
      <span class="material-symbols-outlined text-body-sm" aria-hidden="true">arrow_back</span> Semua Program Studi
    </a>
    <div class="flex flex-wrap items-center gap-gutter-sm">
      <span class="font-label text-label-sm px-gutter-sm py-gutter-xs rounded-full bg-accent text-on-accent">{{ $program->accreditation }}</span>
      <span class="font-mono text-mono-sm text-accent-container">{{ $program->degree }} • {{ $program->sks }} • Kode {{ $program->code }}</span>
    </div>
    <h1 data-design-text-token="display-lg" class="font-headline text-display-lg-mobile lg:text-display-lg">{{ $program->name }}</h1>
    <p data-design-text-token="body-lg" class="font-body text-body-lg text-light-primary-container max-w-2xl">{{ $program->description }}</p>
  </div>
</section>

<section class="py-section-sm lg:py-section-lg bg-light-surface">
  <div class="max-w-5xl mx-auto px-page-margin lg:px-gutter-lg grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl">
    <article class="lg:col-span-8 bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-gutter-xl flex flex-col gap-gutter-md">
      <h2 data-design-text-token="headline-md" class="font-headline text-headline-md text-light-on-surface">Struktur Kurikulum</h2>
      <div class="font-body text-body-lg text-light-on-surface-variant whitespace-pre-line">{{ $program->curriculum ?: 'Kurikulum program studi ini sedang diperbarui.' }}</div>
      <div class="pt-gutter-md border-t border-light-outline-variant flex flex-wrap gap-gutter-sm">
        <a href="{{ route('help-center', ['q' => 'pendaftaran']) }}" class="inline-flex items-center gap-gutter-xs px-gutter-lg py-gutter-sm rounded bg-accent text-on-accent hover:bg-light-primary font-label text-label-lg">
          <span class="material-symbols-outlined text-body-md">how_to_reg</span> Panduan Pendaftaran
        </a>
        <a href="{{ route('lms') }}" class="inline-flex items-center gap-gutter-sm px-gutter-lg py-gutter-sm rounded bg-light-surface-container-lowest text-light-primary border border-light-primary hover:bg-light-primary-container font-label text-label-lg">
          Akses Portal LMS
        </a>
      </div>
    </article>
    <aside class="lg:col-span-4 flex flex-col gap-gutter-md">
      <div class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-gutter-lg flex flex-col gap-gutter-xs">
        <span class="font-label text-label-sm text-accent uppercase">Informasi Program</span>
        <p class="font-body text-body-md text-light-on-surface-variant">Jenjang: <strong>{{ $program->degree }}</strong></p>
        <p class="font-body text-body-md text-light-on-surface-variant">Beban Studi: <strong>{{ $program->sks }}</strong></p>
        <p class="font-body text-body-md text-light-on-surface-variant">Akreditasi: <strong>{{ $program->accreditation }}</strong></p>
        <p class="font-body text-body-md text-light-on-surface-variant">Mode: <strong>100% Daring + Sentra Layanan</strong></p>
      </div>
      @if ($otherPrograms->isNotEmpty())
        <div class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-gutter-lg flex flex-col gap-gutter-sm">
          <span class="font-label text-label-sm text-accent uppercase">Program Lainnya</span>
          @foreach ($otherPrograms as $other)
            <a href="{{ route('programs.show', $other) }}" class="font-body text-body-md text-light-on-surface hover:text-accent">{{ $other->name }}</a>
          @endforeach
        </div>
      @endif
    </aside>
  </div>
</section>
@endsection
