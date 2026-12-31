@php
    $showCategory = $showCategory ?? false;
    $itemClass = $itemClass ?? 'pb-faq-item';
    $categorySlug = $faq->category?->slug ?? 'all';
@endphp
<details id="{{ $faq->slug }}" class="{{ $itemClass }} group bg-light-surface-container-lowest border border-light-outline-variant rounded-md overflow-hidden" data-cat="{{ $categorySlug }}" @if (!empty($loop) && $loop->first) open @endif>
  <summary class="flex items-start justify-between gap-gutter-md p-gutter-lg cursor-pointer list-none hover:bg-light-surface-container-low transition-colors duration-state-change">
    <div class="flex flex-col gap-gutter-xs">
      @if ($showCategory)
        <span data-design-text-token="label-sm" class="font-label text-label-sm text-accent">{{ $faq->category?->name }}</span>
      @endif
      <span data-design-text-token="title-md" class="font-title text-title-md text-light-on-surface">{{ $faq->question }}</span>
    </div>
    <span class="material-symbols-outlined text-light-primary shrink-0 transition-transform duration-surface-enter group-open:rotate-180" aria-hidden="true">expand_more</span>
  </summary>
  <div class="px-gutter-lg pb-gutter-lg pt-gutter-sm border-t border-light-outline-variant flex flex-col gap-gutter-md">
    <p data-design-text-token="body-lg" class="font-body text-body-lg text-light-on-surface-variant max-w-prose whitespace-pre-line">{{ $faq->answer }}</p>
    <div class="flex flex-wrap items-center justify-between gap-gutter-sm pt-gutter-sm border-t border-light-surface-container">
      <span data-design-text-token="body-sm" class="font-body text-body-sm text-light-outline">Apakah artikel ini membantu?</span>
      <div class="flex items-center gap-gutter-sm">
        <button type="button" data-helpful-url="{{ route('faq.feedback', $faq) }}" data-vote="yes" class="helpful-btn inline-flex items-center gap-gutter-xs px-gutter-sm py-gutter-xs rounded border border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface hover:border-accent hover:text-accent">
          <span class="material-symbols-outlined text-body-sm" aria-hidden="true">thumb_up</span>
          <span data-design-text-token="label-sm" class="font-label text-label-sm helpful-label">Ya ({{ $faq->helpful_yes }})</span>
        </button>
        <button type="button" data-helpful-url="{{ route('faq.feedback', $faq) }}" data-vote="no" class="helpful-btn inline-flex items-center gap-gutter-xs px-gutter-sm py-gutter-xs rounded border border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface hover:border-light-error hover:text-light-error">
          <span class="material-symbols-outlined text-body-sm" aria-hidden="true">thumb_down</span>
          <span data-design-text-token="label-sm" class="font-label text-label-sm helpful-label">Tidak ({{ $faq->helpful_no }})</span>
        </button>
        <button type="button" data-copy-link="{{ route('help-center', ['kategori' => $categorySlug]) }}#{{ $faq->slug }}" aria-label="Salin tautan pertanyaan" title="Salin tautan pertanyaan" class="copy-link-btn inline-flex items-center justify-center px-gutter-sm py-gutter-xs rounded border border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface-variant hover:border-accent hover:text-accent">
          <span class="material-symbols-outlined text-body-sm" aria-hidden="true">link</span>
        </button>
      </div>
    </div>
  </div>
</details>
