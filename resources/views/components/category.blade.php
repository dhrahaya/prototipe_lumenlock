@props(['value' => null, 'all' => false])
<select name="category" aria-label="Kategori" class="rounded border border-slate-300 bg-white px-3 py-2">
  @if ($all)<option value="">Semua kategori</option>@endif
  @foreach (['Alam', 'Kota', 'Potret'] as $c)<option @selected($value === $c)>{{ $c }}</option>@endforeach
</select>
