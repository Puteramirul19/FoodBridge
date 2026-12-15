{{-- For visitors and people collecting food. --}}
@props(['title' => null, 'bleed' => false])
@php
    $user = auth()->user();
    $rescuer = $user?->role === App\Enums\Role::Rescuer;
    $tabs = [['food.index', ['food.*', 'shops.*'], 'search', __('app.nav.find')], ['rescues.index', ['rescues.*'], 'clipboard-list', __('app.nav.pickups')], ['profile.edit', ['profile.*'], 'user', __('app.nav.profile')]];
@endphp
<x-layouts.base :title="$title" class="flex min-h-screen flex-col bg-white {{ $rescuer ? 'max-sm:pb-16' : '' }}">
    <header class="{{ $bleed ? 'bg-mango-400' : 'border-b border-line bg-white' }} text-plum-900">
        <div class="mx-auto flex max-w-6xl items-center gap-2 px-4 py-3 sm:gap-4 sm:px-8">
            <a href="{{ route('home') }}" class="mr-auto flex items-center gap-2.5 font-display text-xl font-semibold sm:text-2xl {{ $bleed ? '[--color-mango-400:var(--color-chilli-600)]' : '' }}"><x-logo/> FoodBridge</a>
            <nav aria-label="{{ __('app.nav.main') }}" class="flex items-center gap-1">
                <a href="{{ route('food.index') }}" class="btn px-3 max-sm:hidden {{ $bleed ? 'hover:bg-mango-300' : 'hover:bg-plum-50' }}">{{ __('app.nav.find') }}</a>
                @if ($rescuer)
                    <a href="{{ route('rescues.index') }}" class="btn px-3 max-sm:hidden {{ $bleed ? 'hover:bg-mango-300' : 'hover:bg-plum-50' }}">{{ __('app.nav.pickups') }}</a>
                    <a href="{{ route('profile.edit') }}" class="btn px-3 max-sm:hidden {{ $bleed ? 'hover:bg-mango-300' : 'hover:bg-plum-50' }}">{{ __('app.nav.profile') }}</a>
                @elseif ($user)
                    <a href="{{ route('dashboard') }}" class="btn btn-primary">{{ __('app.nav.dashboard') }}</a>
                @else
                    <a href="{{ route('register.shop') }}" class="btn px-3 max-md:hidden {{ $bleed ? 'hover:bg-mango-300' : 'hover:bg-plum-50' }}">{{ __('app.nav.for_shops') }}</a>
                @endif
                <x-locale-switch class="{{ $bleed ? 'hover:bg-mango-300' : 'hover:bg-plum-50' }}"/>
                @guest<a href="{{ route('login') }}" class="btn btn-primary">{{ __('app.nav.login') }}</a>@endguest
            </nav>
        </div>
    </header>

    @if ($bleed)
        {{ $slot }}
    @else
        <main id="main" class="mx-auto w-full max-w-6xl flex-1 px-4 py-8 sm:px-8 sm:py-10"><x-notices/>{{ $slot }}</main>
    @endif

    <footer class="mt-auto bg-plum-900 text-plum-100">
        <div class="mx-auto flex max-w-6xl flex-wrap items-center justify-between gap-6 px-4 py-8 sm:px-8">
            <p class="flex items-center gap-2.5 font-display text-xl font-semibold text-white"><x-logo/> FoodBridge</p>
            <nav aria-label="{{ __('app.nav.footer') }}" class="flex flex-wrap gap-x-6 gap-y-1 font-semibold">
                <a class="py-2 hover:underline" href="{{ route('food.index') }}">{{ __('app.nav.find') }}</a>
                @guest<a class="py-2 hover:underline" href="{{ route('register.shop') }}">{{ __('app.nav.for_shops') }}</a>@endguest
            </nav>
        </div>
    </footer>

    @if ($rescuer)
        <nav aria-label="{{ __('app.nav.main') }}" class="fixed inset-x-0 bottom-0 z-30 grid grid-cols-3 border-t border-line bg-white sm:hidden">
            @foreach ($tabs as [$route, $patterns, $icon, $label])
                @php $on = request()->routeIs(...$patterns); @endphp
                <a href="{{ route($route) }}" @if ($on) aria-current="page" @endif class="flex h-16 flex-col items-center justify-center gap-1 text-[13px] font-semibold {{ $on ? 'text-plum-800' : 'text-muted' }}">
                    <span class="rounded-full px-4 py-0.5 {{ $on ? 'bg-mango-300' : '' }}"><x-icon :name="$icon"/></span>{{ $label }}
                </a>
            @endforeach
        </nav>
    @endif
</x-layouts.base>
