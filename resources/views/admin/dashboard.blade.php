@extends('layouts.admin')

@section('title', 'Manajemen FAQ & Kategori — Admin UTN')

@section('content')
<header class="flex flex-wrap items-center justify-between gap-gutter-md">
  <div>
    <span data-design-text-token="label-sm" class="font-label text-label-sm text-accent uppercase">Dasbor Operasional</span>
    <h1 data-design-text-token="headline-lg" class="font-headline text-headline-lg text-light-on-surface">Manajemen FAQ &amp; Kategori</h1>
  </div>
  <div class="flex items-center gap-gutter-sm">
    <button type="button" data-open-modal="modal-category-create" data-component-id="button-secondary" data-component-type="button" data-component-variant="secondary" class="inline-flex items-center gap-gutter-xs px-gutter-md py-gutter-sm rounded bg-light-surface-container-lowest text-light-primary border border-light-primary hover:bg-light-primary-container transition-colors duration-state-change">
      <span class="material-symbols-outlined text-body-lg" aria-hidden="true">create_new_folder</span>
      <span data-design-text-token="label-lg" class="font-label text-label-lg">Tambah Kategori</span>
    </button>
    <button type="button" data-open-modal="modal-faq-create" data-component-id="button-with-icon" data-component-type="button" data-component-variant="with-icon" class="inline-flex items-center gap-gutter-xs px-gutter-lg py-gutter-sm rounded bg-accent text-on-accent hover:bg-light-primary transition-colors duration-state-change">
      <span class="material-symbols-outlined text-body-lg" aria-hidden="true">add</span>
      <span data-design-text-token="label-lg" class="font-label text-label-lg">Tambah FAQ</span>
    </button>
  </div>
</header>

<!-- Overview Metric Cards -->
<section aria-label="Ringkasan Statistik FAQ" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-gutter-md">
  <article class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-gutter-lg flex flex-col gap-gutter-xs">
    <span class="font-label text-label-sm text-light-on-surface-variant">Total Artikel FAQ</span>
    <span class="font-headline text-headline-lg text-light-primary tabular-nums">{{ $metrics['total'] }}</span>
    <span class="font-body text-body-sm text-accent">Tabel: faqs</span>
  </article>
  <article class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-gutter-lg flex flex-col gap-gutter-xs">
    <span class="font-label text-label-sm text-light-on-surface-variant">Status Published</span>
    <span class="font-headline text-headline-lg text-success tabular-nums">{{ $metrics['published'] }}</span>
    <span class="font-body text-body-sm text-light-on-surface-variant">Tayang di /pusat-bantuan</span>
  </article>
  <article class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-gutter-lg flex flex-col gap-gutter-xs">
    <span class="font-label text-label-sm text-light-on-surface-variant">Status Draft</span>
    <span class="font-headline text-headline-lg text-warning tabular-nums">{{ $metrics['draft'] }}</span>
    <span class="font-body text-body-sm text-light-on-surface-variant">Menunggu tinjauan</span>
  </article>
  <article class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-gutter-lg flex flex-col gap-gutter-xs">
    <span class="font-label text-label-sm text-light-on-surface-variant">Kategori Aktif</span>
    <span class="font-headline text-headline-lg text-light-primary tabular-nums">{{ $metrics['categories'] }}</span>
    <span class="font-body text-body-sm text-accent">Tabel: faq_categories</span>
  </article>
</section>

