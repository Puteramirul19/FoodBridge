@props(['number'])
<a href="tel:+{{ $number }}" {{ $attributes->class('link whitespace-nowrap') }}>+{{ $number }}</a>
