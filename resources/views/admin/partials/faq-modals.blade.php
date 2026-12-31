@php($categoryOptions = $allCategories ?? \App\Models\FaqCategory::orderBy('sort_order')->get())
<div data-modal id="modal-faq-create" hidden class="fixed inset-0 z-50 bg-light-primary/60 flex items-center justify-center p-gutter-md overflow-y-auto">
  <div class="bg-light-surface-container-lowest border border-light-outline-variant rounded-lg w-full max-w-2xl p-gutter-xl flex flex-col gap-gutter-md my-auto">
    <div class="flex items-center justify-between gap-gutter-md">
      <h2 class="font-headline text-headline-md text-light-on-surface">Tambah FAQ</h2>
      <button type="button" data-close-modal aria-label="Tutup" class="w-9 h-9 rounded bg-light-surface-container-low text-light-primary flex items-center justify-center"><span class="material-symbols-outlined">close</span></button>
    </div>
    <form method="POST" action="{{ route('admin.faqs.store') }}" class="flex flex-col gap-gutter-md">
      @csrf
      <label class="flex flex-col gap-gutter-xs">
        <span class="font-label text-label-sm text-light-on-surface-variant">Kategori</span>
        <select name="faq_category_id" required class="px-gutter-md py-gutter-sm rounded border border-light-outline-variant text-body-md focus:border-accent focus:ring-0">
          @foreach ($categoryOptions as $cat)
            <option value="{{ $cat->id }}" @selected(old('faq_category_id') == $cat->id)>{{ $cat->name }}</option>
          @endforeach
        </select>
      </label>
      <label class="flex flex-col gap-gutter-xs">
        <span class="font-label text-label-sm text-light-on-surface-variant">Pertanyaan</span>
        <input type="text" name="question" value="{{ old('question') }}" required maxlength="255" class="px-gutter-md py-gutter-sm rounded border border-light-outline-variant text-body-md focus:border-accent focus:ring-0">
      </label>
      <label class="flex flex-col gap-gutter-xs">
        <span class="font-label text-label-sm text-light-on-surface-variant">Jawaban</span>
        <textarea name="answer" rows="5" required class="px-gutter-md py-gutter-sm rounded border border-light-outline-variant text-body-md focus:border-accent focus:ring-0">{{ old('answer') }}</textarea>
      </label>
      <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
        <label class="flex flex-col gap-gutter-xs">
          <span class="font-label text-label-sm text-light-on-surface-variant">Status</span>
          <select name="status" class="px-gutter-md py-gutter-sm rounded border border-light-outline-variant text-body-md focus:border-accent focus:ring-0">
            <option value="published" @selected(old('status', 'published') === 'published')>published</option>
            <option value="draft" @selected(old('status') === 'draft')>draft</option>
          </select>
        </label>
        <label class="flex flex-col gap-gutter-xs">
          <span class="font-label text-label-sm text-light-on-surface-variant">Urutan</span>
          <input type="number" name="sort_order" value="{{ old('sort_order', 0) }}" min="0" class="px-gutter-md py-gutter-sm rounded border border-light-outline-variant text-body-md focus:border-accent focus:ring-0">
        </label>
      </div>
      <div class="flex items-center justify-end gap-gutter-sm pt-gutter-sm border-t border-light-outline-variant">
        <button type="button" data-close-modal class="px-gutter-lg py-gutter-sm rounded border border-light-outline-variant font-label text-label-lg text-light-on-surface">Batal</button>
        <button type="submit" class="px-gutter-lg py-gutter-sm rounded bg-accent text-on-accent font-label text-label-lg hover:bg-light-primary">Simpan FAQ</button>
      </div>
    </form>
  </div>
</div>

<div data-modal id="modal-faq-edit" hidden class="fixed inset-0 z-50 bg-light-primary/60 flex items-center justify-center p-gutter-md overflow-y-auto">
  <div class="bg-light-surface-container-lowest border border-light-outline-variant rounded-lg w-full max-w-2xl p-gutter-xl flex flex-col gap-gutter-md my-auto">
    <div class="flex items-center justify-between gap-gutter-md">
      <h2 class="font-headline text-headline-md text-light-on-surface">Edit FAQ</h2>
      <button type="button" data-close-modal aria-label="Tutup" class="w-9 h-9 rounded bg-light-surface-container-low text-light-primary flex items-center justify-center"><span class="material-symbols-outlined">close</span></button>
    </div>
    <form id="form-faq-edit" method="POST" action="#" class="flex flex-col gap-gutter-md">
      @csrf @method('PUT')
      <label class="flex flex-col gap-gutter-xs">
        <span class="font-label text-label-sm text-light-on-surface-variant">Kategori</span>
        <select name="faq_category_id" required class="px-gutter-md py-gutter-sm rounded border border-light-outline-variant text-body-md focus:border-accent focus:ring-0">
          @foreach ($categoryOptions as $cat)
            <option value="{{ $cat->id }}">{{ $cat->name }}</option>
          @endforeach
        </select>
      </label>
      <label class="flex flex-col gap-gutter-xs">
        <span class="font-label text-label-sm text-light-on-surface-variant">Pertanyaan</span>
        <input type="text" name="question" required maxlength="255" class="px-gutter-md py-gutter-sm rounded border border-light-outline-variant text-body-md focus:border-accent focus:ring-0">
      </label>
      <label class="flex flex-col gap-gutter-xs">
        <span class="font-label text-label-sm text-light-on-surface-variant">Jawaban</span>
        <textarea name="answer" rows="5" required class="px-gutter-md py-gutter-sm rounded border border-light-outline-variant text-body-md focus:border-accent focus:ring-0"></textarea>
      </label>
      <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
        <label class="flex flex-col gap-gutter-xs">
          <span class="font-label text-label-sm text-light-on-surface-variant">Status</span>
          <select name="status" class="px-gutter-md py-gutter-sm rounded border border-light-outline-variant text-body-md focus:border-accent focus:ring-0">
            <option value="published">published</option>
            <option value="draft">draft</option>
          </select>
        </label>
        <label class="flex flex-col gap-gutter-xs">
          <span class="font-label text-label-sm text-light-on-surface-variant">Urutan</span>
          <input type="number" name="sort_order" min="0" class="px-gutter-md py-gutter-sm rounded border border-light-outline-variant text-body-md focus:border-accent focus:ring-0">
        </label>
      </div>
      <div class="flex items-center justify-end gap-gutter-sm pt-gutter-sm border-t border-light-outline-variant">
        <button type="button" data-close-modal class="px-gutter-lg py-gutter-sm rounded border border-light-outline-variant font-label text-label-lg text-light-on-surface">Batal</button>
        <button type="submit" class="px-gutter-lg py-gutter-sm rounded bg-light-primary text-light-on-primary font-label text-label-lg hover:bg-accent">Simpan Perubahan</button>
      </div>
    </form>
  </div>
</div>
