<div data-modal id="modal-category-create" hidden class="fixed inset-0 z-50 bg-light-primary/60 flex items-center justify-center p-gutter-md overflow-y-auto">
  <div class="bg-light-surface-container-lowest border border-light-outline-variant rounded-lg w-full max-w-xl p-gutter-xl flex flex-col gap-gutter-md my-auto">
    <div class="flex items-center justify-between gap-gutter-md">
      <h2 class="font-headline text-headline-md text-light-on-surface">Tambah Kategori</h2>
      <button type="button" data-close-modal aria-label="Tutup" class="w-9 h-9 rounded bg-light-surface-container-low text-light-primary flex items-center justify-center"><span class="material-symbols-outlined">close</span></button>
    </div>
    <form method="POST" action="{{ route('admin.categories.store') }}" class="flex flex-col gap-gutter-md">
      @csrf
      <label class="flex flex-col gap-gutter-xs">
        <span class="font-label text-label-sm text-light-on-surface-variant">Nama Kategori</span>
        <input type="text" name="name" value="{{ old('name') }}" required maxlength="255" class="px-gutter-md py-gutter-sm rounded border border-light-outline-variant text-body-md focus:border-accent focus:ring-0">
      </label>
      <label class="flex flex-col gap-gutter-xs">
        <span class="font-label text-label-sm text-light-on-surface-variant">Slug (opsional, otomatis dari nama)</span>
        <input type="text" name="slug" value="{{ old('slug') }}" maxlength="255" class="px-gutter-md py-gutter-sm rounded border border-light-outline-variant text-body-md focus:border-accent focus:ring-0">
      </label>
      <label class="flex flex-col gap-gutter-xs">
        <span class="font-label text-label-sm text-light-on-surface-variant">Deskripsi</span>
        <textarea name="description" rows="2" class="px-gutter-md py-gutter-sm rounded border border-light-outline-variant text-body-md focus:border-accent focus:ring-0">{{ old('description') }}</textarea>
      </label>
      <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
        <label class="flex flex-col gap-gutter-xs">
          <span class="font-label text-label-sm text-light-on-surface-variant">Ikon Material</span>
          <input type="text" name="icon" value="{{ old('icon', 'folder_open') }}" class="px-gutter-md py-gutter-sm rounded border border-light-outline-variant text-body-md focus:border-accent focus:ring-0">
        </label>
        <label class="flex flex-col gap-gutter-xs">
          <span class="font-label text-label-sm text-light-on-surface-variant">Urutan</span>
          <input type="number" name="sort_order" value="{{ old('sort_order', 0) }}" min="0" class="px-gutter-md py-gutter-sm rounded border border-light-outline-variant text-body-md focus:border-accent focus:ring-0">
        </label>
      </div>
      <label class="flex items-center gap-gutter-sm font-body text-body-md text-light-on-surface-variant">
        <input type="checkbox" name="is_active" value="1" checked class="rounded border-light-outline-variant text-accent focus:ring-accent"> Kategori aktif
      </label>
      <div class="flex items-center justify-end gap-gutter-sm pt-gutter-sm border-t border-light-outline-variant">
        <button type="button" data-close-modal class="px-gutter-lg py-gutter-sm rounded border border-light-outline-variant font-label text-label-lg text-light-on-surface">Batal</button>
        <button type="submit" class="px-gutter-lg py-gutter-sm rounded bg-accent text-on-accent font-label text-label-lg hover:bg-light-primary">Simpan Kategori</button>
      </div>
    </form>
  </div>
</div>

<div data-modal id="modal-category-edit" hidden class="fixed inset-0 z-50 bg-light-primary/60 flex items-center justify-center p-gutter-md overflow-y-auto">
  <div class="bg-light-surface-container-lowest border border-light-outline-variant rounded-lg w-full max-w-xl p-gutter-xl flex flex-col gap-gutter-md my-auto">
    <div class="flex items-center justify-between gap-gutter-md">
      <h2 class="font-headline text-headline-md text-light-on-surface">Edit Kategori</h2>
      <button type="button" data-close-modal aria-label="Tutup" class="w-9 h-9 rounded bg-light-surface-container-low text-light-primary flex items-center justify-center"><span class="material-symbols-outlined">close</span></button>
    </div>
    <form id="form-category-edit" method="POST" action="#" class="flex flex-col gap-gutter-md">
      @csrf @method('PUT')
      <label class="flex flex-col gap-gutter-xs">
        <span class="font-label text-label-sm text-light-on-surface-variant">Nama Kategori</span>
        <input type="text" name="name" required maxlength="255" class="px-gutter-md py-gutter-sm rounded border border-light-outline-variant text-body-md focus:border-accent focus:ring-0">
      </label>
      <label class="flex flex-col gap-gutter-xs">
        <span class="font-label text-label-sm text-light-on-surface-variant">Slug</span>
        <input type="text" name="slug" maxlength="255" class="px-gutter-md py-gutter-sm rounded border border-light-outline-variant text-body-md focus:border-accent focus:ring-0">
      </label>
      <label class="flex flex-col gap-gutter-xs">
        <span class="font-label text-label-sm text-light-on-surface-variant">Deskripsi</span>
        <textarea name="description" rows="2" class="px-gutter-md py-gutter-sm rounded border border-light-outline-variant text-body-md focus:border-accent focus:ring-0"></textarea>
      </label>
      <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
        <label class="flex flex-col gap-gutter-xs">
          <span class="font-label text-label-sm text-light-on-surface-variant">Ikon Material</span>
          <input type="text" name="icon" class="px-gutter-md py-gutter-sm rounded border border-light-outline-variant text-body-md focus:border-accent focus:ring-0">
        </label>
        <label class="flex flex-col gap-gutter-xs">
          <span class="font-label text-label-sm text-light-on-surface-variant">Urutan</span>
          <input type="number" name="sort_order" min="0" class="px-gutter-md py-gutter-sm rounded border border-light-outline-variant text-body-md focus:border-accent focus:ring-0">
        </label>
      </div>
      <label class="flex items-center gap-gutter-sm font-body text-body-md text-light-on-surface-variant">
        <input type="checkbox" name="is_active" value="1" class="rounded border-light-outline-variant text-accent focus:ring-accent"> Kategori aktif
      </label>
      <div class="flex items-center justify-end gap-gutter-sm pt-gutter-sm border-t border-light-outline-variant">
        <button type="button" data-close-modal class="px-gutter-lg py-gutter-sm rounded border border-light-outline-variant font-label text-label-lg text-light-on-surface">Batal</button>
        <button type="submit" class="px-gutter-lg py-gutter-sm rounded bg-light-primary text-light-on-primary font-label text-label-lg hover:bg-accent">Simpan Perubahan</button>
      </div>
    </form>
  </div>
</div>
