{{-- For shops and admins. --}}
@props(['title'])
@php
    $user = auth()->user();
    $admin = $user->role === App\Enums\Role::Admin;
    $links = $admin ? [
        [__('app.nav.dashboard'), 'layout-dashboard', 'admin.dashboard', 'admin.dashboard'],
        [__('app.nav.accounts'), 'users', 'admin.accounts.index', 'admin.accounts.*'],
    ] : [
        [__('app.nav.today'), 'layout-dashboard', 'partner.dashboard', ['partner.dashboard', 'partner.pickups.*']],
        [__('app.nav.listings'), 'package', 'partner.listings.index', 'partner.listings.*'],
        [__('app.nav.shop'), 'house', 'partner.shop.edit', 'partner.shop.*'],
    ];
@endphp
<x-layouts.base :title="$title" class="lg:grid lg:min-h-screen lg:grid-cols-[16.5rem_minmax(0,1fr)]">
    <div class="sticky top-0 z-30 flex items-center justify-between bg-plum-900 px-4 py-2.5 text-white lg:hidden">
        <a href="{{ route('dashboard') }}" class="flex items-center gap-2.5 font-display text-xl font-semibold"><x-logo class="h-8"/> FoodBridge</a>
        <button type="button" data-menu-toggle aria-expanded="false" aria-controls="menu" class="-mr-2 grid size-11 place-items-center" aria-label="{{ __('app.menu') }}"><x-icon name="menu" class="size-6"/></button>
    </div>
    <aside id="menu" data-menu class="hidden bg-plum-900 text-plum-100 data-open:fixed data-open:inset-0 data-open:z-40 data-open:flex data-open:flex-col lg:sticky lg:top-0 lg:flex lg:h-screen lg:flex-col">
        <div class="flex items-center justify-between px-5 pt-5 pb-7">
            <a href="{{ route('home') }}" class="flex items-center gap-2.5 font-display text-xl font-semibold text-white"><x-logo/> FoodBridge</a>
            <button type="button" data-menu-toggle aria-expanded="false" class="-mr-2 grid size-11 place-items-center lg:hidden" aria-label="{{ __('app.close') }}"><x-icon name="x" class="size-6"/></button>
        </div>
        <nav aria-label="{{ __('app.nav.main') }}" class="flex-1 space-y-1 overflow-y-auto px-3">
            @foreach ($links as [$label, $icon, $route, $pattern])
                @php $on = request()->routeIs($pattern); @endphp
                <a href="{{ route($route) }}" @if ($on) aria-current="page" @endif class="flex min-h-11 items-center gap-3 rounded-lg px-3 font-semibold {{ $on ? 'bg-mango-400 text-plum-900' : 'hover:bg-plum-800' }}"><x-icon :name="$icon"/> {{ $label }}</a>
            @endforeach
        </nav>
        <div class="border-t border-plum-700 p-3">
            <a href="{{ route('profile.edit') }}" class="flex items-center gap-3 rounded-lg px-3 py-2.5 hover:bg-plum-800">
                <span class="grid size-9 shrink-0 place-items-center rounded-full bg-plum-700 font-semibold text-white" aria-hidden="true">{{ Str::upper(Str::substr($user->name, 0, 1)) }}</span>
                <span class="min-w-0"><span class="block truncate font-semibold text-white">{{ $user->name }}</span><span class="block text-sm text-plum-200">{{ $user->role->label() }}</span></span>
            </a>
            <div class="flex items-center justify-between">
                <form method="POST" action="{{ route('logout') }}">@csrf<button type="submit" class="flex min-h-11 items-center gap-3 rounded-lg px-3 font-semibold hover:bg-plum-800"><x-icon name="log-out"/> {{ __('app.nav.logout') }}</button></form>
                <x-locale-switch class="hover:bg-plum-800"/>
            </div>
        </div>
    </aside>
    <main id="main" class="mx-auto w-full max-w-6xl px-4 py-7 sm:px-8 lg:py-10"><x-notices/>{{ $slot }}</main>
</x-layouts.base>
