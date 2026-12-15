@php
    $listing = $rescue->listing;
    $partner = $listing->partner;
    $state = $rescue->state();
    $active = $state === App\Enums\RescueStatus::Reserved;
@endphp
<x-layouts.public :title="$listing->title">
    <a href="{{ route('rescues.index') }}" class="mb-5 inline-flex items-center gap-1.5 py-1 font-semibold text-plum-700 hover:underline"><x-icon name="arrow-left" class="size-4"/> {{ __('app.nav.pickups') }}</a>
    <div class="grid items-start gap-8 lg:grid-cols-2">
        @if ($active)
            <x-ticket :code="$rescue->code" :title="$listing->title" :place="$partner->name.', '.$partner->area" :portions="$rescue->portions" class="[--notch:white]">
                <x-slot:when><x-pickup-window :listing="$listing"/></x-slot:when>
            </x-ticket>
        @else
            <div class="rounded-2xl border border-line p-6">
                <x-badge :status="$state"/>
                <h1 class="mt-3 text-3xl">{{ $listing->title }}</h1>
                <p class="mt-1 text-muted">{{ $partner->name }}, {{ $listing->pickup_from->translatedFormat('j M Y') }}, {{ trans_choice('food.portions', $rescue->portions) }}</p>
                <p class="mt-5">{{ __('rescues.state.'.$state->value) }}</p>
                <a href="{{ route('food.index') }}" class="btn btn-primary mt-5">{{ __('app.nav.find') }}</a>
            </div>
        @endif
        <div>
            <dl class="space-y-5">
                <x-fact :label="__('food.address')" icon="map-pin">{{ $partner->address }}<br><a class="link" target="_blank" rel="noopener" href="https://www.google.com/maps/search/?api=1&query={{ urlencode($partner->name.', '.$partner->address) }}">{{ __('food.map') }}</a></x-fact>
                <x-fact :label="__('rescues.call')" icon="phone"><x-phone-link :number="$partner->phone"/></x-fact>
                @if ($listing->instructions)<x-fact :label="__('food.instructions')" icon="file-text">{{ $listing->instructions }}</x-fact>@endif
                <x-fact :label="__('food.allergens')" icon="triangle-alert">{{ $listing->allergens->map->label()->join(', ') ?: __('food.allergens_unknown') }}</x-fact>
            </dl>
            @if ($active)
                <div class="mt-8 border-t border-line pt-6">
                    <p class="mb-3 text-muted">{{ __('rescues.cannot_come') }}</p>
                    <x-confirm :action="route('rescues.cancel', $rescue)" :label="__('rescues.cancel')" :title="__('rescues.cancel_title')" :yes="__('rescues.cancel')" :no="__('rescues.keep')" danger>{{ __('rescues.cancel_text') }}</x-confirm>
                </div>
            @endif
        </div>
    </div>
</x-layouts.public>
