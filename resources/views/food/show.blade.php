@php
    $partner = $listing->partner;
    $state = $listing->state();
    $max = min($listing->max_per_person, $listing->portions_left);
@endphp
<x-layouts.public :title="$listing->title">
    <a href="{{ route('food.index') }}" class="mb-5 inline-flex items-center gap-1.5 py-1 font-semibold text-plum-700 hover:underline"><x-icon name="arrow-left" class="size-4"/> {{ __('app.nav.find') }}</a>
    <div class="grid items-start gap-8 lg:grid-cols-[minmax(0,1.5fr)_minmax(0,1fr)]">
        <article>
            <x-food-art :listing="$listing" class="h-64 rounded-2xl sm:h-80"/>
            <h1 class="mt-6 text-3xl sm:text-4xl">{{ $listing->title }}</h1>
            <p class="mt-2 text-lg"><a href="{{ route('shops.show', $partner) }}" class="link">{{ $partner->name }}</a> <span class="text-muted">{{ $partner->type->label() }}, {{ $partner->area }}</span></p>
            @if ($listing->description)<p class="mt-5 max-w-2xl text-lg whitespace-pre-line">{{ $listing->description }}</p>@endif
            <dl class="mt-7 grid gap-5 sm:grid-cols-2">
                <x-fact :label="__('food.diet')" icon="circle-check">{{ $listing->diets->map->label()->join(', ') ?: __('food.diet_unknown') }}</x-fact>
                <x-fact :label="__('food.allergens')" icon="triangle-alert">{{ $listing->allergens->map->label()->join(', ') ?: __('food.allergens_unknown') }}</x-fact>
                <x-fact :label="__('food.address')" icon="map-pin">{{ $partner->address }}<br><a class="link" target="_blank" rel="noopener" href="https://www.google.com/maps/search/?api=1&query={{ urlencode($partner->name.', '.$partner->address) }}">{{ __('food.map') }}</a></x-fact>
                @if ($listing->instructions)<x-fact :label="__('food.instructions')" icon="file-text">{{ $listing->instructions }}</x-fact>@endif
            </dl>
        </article>
        <aside class="rounded-2xl border border-line bg-white p-6 lg:sticky lg:top-6">
            <p class="text-sm text-muted">{{ __('food.window') }}</p>
            <p class="font-display text-2xl font-semibold"><x-pickup-window :listing="$listing"/></p>
            @if ($mine)
                <p class="mt-5 font-semibold">{{ trans_choice('food.yours', $mine->portions) }}</p>
                <a href="{{ route('rescues.show', $mine) }}" class="btn btn-primary mt-3 w-full">{{ __('food.view_pickup') }}</a>
            @elseif ($state !== App\Enums\ListingState::Open)
                <p class="mt-4 rounded-lg bg-plum-50 p-4 font-semibold">{{ __('food.closed.'.$state->value) }}</p>
                <a href="{{ route('food.index') }}" class="btn btn-quiet mt-4 w-full">{{ __('food.other') }}</a>
            @else
                <p class="mt-4 font-semibold">{{ trans_choice('food.left', $listing->portions_left) }}</p>
                <div class="mt-2 h-2.5 overflow-hidden rounded-full bg-plum-100" aria-hidden="true"><div class="h-full rounded-full bg-plum-500" style="width: {{ $listing->portions_left / $listing->portions * 100 }}%"></div></div>
                @guest
                    <a href="{{ route('rescues.create', $listing) }}" class="btn btn-primary mt-6 w-full">{{ __('food.login_to_reserve') }}</a>
                @elseif (auth()->user()->role === App\Enums\Role::Rescuer)
                    <form method="POST" action="{{ route('rescues.store', $listing) }}" class="mt-6 space-y-4">
                        @csrf
                        <x-field name="portions" type="select" :label="__('food.how_many')" :hint="trans_choice('food.max', $listing->max_per_person)">@for ($i = 1; $i <= $max; $i++)<option @selected((int) old('portions', 1) === $i)>{{ $i }}</option>@endfor</x-field>
                        <button type="submit" class="btn btn-primary w-full">{{ __('food.reserve') }}</button>
                    </form>
                @endguest
                <p class="mt-4 text-sm text-muted">{{ __('food.free_note') }}</p>
            @endif
        </aside>
    </div>
</x-layouts.public>
