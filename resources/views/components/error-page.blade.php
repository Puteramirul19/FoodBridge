@props(['title'])
<x-layouts.base :title="$title" class="grid min-h-screen place-items-center bg-mango-400 text-plum-900">
    <main id="main" class="max-w-lg px-6 py-16 text-center">
        <x-logo class="mx-auto h-20 [--color-mango-400:var(--color-chilli-600)]"/>
        <h1 class="mt-8 text-4xl">{{ $title }}</h1>
        <p class="mt-3 text-lg">{{ $slot }}</p>
        <a href="{{ url('/') }}" class="btn btn-primary mt-8">{{ __('errors.home') }}</a>
    </main>
</x-layouts.base>
