@props(['label', 'value', 'href' => null, 'lead' => false])
@php $tag = $href ? 'a' : 'div'; @endphp
<{{ $tag }} @if ($href) href="{{ $href }}" @endif {{ $attributes->class([
    'block rounded-xl p-5 transition-colors',
    'bg-mango-400 text-plum-900' => $lead,
    'border border-line bg-white' => ! $lead,
    'hover:border-plum-500' => $href && ! $lead,
]) }}>
    <span class="block font-display text-4xl font-semibold">{{ number_format($value) }}</span>
    <span class="mt-1 block font-medium {{ $lead ? '' : 'text-muted' }}">{{ $label }}</span>
</{{ $tag }}>
