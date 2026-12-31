@php($profile = $profile ?? \App\Models\InstitutionProfile::first())
<footer class="bg-light-primary text-light-on-primary py-section-sm border-t border-light-outline-variant">
  <div class="max-w-7xl mx-auto px-page-margin lg:px-gutter-lg grid grid-cols-1 md:grid-cols-3 gap-gutter-xl">
    <div class="flex flex-col gap-gutter-sm">
      <span data-design-text-token="headline-sm" class="font-headline text-headline-sm text-light-on-primary">{{ $profile?->name ?? 'Universitas Terbuka Nusantara' }}</span>
      <p data-design-text-token="body-sm" class="font-body text-body-sm text-light-primary-container">{{ $profile?->address }}</p>
      <p data-design-text-token="body-sm" class="font-body text-body-sm text-light-primary-container">{{ $profile?->accreditation }}</p>
    </div>
    <div class="flex flex-col gap-gutter-xs">
      <span data-design-text-token="label-lg" class="font-label text-label-lg text-light-on-primary mb-gutter-xs">Kontak &amp; Layanan</span>
      <span data-design-text-token="body-sm" class="font-body text-body-sm text-light-primary-container">Surel: {{ $profile?->email }}</span>
      <span data-design-text-token="body-sm" class="font-body text-body-sm text-light-primary-container">Pusat Panggilan: {{ $profile?->phone }}</span>
      <span data-design-text-token="body-sm" class="font-body text-body-sm text-light-primary-container">WhatsApp Layanan: {{ $profile?->whatsapp }}</span>
    </div>
    <div class="flex flex-col gap-gutter-xs">
      <span data-design-text-token="label-lg" class="font-label text-label-lg text-light-on-primary mb-gutter-xs">Jam Operasional Bantuan</span>
      <span data-design-text-token="body-sm" class="font-body text-body-sm text-light-primary-container">{{ $profile?->hours_weekday }}</span>
      <span data-design-text-token="body-sm" class="font-body text-body-sm text-light-primary-container">{{ $profile?->hours_saturday }}</span>
      <span data-design-text-token="body-sm" class="font-body text-body-sm text-accent-container">Portal LMS &amp; FAQ Daring: Aktif 24 Jam</span>
    </div>
  </div>
</footer>
