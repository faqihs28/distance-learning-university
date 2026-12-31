@extends('layouts.admin')

@section('title', 'Umpan Balik Artikel — Admin UTN')

@section('content')
<header class="flex flex-wrap items-center justify-between gap-gutter-md">
  <div>
    <span class="font-label text-label-sm text-accent uppercase">Dasbor Operasional</span>
    <h1 class="font-headline text-headline-lg text-light-on-surface">Umpan Balik Artikel</h1>
  </div>
  <button type="button" data-open-modal="modal-feedback-create" class="inline-flex items-center gap-gutter-xs px-gutter-lg py-gutter-sm rounded bg-accent text-on-accent hover:bg-light-primary font-label text-label-lg">
    <span class="material-symbols-outlined text-body-lg">add</span> Catat Umpan Balik
  </button>
</header>

<section class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
  <article class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-gutter-lg flex flex-col gap-gutter-xs">
    <span class="font-label text-label-sm text-light-on-surface-variant">Total Vote "Ya"</span>
    <span class="font-headline text-headline-lg text-success tabular-nums">{{ $yesCount }}</span>
    <span class="font-body text-body-sm text-accent">Tabel: faq_feedback</span>
  </article>
  <article class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-gutter-lg flex flex-col gap-gutter-xs">
    <span class="font-label text-label-sm text-light-on-surface-variant">Total Vote "Tidak"</span>
    <span class="font-headline text-headline-lg text-warning tabular-nums">{{ $noCount }}</span>
    <span class="font-body text-body-sm text-light-on-surface-variant">Masukan perbaikan artikel</span>
  </article>
</section>

<section class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md overflow-hidden">
  <div class="overflow-x-auto">
    <table class="w-full text-left border-collapse">
      <thead class="bg-light-surface-container-low border-b border-light-outline-variant">
        <tr>
          <th class="px-gutter-lg py-gutter-md font-label text-label-sm text-light-on-surface-variant uppercase">Artikel FAQ</th>
          <th class="px-gutter-lg py-gutter-md font-label text-label-sm text-light-on-surface-variant uppercase">Vote</th>
          <th class="px-gutter-lg py-gutter-md font-label text-label-sm text-light-on-surface-variant uppercase">Waktu</th>
          <th class="px-gutter-lg py-gutter-md font-label text-label-sm text-light-on-surface-variant uppercase text-right">Aksi</th>
        </tr>
      </thead>
      <tbody class="divide-y divide-light-outline-variant">
        @forelse ($feedback as $row)
          <tr class="hover:bg-light-surface-container-low/60">
            <td class="px-gutter-lg py-gutter-md">
              <a href="{{ route('help-center', ['kategori' => $row->faq?->category?->slug ?? 'all']) }}#{{ $row->faq?->slug }}" target="_blank" class="font-title text-title-md text-light-on-surface hover:text-accent">{{ $row->faq?->question ?? 'Artikel telah dihapus' }}</a>
            </td>
            <td class="px-gutter-lg py-gutter-md">
              <span class="inline-flex items-center gap-gutter-xs font-label text-label-sm px-gutter-sm py-gutter-xs rounded-full {{ $row->vote === 'yes' ? 'bg-success-container text-on-success-container' : 'bg-warning-container text-on-warning-container' }}">
                <span class="material-symbols-outlined text-body-sm">{{ $row->vote === 'yes' ? 'thumb_up' : 'thumb_down' }}</span> {{ $row->vote === 'yes' ? 'Ya' : 'Tidak' }}
              </span>
            </td>
            <td class="px-gutter-lg py-gutter-md font-body text-body-sm text-light-on-surface-variant tabular-nums">{{ $row->created_at->translatedFormat('d M Y H:i') }}</td>
            <td class="px-gutter-lg py-gutter-md text-right">
              <form method="POST" action="{{ route('admin.feedback.destroy', $row) }}" onsubmit="return confirm('Hapus catatan umpan balik ini?');">
                @csrf @method('DELETE')
                <button type="submit" class="px-gutter-sm py-gutter-xs rounded bg-light-error-container text-light-on-error-container font-label text-label-sm hover:bg-light-error hover:text-light-on-error">Hapus</button>
              </form>
            </td>
          </tr>
        @empty
          <tr><td colspan="4" class="px-gutter-lg py-gutter-xl text-center font-body text-body-md text-light-on-surface-variant">Belum ada umpan balik tercatat.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
</section>

<div data-modal id="modal-feedback-create" hidden class="fixed inset-0 z-50 bg-light-primary/60 flex items-center justify-center p-gutter-md overflow-y-auto">
  <div class="bg-light-surface-container-lowest border border-light-outline-variant rounded-lg w-full max-w-xl p-gutter-xl flex flex-col gap-gutter-md my-auto">
    <div class="flex items-center justify-between gap-gutter-md">
      <h2 class="font-headline text-headline-md text-light-on-surface">Catat Umpan Balik</h2>
      <button type="button" data-close-modal aria-label="Tutup" class="w-9 h-9 rounded bg-light-surface-container-low text-light-primary flex items-center justify-center"><span class="material-symbols-outlined">close</span></button>
    </div>
    <form method="POST" action="{{ route('admin.feedback.store') }}" class="flex flex-col gap-gutter-md">
      @csrf
      <label class="flex flex-col gap-gutter-xs">
        <span class="font-label text-label-sm text-light-on-surface-variant">Artikel FAQ</span>
        <select name="faq_id" required class="px-gutter-md py-gutter-sm rounded border border-light-outline-variant text-body-md focus:border-accent focus:ring-0">
          @foreach ($faqs as $faq)
            <option value="{{ $faq->id }}">{{ $faq->question }}</option>
          @endforeach
        </select>
      </label>
      <label class="flex flex-col gap-gutter-xs">
        <span class="font-label text-label-sm text-light-on-surface-variant">Vote</span>
        <select name="vote" class="px-gutter-md py-gutter-sm rounded border border-light-outline-variant text-body-md focus:border-accent focus:ring-0">
          <option value="yes">Ya (membantu)</option>
          <option value="no">Tidak (perlu perbaikan)</option>
        </select>
      </label>
      <div class="flex items-center justify-end gap-gutter-sm pt-gutter-sm border-t border-light-outline-variant">
        <button type="button" data-close-modal class="px-gutter-lg py-gutter-sm rounded border border-light-outline-variant font-label text-label-lg text-light-on-surface">Batal</button>
        <button type="submit" class="px-gutter-lg py-gutter-sm rounded bg-accent text-on-accent font-label text-label-lg hover:bg-light-primary">Simpan</button>
      </div>
    </form>
  </div>
</div>
@endsection
