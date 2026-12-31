<div data-modal id="modal-news-create" hidden class="fixed inset-0 z-50 bg-light-primary/60 flex items-center justify-center p-gutter-md overflow-y-auto">
  <div class="bg-light-surface-container-lowest border border-light-outline-variant rounded-lg w-full max-w-2xl p-gutter-xl flex flex-col gap-gutter-md my-auto">
    <div class="flex items-center justify-between gap-gutter-md">
      <h2 class="font-headline text-headline-md text-light-on-surface">Tambah Berita / Pengumuman</h2>
      <button type="button" data-close-modal aria-label="Tutup" class="w-9 h-9 rounded bg-light-surface-container-low text-light-primary flex items-center justify-center"><span class="material-symbols-outlined">close</span></button>
    </div>
    <form method="POST" action="{{ route('admin.news.store') }}" class="flex flex-col gap-gutter-md">
      @csrf
      <label class="flex flex-col gap-gutter-xs"><span class="font-label text-label-sm text-light-on-surface-variant">Judul</span><input type="text" name="title" value="{{ old('title') }}" required maxlength="255" class="px-gutter-md py-gutter-sm rounded border border-light-outline-variant text-body-md focus:border-accent focus:ring-0"></label>
      <label class="flex flex-col gap-gutter-xs"><span class="font-label text-label-sm text-light-on-surface-variant">Kategori</span><input type="text" name="category" value="{{ old('category', 'Pengumuman Akademik') }}" required maxlength="100" class="px-gutter-md py-gutter-sm rounded border border-light-outline-variant text-body-md focus:border-accent focus:ring-0"></label>
      <label class="flex flex-col gap-gutter-xs"><span class="font-label text-label-sm text-light-on-surface-variant">Ringkasan</span><textarea name="excerpt" rows="2" required class="px-gutter-md py-gutter-sm rounded border border-light-outline-variant text-body-md focus:border-accent focus:ring-0">{{ old('excerpt') }}</textarea></label>
      <label class="flex flex-col gap-gutter-xs"><span class="font-label text-label-sm text-light-on-surface-variant">Isi Berita</span><textarea name="body" rows="6" required class="px-gutter-md py-gutter-sm rounded border border-light-outline-variant text-body-md focus:border-accent focus:ring-0">{{ old('body') }}</textarea></label>
      <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
        <label class="flex flex-col gap-gutter-xs"><span class="font-label text-label-sm text-light-on-surface-variant">Gambar (path di public)</span><input type="text" name="image" value="{{ old('image') }}" placeholder="images/news_wisuda.jpg" class="px-gutter-md py-gutter-sm rounded border border-light-outline-variant text-body-md focus:border-accent focus:ring-0"></label>
        <label class="flex flex-col gap-gutter-xs"><span class="font-label text-label-sm text-light-on-surface-variant">Tanggal Terbit</span><input type="datetime-local" name="published_at" value="{{ old('published_at') }}" class="px-gutter-md py-gutter-sm rounded border border-light-outline-variant text-body-md focus:border-accent focus:ring-0"></label>
      </div>
      <div class="flex flex-wrap gap-gutter-lg font-body text-body-md text-light-on-surface-variant">
        <label class="flex items-center gap-gutter-sm"><input type="checkbox" name="is_published" value="1" checked class="rounded border-light-outline-variant text-accent focus:ring-accent"> Terbitkan</label>
        <label class="flex items-center gap-gutter-sm"><input type="checkbox" name="is_featured" value="1" class="rounded border-light-outline-variant text-accent focus:ring-accent"> Jadikan Berita Utama</label>
      </div>
      <div class="flex items-center justify-end gap-gutter-sm pt-gutter-sm border-t border-light-outline-variant">
        <button type="button" data-close-modal class="px-gutter-lg py-gutter-sm rounded border border-light-outline-variant font-label text-label-lg text-light-on-surface">Batal</button>
        <button type="submit" class="px-gutter-lg py-gutter-sm rounded bg-accent text-on-accent font-label text-label-lg hover:bg-light-primary">Simpan Berita</button>
      </div>
    </form>
  </div>
