@props(['label', 'name', 'type' => 'text', 'value' => null])
<label class="block text-sm font-medium">{{ $label }}
  <input name="{{ $name }}" type="{{ $type }}" value="{{ $value }}" required {{ $attributes->class('mt-1 w-full rounded border border-slate-300 bg-white px-3 py-2') }}>
</label>
