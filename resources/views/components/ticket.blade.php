{{-- The pickup ticket shown at the counter. --}}
@props(['code', 'title', 'place', 'when', 'portions'])
<div {{ $attributes->class('relative overflow-hidden rounded-2xl bg-mango-400 text-plum-900') }}>
    <div class="p-6">
        <p class="font-medium">{{ $place }}</p>
        <h2 class="mt-1 text-2xl leading-tight">{{ $title }}</h2>
        <p class="mt-4 flex items-center gap-2 font-semibold"><x-icon name="clock"/> {{ $when }}</p>
    </div>
    <div class="relative border-t-2 border-dashed border-plum-900/40 before:absolute before:-top-3 before:-left-3 before:size-6 before:rounded-full before:bg-(--notch,var(--color-plum-50)) after:absolute after:-top-3 after:-right-3 after:size-6 after:rounded-full after:bg-(--notch,var(--color-plum-50))"></div>
    <div class="p-6 text-center">
        <p class="font-medium">{{ __('rescues.show_code') }}</p>
        <p class="mt-1 font-display text-5xl font-bold tracking-[0.12em]">{{ $code }}</p>
        <p class="mt-2 font-semibold">{{ trans_choice('food.portions', $portions) }}</p>
    </div>
</div>
