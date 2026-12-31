@extends('layouts.admin')

@section('title', 'Profil & Konten Portal — Admin UTN')

@section('content')
<header>
  <span class="font-label text-label-sm text-accent uppercase">Pengaturan Konten</span>
  <h1 class="font-headline text-headline-lg text-light-on-surface">Profil Institusi &amp; Konten Portal</h1>
</header>

<section class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-gutter-xl">
  <h2 class="font-headline text-headline-md text-light-on-surface mb-gutter-lg">Sambutan, Visi Misi &amp; Kontak</h2>
  <form method="POST" action="{{ route('admin.profile.update') }}" class="flex flex-col gap-gutter-md">
    @csrf @method('PUT')
    <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter-md">
      <label class="flex flex-col gap-gutter-xs"><span class="font-label text-label-sm text-light-on-surface-variant">Nama Institusi</span><input type="text" name="name" value="{{ old('name', $profile?->name) }}" required class="px-gutter-md py-gutter-sm rounded border border-light-outline-variant text-body-md focus:border-accent focus:ring-0"></label>
      <label class="flex flex-col gap-gutter-xs"><span class="font-label text-label-sm text-light-on-surface-variant">Tagline</span><input type="text" name="tagline" value="{{ old('tagline', $profile?->tagline) }}" required class="px-gutter-md py-gutter-sm rounded border border-light-outline-variant text-body-md focus:border-accent focus:ring-0"></label>
      <label class="flex flex-col gap-gutter-xs"><span class="font-label text-label-sm text-light-on-surface-variant">Nama Rektor</span><input type="text" name="rector_name" value="{{ old('rector_name', $profile?->rector_name) }}" required class="px-gutter-md py-gutter-sm rounded border border-light-outline-variant text-body-md focus:border-accent focus:ring-0"></label>
      <label class="flex flex-col gap-gutter-xs"><span class="font-label text-label-sm text-light-on-surface-variant">Jabatan Rektor</span><input type="text" name="rector_title" value="{{ old('rector_title', $profile?->rector_title) }}" required class="px-gutter-md py-gutter-sm rounded border border-light-outline-variant text-body-md focus:border-accent focus:ring-0"></label>
    </div>
    <label class="flex flex-col gap-gutter-xs"><span class="font-label text-label-sm text-light-on-surface-variant">Sambutan Pimpinan</span><textarea name="rector_quote" rows="3" required class="px-gutter-md py-gutter-sm rounded border border-light-outline-variant text-body-md focus:border-accent focus:ring-0">{{ old('rector_quote', $profile?->rector_quote) }}</textarea></label>
    <label class="flex flex-col gap-gutter-xs"><span class="font-label text-label-sm text-light-on-surface-variant">Judul Visi</span><input type="text" name="vision_title" value="{{ old('vision_title', $profile?->vision_title) }}" required class="px-gutter-md py-gutter-sm rounded border border-light-outline-variant text-body-md focus:border-accent focus:ring-0"></label>
    <label class="flex flex-col gap-gutter-xs"><span class="font-label text-label-sm text-light-on-surface-variant">Visi Universitas</span><textarea name="vision_text" rows="2" required class="px-gutter-md py-gutter-sm rounded border border-light-outline-variant text-body-md focus:border-accent focus:ring-0">{{ old('vision_text', $profile?->vision_text) }}</textarea></label>
    @php
        $oldMission = old('mission_items');
        $missionLines = $oldMission !== null
            ? (is_array($oldMission) ? implode("\n", $oldMission) : $oldMission)
            : implode("\n", $profile?->mission_items ?? []);
    @endphp
    <label class="flex flex-col gap-gutter-xs"><span class="font-label text-label-sm text-light-on-surface-variant">Misi Utama (satu misi per baris)</span><textarea name="mission_items[]" rows="4" required class="px-gutter-md py-gutter-sm rounded border border-light-outline-variant text-body-md focus:border-accent focus:ring-0">{{ $missionLines }}</textarea></label>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter-md">
      <label class="flex flex-col gap-gutter-xs"><span class="font-label text-label-sm text-light-on-surface-variant">Alamat</span><input type="text" name="address" value="{{ old('address', $profile?->address) }}" required class="px-gutter-md py-gutter-sm rounded border border-light-outline-variant text-body-md focus:border-accent focus:ring-0"></label>
      <label class="flex flex-col gap-gutter-xs"><span class="font-label text-label-sm text-light-on-surface-variant">Akreditasi</span><input type="text" name="accreditation" value="{{ old('accreditation', $profile?->accreditation) }}" required class="px-gutter-md py-gutter-sm rounded border border-light-outline-variant text-body-md focus:border-accent focus:ring-0"></label>
      <label class="flex flex-col gap-gutter-xs"><span class="font-label text-label-sm text-light-on-surface-variant">Surel</span><input type="email" name="email" value="{{ old('email', $profile?->email) }}" required class="px-gutter-md py-gutter-sm rounded border border-light-outline-variant text-body-md focus:border-accent focus:ring-0"></label>
      <label class="flex flex-col gap-gutter-xs"><span class="font-label text-label-sm text-light-on-surface-variant">Pusat Panggilan</span><input type="text" name="phone" value="{{ old('phone', $profile?->phone) }}" required class="px-gutter-md py-gutter-sm rounded border border-light-outline-variant text-body-md focus:border-accent focus:ring-0"></label>
      <label class="flex flex-col gap-gutter-xs"><span class="font-label text-label-sm text-light-on-surface-variant">WhatsApp Layanan</span><input type="text" name="whatsapp" value="{{ old('whatsapp', $profile?->whatsapp) }}" required class="px-gutter-md py-gutter-sm rounded border border-light-outline-variant text-body-md focus:border-accent focus:ring-0"></label>
      <label class="flex flex-col gap-gutter-xs"><span class="font-label text-label-sm text-light-on-surface-variant">Jam Senin – Jumat</span><input type="text" name="hours_weekday" value="{{ old('hours_weekday', $profile?->hours_weekday) }}" required class="px-gutter-md py-gutter-sm rounded border border-light-outline-variant text-body-md focus:border-accent focus:ring-0"></label>
      <label class="flex flex-col gap-gutter-xs"><span class="font-label text-label-sm text-light-on-surface-variant">Jam Sabtu</span><input type="text" name="hours_saturday" value="{{ old('hours_saturday', $profile?->hours_saturday) }}" required class="px-gutter-md py-gutter-sm rounded border border-light-outline-variant text-body-md focus:border-accent focus:ring-0"></label>
    </div>
    <div class="pt-gutter-sm border-t border-light-outline-variant">
      <button type="submit" class="px-gutter-lg py-gutter-sm rounded bg-accent text-on-accent hover:bg-light-primary font-label text-label-lg">Simpan Profil</button>
    </div>
  </form>
