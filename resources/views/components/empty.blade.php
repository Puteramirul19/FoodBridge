@props(['title', 'icon' => 'utensils'])
<div {{ $attributes->class('px-6 py-12 text-center') }}>
    <span class="mx-auto grid size-14 place-items-center rounded-full bg-mango-100 text-plum-800"><x-icon :name="$icon" class="size-7"/></span>
    <p class="mt-4 font-display text-xl font-semibold">{{ $title }}</p>
    <div class="mx-auto mt-1 max-w-md text-muted">{{ $slot }}</div>
</div>
