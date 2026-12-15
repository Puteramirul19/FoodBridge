<x-layouts.workspace :title="__('app.nav.today')">
    <x-page-header :title="$partner->name" :lead="now()->translatedFormat('l, j F')">
        <a href="{{ route('partner.listings.create') }}" class="btn btn-primary"><x-icon name="plus"/> {{ __('partner.list_food') }}</a>
    </x-page-header>
    @unless ($partner->approved_at)
        <div class="mb-6 flex gap-3 rounded-xl border border-mango-500 bg-mango-100 p-5"><x-icon name="clock" class="mt-0.5"/><div><p class="font-semibold">{{ __('partner.pending_title') }}</p><p>{{ __('partner.pending_text') }}</p></div></div>
    @endunless
    <div class="grid items-start gap-6 lg:grid-cols-[minmax(0,1.35fr)_minmax(0,1fr)]">
        <div class="space-y-6">
            <x-code-form/>
            <section class="card overflow-hidden">
                <h2 class="border-b border-line px-6 py-4 text-xl">{{ __('partner.waiting') }} <span class="text-muted">({{ $waiting->count() }})</span></h2>
                <ul class="divide-y divide-line">
                    @forelse ($waiting as $rescue)
                        <li><a href="{{ route('partner.pickups.show', $rescue) }}" class="flex items-center justify-between gap-4 px-6 py-4 hover:bg-plum-50">
                            <span class="min-w-0"><span class="block font-semibold">{{ $rescue->user->name }}</span><span class="block text-[15px] text-muted">{{ trans_choice('food.portions', $rescue->portions) }}, {{ $rescue->listing->title }}</span>
                                <span class="block text-[15px] {{ $rescue->listing->pickup_until->isPast() ? 'font-semibold text-chilli-700' : '' }}"><x-pickup-window :listing="$rescue->listing"/></span></span>
                            <span class="font-display text-xl font-bold tracking-widest">{{ $rescue->code }}</span>
                        </a></li>
                    @empty
                        <li><x-empty :title="__('partner.nobody')" icon="calendar-check">{{ __('partner.nobody_text') }}</x-empty></li>
                    @endforelse
                </ul>
            </section>
        </div>
        <div class="space-y-6">
            <section class="card overflow-hidden">
                <h2 class="border-b border-line px-6 py-4 text-xl">{{ __('partner.live') }}</h2>
                <ul class="divide-y divide-line">
                    @forelse ($live as $listing)
                        <li><a href="{{ route('partner.listings.show', $listing) }}" class="block px-6 py-4 hover:bg-plum-50"><span class="block font-semibold">{{ $listing->title }}</span><span class="block text-[15px] text-muted"><x-pickup-window :listing="$listing"/></span><x-portions-bar :listing="$listing" class="mt-2"/></a></li>
                    @empty
                        <li><x-empty :title="__('partner.no_live')" icon="package">{{ __('partner.no_live_text') }}</x-empty></li>
                    @endforelse
                </ul>
            </section>
            <section class="card p-6"><h2 class="text-xl">{{ __('app.chart_title') }}</h2><p class="mb-5 text-muted">{{ trans_choice('food.shared', $portions) }}</p><x-month-chart :data="$trend"/></section>
        </div>
    </div>
</x-layouts.workspace>
