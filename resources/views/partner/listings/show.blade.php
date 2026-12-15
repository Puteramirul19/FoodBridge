<x-layouts.workspace :title="$listing->title">
    <x-page-header :title="$listing->title" :back="route('partner.listings.index')" :backLabel="__('app.nav.listings')">
        @can('change', $listing)
            <a href="{{ route('partner.listings.edit', $listing) }}" class="btn btn-quiet"><x-icon name="pencil"/> {{ __('app.edit') }}</a>
            <x-confirm :action="route('partner.listings.withdraw', $listing)" :label="__('partner.withdraw')" :title="__('partner.withdraw_title')" :yes="__('partner.withdraw')" danger>{{ $listing->portionsTaken() ? __('partner.withdraw_text_reserved') : __('partner.withdraw_text') }}</x-confirm>
        @else
            <a href="{{ route('partner.listings.create', ['from' => $listing->id]) }}" class="btn btn-primary">{{ __('partner.again') }}</a>
        @endcan
    </x-page-header>
    <div class="grid items-start gap-6 lg:grid-cols-[minmax(0,1fr)_minmax(0,1.3fr)]">
        <section class="card overflow-hidden">
            <x-food-art :listing="$listing" class="h-44"/>
            <div class="p-6">
                <x-badge :status="$listing->state()"/>
                <x-portions-bar :listing="$listing" class="mt-4"/>
                <dl class="mt-6 space-y-4">
                    <x-fact :label="__('food.window')" icon="clock"><x-pickup-window :listing="$listing"/></x-fact>
                    <x-fact :label="__('partner.max_per_person')" icon="user">{{ $listing->max_per_person }}</x-fact>
                    <x-fact :label="__('food.diet')" icon="circle-check">{{ $listing->diets->map->label()->join(', ') ?: __('food.diet_unknown') }}</x-fact>
                    <x-fact :label="__('food.allergens')" icon="triangle-alert">{{ $listing->allergens->map->label()->join(', ') ?: __('food.allergens_unknown') }}</x-fact>
                </dl>
            </div>
        </section>
        <section class="card overflow-hidden">
            <h2 class="border-b border-line px-6 py-4 text-xl">{{ __('partner.reservations') }}</h2>
            <ul class="divide-y divide-line">
                @forelse ($rescues as $rescue)
                    <li><a href="{{ route('partner.pickups.show', $rescue) }}" class="flex items-center justify-between gap-4 px-6 py-4 hover:bg-plum-50"><span class="min-w-0"><span class="block font-semibold">{{ $rescue->user->name }}</span><span class="block text-[15px] text-muted">{{ trans_choice('food.portions', $rescue->portions) }}, {{ $rescue->code }}</span></span><x-badge :status="$rescue->state()"/></a></li>
                @empty
                    <li><x-empty :title="__('partner.nobody')" icon="calendar-check">{{ __('partner.nobody_text') }}</x-empty></li>
                @endforelse
            </ul>
        </section>
    </div>
</x-layouts.workspace>
