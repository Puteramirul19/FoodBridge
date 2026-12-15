<x-layouts.workspace :title="__('app.nav.dashboard')">
    <x-page-header :title="__('admin.overview')"><a href="{{ route('admin.export') }}" class="btn btn-quiet"><x-icon name="download"/> {{ __('admin.export') }}</a></x-page-header>
    @if ($pending->isNotEmpty())
        <section class="mb-6 overflow-hidden rounded-xl border border-mango-500 bg-white">
            <h2 class="bg-mango-100 px-6 py-4 text-xl">{{ trans_choice('admin.pending', $pending->count()) }}</h2>
            <ul class="divide-y divide-line">
                @foreach ($pending as $partner)
                    <li class="flex flex-wrap items-center justify-between gap-4 px-6 py-5">
                        <div><p class="text-lg font-semibold">{{ $partner->name }}</p><p class="text-muted">{{ $partner->type->label() }}, {{ $partner->address }}</p><p class="text-[15px]">{{ $partner->user->name }}, {{ $partner->user->email }}, <x-phone-link :number="$partner->phone"/></p></div>
                        <x-confirm :action="route('admin.shops.approve', $partner)" :label="__('admin.approve')" icon="check" :title="__('admin.approve_title', ['name' => $partner->name])" :yes="__('admin.approve')" class="btn-primary">{{ __('admin.approve_text') }}</x-confirm>
                    </li>
                @endforeach
            </ul>
        </section>
    @endif
    <div class="grid grid-cols-2 gap-4 lg:grid-cols-4">
        <x-stat lead :label="__('home.portions')" :value="$portions"/>
        <x-stat :label="__('admin.listings_open')" :value="$available"/>
        <x-stat :label="__('home.shops')" :value="$shops" :href="route('admin.accounts.index', ['role' => 'partner'])"/>
        <x-stat :label="__('admin.rescuers')" :value="$rescuers" :href="route('admin.accounts.index', ['role' => 'rescuer'])"/>
    </div>
    <div class="mt-6 grid gap-6 lg:grid-cols-2">
        <section class="card p-6"><h2 class="mb-5 text-xl">{{ __('app.chart_title') }}</h2><x-month-chart :data="$trend"/></section>
        <section class="card p-6"><h2 class="mb-5 text-xl">{{ __('admin.top_shops') }}</h2>
            <ul class="space-y-4">
                @forelse ($topShops as $shop)
                    <li><div class="flex justify-between gap-4"><span>{{ $shop->name }}</span><span class="font-semibold">{{ number_format($shop->collected) }}</span></div><div class="mt-1 h-2.5 rounded bg-plum-100"><div class="h-full rounded bg-plum-500" style="width: {{ round($shop->collected / $topShops->max('collected') * 100, 1) }}%"></div></div></li>
                @empty
                    <li class="py-12 text-center text-muted">{{ __('app.chart_empty') }}</li>
                @endforelse
            </ul>
        </section>
    </div>
</x-layouts.workspace>