</section>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-gutter-lg">
  <section class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-gutter-lg flex flex-col gap-gutter-md">
    <div class="flex items-center justify-between gap-gutter-sm">
      <h2 class="font-headline text-headline-sm text-light-on-surface">Fasilitas ({{ $facilities->count() }})</h2>
      <button type="button" data-open-modal="modal-facility-create" class="px-gutter-sm py-gutter-xs rounded bg-light-primary text-light-on-primary font-label text-label-sm">Tambah</button>
    </div>
    <ul class="flex flex-col divide-y divide-light-outline-variant">
      @foreach ($facilities as $facility)
        <li class="py-gutter-sm flex items-start justify-between gap-gutter-sm">
          <div><span class="font-title text-title-md text-light-on-surface">{{ $facility->title }}</span><p class="font-body text-body-sm text-light-on-surface-variant">{{ $facility->description }}</p></div>
          <form method="POST" action="{{ route('admin.facilities.destroy', $facility) }}" onsubmit="return confirm('Hapus fasilitas ini?');">
            @csrf @method('DELETE')
            <button type="submit" class="px-gutter-sm py-gutter-xs rounded bg-light-error-container text-light-on-error-container font-label text-label-sm">Hapus</button>
          </form>
        </li>
      @endforeach
    </ul>
  </section>

  <section class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-gutter-lg flex flex-col gap-gutter-md">
    <div class="flex items-center justify-between gap-gutter-sm">
      <h2 class="font-headline text-headline-sm text-light-on-surface">Program Studi ({{ $programs->count() }})</h2>
      <button type="button" data-open-modal="modal-program-create" class="px-gutter-sm py-gutter-xs rounded bg-light-primary text-light-on-primary font-label text-label-sm">Tambah</button>
    </div>
    <ul class="flex flex-col divide-y divide-light-outline-variant max-h-96 overflow-y-auto">
      @foreach ($programs as $program)
        <li class="py-gutter-sm flex items-center justify-between gap-gutter-sm">
          <div><span class="font-title text-title-md text-light-on-surface">{{ $program->name }}</span><span class="font-mono text-mono-sm text-light-outline ml-gutter-xs">{{ $program->code }} · {{ $program->sks }}</span></div>
          <form method="POST" action="{{ route('admin.programs.destroy', $program) }}" onsubmit="return confirm('Hapus program studi ini?');">
            @csrf @method('DELETE')
            <button type="submit" class="px-gutter-sm py-gutter-xs rounded bg-light-error-container text-light-on-error-container font-label text-label-sm">Hapus</button>
          </form>
        </li>
      @endforeach
    </ul>
  </section>
