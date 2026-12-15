<x-layouts.public :title="$partner->name">
    <div class="rounded-2xl bg-plum-800 p-6 text-white sm:p-10">
        <p class="text-plum-100">{{ $partner->type->label() }}, {{ $partner->area }}</p>
        <h1 class="mt-1 text-4xl">{{ $partner->name }}</h1>
        @if ($partner->about)<p class="mt-4 max-w-2xl text-lg text-plum-100">{{ $partner->about }}</p>@endif
        <p class="mt-5 flex items-center gap-2"><x-icon name="map-pin" class="text-mango-400"/> {{ $partner->address }}</p>
        @if ($portions)<p class="mt-2 flex items-center gap-2"><x-icon name="hand-heart" class="text-mango-400"/> {{ trans_choice('food.shared', $portions) }}</p>@endif
    </div>
    <h2 class="mt-10 mb-5 text-2xl">{{ __('home.now') }}</h2>
    @if ($listings->isEmpty())
        <x-empty :title="__('food.none')" class="rounded-2xl border border-line">{{ __('food.none_text') }}</x-empty>
    @else
        <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">@foreach ($listings as $listing)<x-listing-card :listing="$listing" heading="h3"/>@endforeach</div>
    @endif
</x-layouts.public>
