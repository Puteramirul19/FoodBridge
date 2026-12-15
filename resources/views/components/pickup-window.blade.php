{{-- "Today, 6:00 PM – 8:00 PM" --}}
@props(['listing'])
@php
    $from = $listing->pickup_from;
    $day = match (true) {
        $from->isToday() => __('app.today'),
        $from->isTomorrow() => __('app.tomorrow'),
        $from->isYesterday() => __('app.yesterday'),
        default => $from->translatedFormat('D, j M'),
    };
@endphp
<span {{ $attributes }}>{{ $day }}, {{ $from->format('g:i') }}{{ $from->format('A') === $listing->pickup_until->format('A') ? '' : $from->format(' A') }}–{{ $listing->pickup_until->format('g:i A') }}</span>
