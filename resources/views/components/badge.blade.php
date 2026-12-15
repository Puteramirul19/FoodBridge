@props(['status'])
@php
    $tone = match ($status->tone()) {
        'green' => 'bg-pandan-100 text-pandan-700',
        'amber' => 'bg-mango-100 text-[#6d4700]',
        'plum' => 'bg-plum-100 text-plum-700',
        'red' => 'bg-chilli-100 text-chilli-700',
        default => 'bg-[#ebe7ec] text-[#54485a]',
    };
@endphp
<span {{ $attributes->class(['inline-flex items-center rounded-full px-2.5 py-0.5 text-sm font-semibold whitespace-nowrap', $tone]) }}>{{ $status->label() }}</span>
