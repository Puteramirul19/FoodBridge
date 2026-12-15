@props(['title', 'lead' => null, 'wide' => false])
<x-layouts.base :title="$title" class="grid min-h-screen bg-white lg:grid-cols-[minmax(0,1fr)_minmax(0,1.2fr)]">
    <div class="relative hidden bg-mango-400 lg:block"><div class="sticky top-0 h-screen overflow-hidden">
        <a href="{{ route('home') }}" class="absolute top-8 left-10 z-10 flex items-center gap-2.5 font-display text-2xl font-semibold text-plum-900 [--color-mango-400:var(--color-chilli-600)]"><x-logo/> FoodBridge</a>
        <x-bridge-scene class="absolute inset-x-0 bottom-0 h-2/3 w-full" view="250 20 560 400"/>
    </div></div>
    <main id="main" class="flex flex-col justify-center px-5 py-8 sm:px-12">
        <div class="mx-auto w-full {{ $wide ? 'max-w-xl' : 'max-w-md' }}">
            <div class="mb-8 flex items-center justify-between lg:justify-end"><a href="{{ route('home') }}" class="flex items-center gap-2.5 font-display text-xl font-semibold text-plum-900 lg:hidden"><x-logo/> FoodBridge</a><x-locale-switch class="hover:bg-plum-50"/></div>
            <h1 class="text-3xl">{{ $title }}</h1>
            @if ($lead)<p class="mt-2 text-muted">{{ $lead }}</p>@endif
            <div class="mt-7"><x-notices/>{{ $slot }}</div>
        </div>
    </main>
</x-layouts.base>