<!-- Tabs: Artikel FAQ (faqs) vs Kategori FAQ (faq_categories) -->
<section data-component-id="tabs-with-icon" data-component-type="tabs" data-component-variant="with-icon" class="flex flex-col gap-gutter-md">
  <div class="flex flex-wrap items-center justify-between gap-gutter-md">
    <div role="tablist" aria-label="Tabel Manajemen" class="inline-flex items-center gap-gutter-xs p-gutter-xs rounded bg-light-surface-container-low border border-light-outline-variant">
      <button type="button" role="tab" id="admin-tab-faqs" aria-selected="true" aria-controls="admin-panel-faqs" class="admin-tab inline-flex items-center gap-gutter-sm px-gutter-md py-gutter-sm rounded bg-light-surface-container-lowest text-light-primary border border-light-outline-variant">
        <span class="material-symbols-outlined text-body-lg" aria-hidden="true">help_center</span>
        <span class="font-label text-label-lg">Artikel FAQ (faqs)</span>
      </button>
      <button type="button" role="tab" id="admin-tab-cats" aria-selected="false" aria-controls="admin-panel-cats" class="admin-tab inline-flex items-center gap-gutter-sm px-gutter-md py-gutter-sm rounded text-light-on-surface-variant hover:text-light-primary">
        <span class="material-symbols-outlined text-body-lg" aria-hidden="true">folder_open</span>
        <span class="font-label text-label-lg">Kategori (faq_categories)</span>
      </button>
    </div>

    <form method="GET" action="{{ route('admin.dashboard') }}" class="flex flex-wrap items-center gap-gutter-sm min-w-0">
      <input type="hidden" name="tab" value="faqs">
      <input type="search" name="q" value="{{ $filters['q'] }}" aria-label="Cari di tabel FAQ" placeholder="Cari judul FAQ..." class="px-gutter-md py-gutter-xs rounded border border-light-outline-variant bg-light-surface-container-lowest text-body-md text-light-on-surface placeholder:text-light-outline focus:border-accent focus:ring-0">
      <select name="status" aria-label="Filter status" class="px-gutter-md py-gutter-xs rounded border border-light-outline-variant bg-light-surface-container-lowest text-body-md text-light-on-surface focus:border-accent focus:ring-0">
        <option value="all" @selected($filters['status'] === 'all')>Semua Status</option>
        <option value="published" @selected($filters['status'] === 'published')>published</option>
        <option value="draft" @selected($filters['status'] === 'draft')>draft</option>
      </select>
      <select name="kategori" aria-label="Filter kategori" class="px-gutter-md py-gutter-xs rounded border border-light-outline-variant bg-light-surface-container-lowest text-body-md text-light-on-surface focus:border-accent focus:ring-0">
        <option value="all" @selected($filters['kategori'] === 'all')>Semua Kategori</option>
        @foreach ($allCategories as $cat)
          <option value="{{ $cat->id }}" @selected($filters['kategori'] === (string) $cat->id)>{{ $cat->name }}</option>
        @endforeach
      </select>
      <button type="submit" class="px-gutter-md py-gutter-xs rounded bg-light-primary text-light-on-primary font-label text-label-sm hover:bg-accent">Filter</button>
    </form>
  </div>

  <!-- Panel 1: faqs CRUD Table -->
  <div role="tabpanel" id="admin-panel-faqs" aria-labelledby="admin-tab-faqs" data-component-id="table-interactive" data-component-type="table" data-component-variant="interactive" class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md overflow-hidden">
    <div class="overflow-x-auto">
      <table class="w-full text-left border-collapse">
        <thead class="bg-light-surface-container-low border-b border-light-outline-variant">
          <tr>
            <th scope="col" class="px-gutter-lg py-gutter-md font-label text-label-sm text-light-on-surface-variant uppercase">Pertanyaan</th>
            <th scope="col" class="px-gutter-lg py-gutter-md font-label text-label-sm text-light-on-surface-variant uppercase">Kategori</th>
            <th scope="col" class="px-gutter-lg py-gutter-md font-label text-label-sm text-light-on-surface-variant uppercase">Status</th>
            <th scope="col" class="px-gutter-lg py-gutter-md font-label text-label-sm text-light-on-surface-variant uppercase">Diperbarui</th>
            <th scope="col" class="px-gutter-lg py-gutter-md font-label text-label-sm text-light-on-surface-variant uppercase text-right">Aksi</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-light-outline-variant">
          @forelse ($faqs as $faq)
            <tr class="hover:bg-light-surface-container-low/60">
              <td class="px-gutter-lg py-gutter-md">
                <span class="font-title text-title-md text-light-on-surface">{{ $faq->question }}</span>
                <p class="font-body text-body-sm text-light-outline mt-gutter-xs">Ya: {{ $faq->helpful_yes }} · Tidak: {{ $faq->helpful_no }} · Dilihat: {{ $faq->view_count }}</p>
              </td>
              <td class="px-gutter-lg py-gutter-md">
                <span class="font-body text-body-sm px-gutter-sm py-gutter-xs rounded bg-light-primary-container text-light-primary whitespace-nowrap">{{ $faq->category?->name }}</span>
              </td>
              <td class="px-gutter-lg py-gutter-md">
                @if ($faq->status === 'published')
                  <span class="inline-flex items-center gap-gutter-xs font-label text-label-sm px-gutter-sm py-gutter-xs rounded-full bg-success-container text-on-success-container whitespace-nowrap">
                    <span class="w-1.5 h-1.5 rounded-full bg-success" aria-hidden="true"></span> published
                  </span>
                @else
                  <span class="inline-flex items-center gap-gutter-xs font-label text-label-sm px-gutter-sm py-gutter-xs rounded-full bg-warning-container text-on-warning-container whitespace-nowrap">
                    <span class="w-1.5 h-1.5 rounded-full bg-warning" aria-hidden="true"></span> draft
                  </span>
                @endif
              </td>
              <td class="px-gutter-lg py-gutter-md whitespace-nowrap">
                <span class="font-body text-body-sm text-light-on-surface-variant tabular-nums">{{ $faq->updated_at->translatedFormat('d M Y') }}</span>
              </td>
              <td class="px-gutter-lg py-gutter-md text-right">
                <div class="inline-flex items-center gap-gutter-xs">
                  @if ($faq->status === 'draft')
                    <form method="POST" action="{{ route('admin.faqs.publish', $faq) }}">
                      @csrf @method('PATCH')
                      <button type="submit" class="inline-flex items-center gap-gutter-xs px-gutter-sm py-gutter-xs rounded bg-accent text-on-accent hover:bg-light-primary font-label text-label-sm">
                        <span class="material-symbols-outlined text-body-sm" aria-hidden="true">publish</span> Terbitkan
                      </button>
                    </form>
                  @endif
                  <button type="button" data-edit-faq="{{ json_encode($faq->only(['id', 'question', 'answer', 'faq_category_id', 'status', 'sort_order']), JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_TAG | JSON_HEX_AMP) }}" data-action="{{ route('admin.faqs.update', $faq) }}" class="inline-flex items-center gap-gutter-xs px-gutter-sm py-gutter-xs rounded bg-light-primary text-light-on-primary hover:bg-accent font-label text-label-sm">
                    <span class="material-symbols-outlined text-body-sm" aria-hidden="true">edit</span> Edit
                  </button>
                  <form method="POST" action="{{ route('admin.faqs.destroy', $faq) }}" onsubmit="return confirm('Hapus artikel FAQ ini? Tindakan ini tidak dapat dibatalkan.');">
                    @csrf @method('DELETE')
                    <button type="submit" class="inline-flex items-center gap-gutter-xs px-gutter-sm py-gutter-xs rounded bg-light-error-container text-light-on-error-container hover:bg-light-error hover:text-light-on-error font-label text-label-sm">
                      <span class="material-symbols-outlined text-body-sm" aria-hidden="true">delete</span> Hapus
                    </button>
                  </form>
                </div>
              </td>
            </tr>
          @empty
            <tr><td colspan="5" class="px-gutter-lg py-gutter-xl text-center font-body text-body-md text-light-on-surface-variant">Tidak ada artikel FAQ yang cocok.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>

  <!-- Panel 2: faq_categories CRUD Table -->
  <div role="tabpanel" id="admin-panel-cats" aria-labelledby="admin-tab-cats" @unless($filters['tab'] === 'kategori') hidden @endunless class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md overflow-hidden">
    <div class="overflow-x-auto">
      <table class="w-full text-left border-collapse">
        <thead class="bg-light-surface-container-low border-b border-light-outline-variant">
          <tr>
            <th scope="col" class="px-gutter-lg py-gutter-md font-label text-label-sm text-light-on-surface-variant uppercase">Nama Kategori</th>
            <th scope="col" class="px-gutter-lg py-gutter-md font-label text-label-sm text-light-on-surface-variant uppercase">Slug</th>
            <th scope="col" class="px-gutter-lg py-gutter-md font-label text-label-sm text-light-on-surface-variant uppercase">Jumlah Artikel</th>
            <th scope="col" class="px-gutter-lg py-gutter-md font-label text-label-sm text-light-on-surface-variant uppercase">Status</th>
            <th scope="col" class="px-gutter-lg py-gutter-md font-label text-label-sm text-light-on-surface-variant uppercase text-right">Aksi</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-light-outline-variant">
          @foreach ($categories as $category)
            <tr class="hover:bg-light-surface-container-low/60">
              <td class="px-gutter-lg py-gutter-md font-title text-title-md">{{ $category->name }}</td>
              <td class="px-gutter-lg py-gutter-md font-mono text-mono-sm text-light-on-surface-variant">{{ $category->slug }}</td>
              <td class="px-gutter-lg py-gutter-md font-mono text-mono-sm tabular-nums">{{ $category->faqs_count }}</td>
              <td class="px-gutter-lg py-gutter-md">
                <span class="font-label text-label-sm px-gutter-sm py-gutter-xs rounded-full {{ $category->is_active ? 'bg-success-container text-on-success-container' : 'bg-light-surface-container text-light-on-surface-variant' }}">{{ $category->is_active ? 'aktif' : 'nonaktif' }}</span>
              </td>
              <td class="px-gutter-lg py-gutter-md text-right">
                <div class="inline-flex items-center gap-gutter-xs">
                  <button type="button" data-edit-category="{{ json_encode($category->only(['id', 'name', 'slug', 'description', 'icon', 'sort_order', 'is_active']), JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_TAG | JSON_HEX_AMP) }}" data-action="{{ route('admin.categories.update', $category) }}" class="px-gutter-sm py-gutter-xs rounded bg-light-primary text-light-on-primary font-label text-label-sm hover:bg-accent">Edit</button>
                  <form method="POST" action="{{ route('admin.categories.destroy', $category) }}" onsubmit="return confirm('Hapus kategori ini beserta semua FAQ di dalamnya?');">
                    @csrf @method('DELETE')
                    <button type="submit" class="px-gutter-sm py-gutter-xs rounded bg-light-error-container text-light-on-error-container font-label text-label-sm hover:bg-light-error hover:text-light-on-error">Hapus</button>
                  </form>
                </div>
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </div>
</section>

@include('admin.partials.faq-modals')
@include('admin.partials.category-modals')
@endsection