</div>

<div data-modal id="modal-facility-create" hidden class="fixed inset-0 z-50 bg-light-primary/60 flex items-center justify-center p-gutter-md">
  <div class="bg-light-surface-container-lowest border border-light-outline-variant rounded-lg w-full max-w-lg p-gutter-xl flex flex-col gap-gutter-md">
    <div class="flex items-center justify-between"><h2 class="font-headline text-headline-md">Tambah Fasilitas</h2><button type="button" data-close-modal><span class="material-symbols-outlined">close</span></button></div>
    <form method="POST" action="{{ route('admin.facilities.store') }}" class="flex flex-col gap-gutter-md">
      @csrf
      <label class="flex flex-col gap-gutter-xs"><span class="font-label text-label-sm">Judul</span><input type="text" name="title" required class="px-gutter-md py-gutter-sm rounded border border-light-outline-variant"></label>
      <label class="flex flex-col gap-gutter-xs"><span class="font-label text-label-sm">Deskripsi</span><textarea name="description" rows="2" required class="px-gutter-md py-gutter-sm rounded border border-light-outline-variant"></textarea></label>
      <label class="flex flex-col gap-gutter-xs"><span class="font-label text-label-sm">Ikon Material</span><input type="text" name="icon" value="devices" required class="px-gutter-md py-gutter-sm rounded border border-light-outline-variant"></label>
      <div class="flex justify-end gap-gutter-sm"><button type="button" data-close-modal class="px-gutter-md py-gutter-sm rounded border border-light-outline-variant">Batal</button><button type="submit" class="px-gutter-md py-gutter-sm rounded bg-accent text-on-accent font-label text-label-lg">Simpan</button></div>
    </form>
  </div>
</div>

<div data-modal id="modal-program-create" hidden class="fixed inset-0 z-50 bg-light-primary/60 flex items-center justify-center p-gutter-md overflow-y-auto">
  <div class="bg-light-surface-container-lowest border border-light-outline-variant rounded-lg w-full max-w-xl p-gutter-xl flex flex-col gap-gutter-md my-auto">
    <div class="flex items-center justify-between"><h2 class="font-headline text-headline-md">Tambah Program Studi</h2><button type="button" data-close-modal><span class="material-symbols-outlined">close</span></button></div>
    <form method="POST" action="{{ route('admin.programs.store') }}" class="flex flex-col gap-gutter-md">
      @csrf
      <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
        <label class="flex flex-col gap-gutter-xs"><span class="font-label text-label-sm">Kode</span><input type="text" name="code" required maxlength="20" class="px-gutter-md py-gutter-sm rounded border border-light-outline-variant"></label>
        <label class="flex flex-col gap-gutter-xs"><span class="font-label text-label-sm">Nama</span><input type="text" name="name" required class="px-gutter-md py-gutter-sm rounded border border-light-outline-variant"></label>
        <label class="flex flex-col gap-gutter-xs"><span class="font-label text-label-sm">Jenjang</span><input type="text" name="degree" value="S1" required class="px-gutter-md py-gutter-sm rounded border border-light-outline-variant"></label>
        <label class="flex flex-col gap-gutter-xs"><span class="font-label text-label-sm">Akreditasi</span><input type="text" name="accreditation" value="S1 Baik" required class="px-gutter-md py-gutter-sm rounded border border-light-outline-variant"></label>
        <label class="flex flex-col gap-gutter-xs"><span class="font-label text-label-sm">SKS</span><input type="text" name="sks" value="144 SKS" required class="px-gutter-md py-gutter-sm rounded border border-light-outline-variant"></label>
      </div>
      <label class="flex flex-col gap-gutter-xs"><span class="font-label text-label-sm">Deskripsi</span><textarea name="description" rows="2" required class="px-gutter-md py-gutter-sm rounded border border-light-outline-variant"></textarea></label>
      <label class="flex flex-col gap-gutter-xs"><span class="font-label text-label-sm">Kurikulum</span><textarea name="curriculum" rows="3" class="px-gutter-md py-gutter-sm rounded border border-light-outline-variant"></textarea></label>
      <div class="flex justify-end gap-gutter-sm"><button type="button" data-close-modal class="px-gutter-md py-gutter-sm rounded border border-light-outline-variant">Batal</button><button type="submit" class="px-gutter-md py-gutter-sm rounded bg-accent text-on-accent font-label text-label-lg">Simpan</button></div>
    </form>
  </div>
</div>
@endsection
