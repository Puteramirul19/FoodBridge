{{-- The listing's photo, or a drawing of its type of food. --}}
@props(['listing'])
@php
    $category = $listing->category;
    $field = ['produce' => '#cfe6b4', 'bakery' => '#ffdf94', 'meals' => '#ffc7b5', 'pantry' => '#b9dfe8', 'dairy' => '#d8d5f6'][$category->value] ?? '#f2cfe0';
@endphp
@if ($listing->photoUrl())
    <img src="{{ $listing->photoUrl() }}" alt="" loading="lazy" {{ $attributes->class('block w-full object-cover') }}>
@else
    <svg {{ $attributes->class('block w-full') }} viewBox="0 0 160 90" preserveAspectRatio="xMidYMid slice" aria-hidden="true">
        <rect width="160" height="90" fill="{{ $field }}"/>
        <x-food-shape :category="$category"/>
    </svg>
@endif