</div>

<div data-modal id="modal-news-edit" hidden class="fixed inset-0 z-50 bg-light-primary/60 flex items-center justify-center p-gutter-md overflow-y-auto">
  <div class="bg-light-surface-container-lowest border border-light-outline-variant rounded-lg w-full max-w-2xl p-gutter-xl flex flex-col gap-gutter-md my-auto">
    <div class="flex items-center justify-between gap-gutter-md">
      <h2 class="font-headline text-headline-md text-light-on-surface">Edit Berita / Pengumuman</h2>
      <button type="button" data-close-modal aria-label="Tutup" class="w-9 h-9 rounded bg-light-surface-container-low text-light-primary flex items-center justify-center"><span class="material-symbols-outlined">close</span></button>
    </div>
    <form id="form-news-edit" method="POST" action="#" class="flex flex-col gap-gutter-md">
      @csrf @method('PUT')
      <label class="flex flex-col gap-gutter-xs"><span class="font-label text-label-sm text-light-on-surface-variant">Judul</span><input type="text" name="title" required maxlength="255" class="px-gutter-md py-gutter-sm rounded border border-light-outline-variant text-body-md focus:border-accent focus:ring-0"></label>
      <label class="flex flex-col gap-gutter-xs"><span class="font-label text-label-sm text-light-on-surface-variant">Kategori</span><input type="text" name="category" required maxlength="100" class="px-gutter-md py-gutter-sm rounded border border-light-outline-variant text-body-md focus:border-accent focus:ring-0"></label>
      <label class="flex flex-col gap-gutter-xs"><span class="font-label text-label-sm text-light-on-surface-variant">Ringkasan</span><textarea name="excerpt" rows="2" required class="px-gutter-md py-gutter-sm rounded border border-light-outline-variant text-body-md focus:border-accent focus:ring-0"></textarea></label>
      <label class="flex flex-col gap-gutter-xs"><span class="font-label text-label-sm text-light-on-surface-variant">Isi Berita</span><textarea name="body" rows="6" required class="px-gutter-md py-gutter-sm rounded border border-light-outline-variant text-body-md focus:border-accent focus:ring-0"></textarea></label>
      <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
        <label class="flex flex-col gap-gutter-xs"><span class="font-label text-label-sm text-light-on-surface-variant">Gambar (path di public)</span><input type="text" name="image" class="px-gutter-md py-gutter-sm rounded border border-light-outline-variant text-body-md focus:border-accent focus:ring-0"></label>
        <label class="flex flex-col gap-gutter-xs"><span class="font-label text-label-sm text-light-on-surface-variant">Tanggal Terbit</span><input type="datetime-local" name="published_at" class="px-gutter-md py-gutter-sm rounded border border-light-outline-variant text-body-md focus:border-accent focus:ring-0"></label>
      </div>
      <div class="flex flex-wrap gap-gutter-lg font-body text-body-md text-light-on-surface-variant">
        <label class="flex items-center gap-gutter-sm"><input type="checkbox" name="is_published" value="1" class="rounded border-light-outline-variant text-accent focus:ring-accent"> Terbitkan</label>
        <label class="flex items-center gap-gutter-sm"><input type="checkbox" name="is_featured" value="1" class="rounded border-light-outline-variant text-accent focus:ring-accent"> Jadikan Berita Utama</label>
      </div>
      <div class="flex items-center justify-end gap-gutter-sm pt-gutter-sm border-t border-light-outline-variant">
        <button type="button" data-close-modal class="px-gutter-lg py-gutter-sm rounded border border-light-outline-variant font-label text-label-lg text-light-on-surface">Batal</button>
        <button type="submit" class="px-gutter-lg py-gutter-sm rounded bg-light-primary text-light-on-primary font-label text-label-lg hover:bg-accent">Simpan Perubahan</button>
      </div>
    </form>
  </div>
</div>
