@props(['photo'])
<article class="bg-white border border-slate-200 rounded-lg overflow-hidden">
  <img src="/previews/{{ $photo->file }}.jpg" alt="{{ $photo->title }}" class="w-full aspect-[3/2] object-cover">
  <div class="p-3 space-y-2">
    <h3 class="font-bold">{{ $photo->title }}</h3>
    <p class="text-sm text-slate-600">{{ $photo->category }}, oleh {{ $photo->seller->name }}</p>
    <p class="font-semibold">Rp {{ number_format($photo->price, 0, ',', '.') }}</p>
    <p class="text-xs break-all {{ $photo->verified() ? 'text-emerald-700' : 'text-rose-700' }}">Tanda tangan {{ $photo->verified() ? 'valid' : 'TIDAK valid' }}. SHA-256 {{ substr($photo->sha256, 0, 16) }}</p>
    {{ $slot }}
  </div>
</article>
