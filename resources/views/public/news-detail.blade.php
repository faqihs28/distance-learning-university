@extends('layouts.public')

@section('title', $news->title.' — Universitas Terbuka Nusantara')

@section('content')
<section class="bg-light-primary text-light-on-primary py-section-sm">
  <div class="max-w-5xl mx-auto px-page-margin lg:px-gutter-lg flex flex-col gap-gutter-sm">
    <a href="{{ route('news') }}" class="inline-flex items-center gap-gutter-xs font-label text-label-sm text-accent-container hover:text-light-on-primary w-fit">
      <span class="material-symbols-outlined text-body-sm" aria-hidden="true">arrow_back</span> Arsip Pengumuman
    </a>
    <div class="flex flex-wrap items-center gap-gutter-sm">
      <span class="font-label text-label-sm px-gutter-sm py-gutter-xs rounded-full bg-accent text-on-accent">{{ $news->category }}</span>
      <span class="font-body text-body-sm text-light-primary-container tabular-nums">{{ $news->published_at?->translatedFormat('d F Y') }}</span>
    </div>
    <h1 data-design-text-token="display-lg" class="font-headline text-headline-lg-mobile lg:text-headline-lg">{{ $news->title }}</h1>
  </div>
</section>

<section class="py-section-sm lg:py-section-lg bg-light-surface">
  <div class="max-w-5xl mx-auto px-page-margin lg:px-gutter-lg grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl">
    <article class="lg:col-span-8 bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-gutter-xl flex flex-col gap-gutter-md">
      @if ($news->image)
        <img src="{{ asset($news->image) }}" alt="{{ $news->title }}" class="w-full h-56 lg:h-72 object-cover rounded-md">
      @endif
      <p class="font-body text-body-lg text-light-primary font-bold">{{ $news->excerpt }}</p>
      <div class="font-body text-body-lg text-light-on-surface-variant whitespace-pre-line">{{ $news->body }}</div>
    </article>
    <aside class="lg:col-span-4 flex flex-col gap-gutter-md">
      <div class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-gutter-lg flex flex-col gap-gutter-sm">
        <span class="font-label text-label-sm text-accent uppercase">Berita Lainnya</span>
        @foreach ($related as $item)
          <a href="{{ route('news.show', $item) }}" class="font-body text-body-md text-light-on-surface hover:text-accent border-b border-light-outline-variant pb-gutter-xs last:border-0">{{ $item->title }}</a>
        @endforeach
      </div>
      <a href="{{ route('help-center') }}" class="bg-light-primary-container text-light-primary rounded-md p-gutter-lg flex items-center gap-gutter-sm hover:bg-accent-container transition-colors">
        <span class="material-symbols-outlined text-body-lg">help_center</span>
        <span class="font-label text-label-lg">Butuh bantuan? Buka Pusat Bantuan</span>
      </a>
    </aside>
  </div>
</section>
@endsection
