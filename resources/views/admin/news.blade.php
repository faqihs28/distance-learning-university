@extends('layouts.admin')

@section('title', 'Berita & Pengumuman — Admin UTN')

@section('content')
<header class="flex flex-wrap items-center justify-between gap-gutter-md">
  <div>
    <span class="font-label text-label-sm text-accent uppercase">Dasbor Operasional</span>
    <h1 class="font-headline text-headline-lg text-light-on-surface">Berita &amp; Pengumuman</h1>
  </div>
  <button type="button" data-open-modal="modal-news-create" class="inline-flex items-center gap-gutter-xs px-gutter-lg py-gutter-sm rounded bg-accent text-on-accent hover:bg-light-primary font-label text-label-lg">
    <span class="material-symbols-outlined text-body-lg">add</span> Tambah Berita
  </button>
</header>

<section class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md overflow-hidden">
  <div class="overflow-x-auto">
    <table class="w-full text-left border-collapse">
      <thead class="bg-light-surface-container-low border-b border-light-outline-variant">
        <tr>
          <th class="px-gutter-lg py-gutter-md font-label text-label-sm text-light-on-surface-variant uppercase">Judul</th>
          <th class="px-gutter-lg py-gutter-md font-label text-label-sm text-light-on-surface-variant uppercase">Kategori</th>
          <th class="px-gutter-lg py-gutter-md font-label text-label-sm text-light-on-surface-variant uppercase">Status</th>
          <th class="px-gutter-lg py-gutter-md font-label text-label-sm text-light-on-surface-variant uppercase">Tanggal</th>
          <th class="px-gutter-lg py-gutter-md font-label text-label-sm text-light-on-surface-variant uppercase text-right">Aksi</th>
        </tr>
      </thead>
      <tbody class="divide-y divide-light-outline-variant">
        @foreach ($items as $item)
          <tr class="hover:bg-light-surface-container-low/60">
            <td class="px-gutter-lg py-gutter-md">
              <span class="font-title text-title-md text-light-on-surface">{{ $item->title }}</span>
              @if ($item->is_featured)<span class="ml-gutter-xs font-label text-label-sm text-accent">• Berita Utama</span>@endif
            </td>
            <td class="px-gutter-lg py-gutter-md font-body text-body-sm text-light-on-surface-variant">{{ $item->category }}</td>
            <td class="px-gutter-lg py-gutter-md">
              <span class="font-label text-label-sm px-gutter-sm py-gutter-xs rounded-full {{ $item->is_published ? 'bg-success-container text-on-success-container' : 'bg-warning-container text-on-warning-container' }}">{{ $item->is_published ? 'published' : 'draft' }}</span>
            </td>
            <td class="px-gutter-lg py-gutter-md font-body text-body-sm text-light-on-surface-variant tabular-nums">{{ $item->published_at?->translatedFormat('d M Y') }}</td>
            <td class="px-gutter-lg py-gutter-md text-right">
              <div class="inline-flex items-center gap-gutter-xs">
                <a href="{{ route('news.show', $item) }}" target="_blank" class="px-gutter-sm py-gutter-xs rounded border border-light-outline-variant font-label text-label-sm text-light-on-surface">Lihat</a>
                <button type="button" data-edit-news="{{ json_encode($item->only(['title', 'category', 'excerpt', 'body', 'image', 'published_at', 'is_published', 'is_featured']), JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_TAG | JSON_HEX_AMP) }}" data-action="{{ route('admin.news.update', $item) }}" class="px-gutter-sm py-gutter-xs rounded bg-light-primary text-light-on-primary font-label text-label-sm">Edit</button>
                <form method="POST" action="{{ route('admin.news.destroy', $item) }}" onsubmit="return confirm('Hapus berita ini?');">
                  @csrf @method('DELETE')
                  <button type="submit" class="px-gutter-sm py-gutter-xs rounded bg-light-error-container text-light-on-error-container font-label text-label-sm">Hapus</button>
                </form>
              </div>
            </td>
          </tr>
        @endforeach
      </tbody>
    </table>
  </div>
</section>

@include('admin.partials.news-modals')
@endsection
