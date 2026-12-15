<x-layouts.public bleed>
    <main id="main">
        <div class="overflow-hidden bg-mango-400 text-plum-900">
            <div class="mx-auto max-w-6xl px-4 pt-8 sm:px-8 sm:pt-8">
                <h1 class="max-w-3xl text-[2.6rem] leading-[1.05] sm:text-6xl">{{ __('home.title') }}</h1>
                <p class="mt-5 max-w-xl text-lg sm:text-xl">{{ __('home.lead') }}</p>
                <div class="mt-8 flex flex-wrap gap-3">
                    <a href="{{ route('food.index') }}" class="btn btn-primary min-h-12 px-6 text-lg">{{ __('app.nav.find') }}</a>
                    @guest<a href="{{ route('register.shop') }}" class="btn min-h-12 bg-white px-6 text-lg hover:bg-mango-100">{{ __('home.give') }}</a>@endguest
                </div>
            </div>
            <x-bridge-scene class="mt-6 block h-56 w-full sm:mt-2 sm:h-auto" view="0 48 1200 372"/>
        </div>

        <section aria-labelledby="now" class="mx-auto max-w-6xl px-4 py-16 sm:px-8 sm:py-20">
            <div class="flex flex-wrap items-end justify-between gap-4"><h2 id="now" class="text-3xl sm:text-4xl">{{ __('home.now') }}</h2>@if ($listings->isNotEmpty())<a href="{{ route('food.index') }}" class="link">{{ __('app.see_all') }}</a>@endif</div>
            @if ($listings->isEmpty())
                <x-empty :title="__('food.none')" class="mt-8 rounded-2xl border border-line">{{ __('food.none_text') }}</x-empty>
            @else
                <div class="mt-8 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">@foreach ($listings as $listing)<x-listing-card :listing="$listing" heading="h3"/>@endforeach</div>
            @endif
        </section>

        <section aria-labelledby="how" class="bg-plum-50">
            <div class="mx-auto grid max-w-6xl gap-12 px-4 py-16 sm:px-8 sm:py-20 lg:grid-cols-[minmax(0,1fr)_22rem] lg:items-center lg:gap-20">
                <div>
                    <h2 id="how" class="text-3xl sm:text-4xl">{{ __('home.how') }}</h2>
                    <ol class="mt-8 space-y-8">
                        @foreach (['reserve' => 'search', 'code' => 'clipboard-list', 'collect' => 'hand-heart'] as $step => $icon)
                            <li class="flex gap-5">
                                <span class="grid size-14 shrink-0 place-items-center rounded-full bg-plum-800 text-mango-400"><x-icon :name="$icon" class="size-7"/></span>
                                <div><h3 class="text-2xl">{{ __("home.steps.$step.title") }}</h3><p class="mt-1 text-lg text-muted">{{ __("home.steps.$step.text") }}</p></div>
                            </li>
                        @endforeach
                    </ol>
                </div>
                <x-ticket code="RK7M4T" :title="__('home.example_food')" :place="__('home.example_place')" :when="__('app.today').', 6:00–8:00 PM'" :portions="2"/>
            </div>
        </section>

        <section class="bg-plum-800 text-white">
            <div class="mx-auto grid max-w-6xl gap-10 px-4 py-16 sm:px-8 lg:grid-cols-2 lg:items-center">
                <div>
                    <h2 class="text-3xl sm:text-4xl">{{ __('home.shops_title') }}</h2>
                    <p class="mt-4 max-w-lg text-lg text-plum-100">{{ __('home.shops_text') }}</p>
                    @guest<a href="{{ route('register.shop') }}" class="btn btn-mango mt-7 min-h-12 px-6 text-lg">{{ __('home.give') }}</a>@endguest
                </div>
                @if ($pickups > 0)
                    <dl class="grid grid-cols-1 gap-6 sm:grid-cols-3">
                        @foreach ([[$portions, __('home.portions')], [$pickups, __('home.pickups')], [$shops, __('home.shops')]] as [$value, $label])
                            <div class="flex flex-col-reverse justify-end"><dt class="text-plum-100">{{ $label }}</dt><dd class="font-display text-5xl font-semibold text-mango-400">{{ number_format($value) }}</dd></div>
                        @endforeach
                    </dl>
                @endif
            </div>
        </section>
    </main>
</x-layouts.public>
