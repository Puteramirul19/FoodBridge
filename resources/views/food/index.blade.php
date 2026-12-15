<x-layouts.public :title="__('app.nav.find')">
    <x-page-header :title="__('app.nav.find')" :lead="__('food.lead')"/>
    <form method="GET" role="search" class="mb-5 grid grid-cols-2 gap-3 lg:grid-cols-[minmax(0,1fr)_12rem_12rem_auto]">
        @if ($category)<input type="hidden" name="category" value="{{ $category->value }}">@endif
        <input type="search" name="q" value="{{ $search }}" aria-label="{{ __('food.search') }}" placeholder="{{ __('food.search') }}" class="input max-lg:col-span-2">
        <select name="area" aria-label="{{ __('food.area') }}" class="input"><option value="">{{ __('food.all_areas') }}</option>@foreach ($areas as $option)<option @selected($option === $area)>{{ $option }}</option>@endforeach</select>
        <select name="diet" aria-label="{{ __('food.diet') }}" class="input"><option value="">{{ __('food.any_diet') }}</option>@foreach (App\Enums\Diet::cases() as $case)<option value="{{ $case->value }}" @selected($diet === $case)>{{ $case->label() }}</option>@endforeach</select>
        <button type="submit" class="btn btn-primary max-lg:col-span-2"><x-icon name="search"/> {{ __('app.search') }}</button>
    </form>
    <nav aria-label="{{ __('food.category') }}" class="-m-1 mb-7 flex gap-2 overflow-x-auto p-1">
        @foreach ([null, ...App\Enums\FoodCategory::cases()] as $case)
            <a href="{{ route('food.index', array_filter(['category' => $case?->value, 'q' => $search, 'area' => $area, 'diet' => $diet?->value])) }}" @if ($category === $case) aria-current="page" @endif
                class="flex min-h-11 shrink-0 items-center rounded-full border px-4 font-semibold {{ $category === $case ? 'border-plum-800 bg-plum-800 text-white' : 'border-line bg-white hover:border-plum-500' }}">{{ $case?->label() ?? __('food.all') }}</a>
        @endforeach
    </nav>
    @if ($listings->isEmpty())
        <x-empty :title="__('food.none')" class="rounded-2xl border border-line">{{ __('food.none_text') }} @if ($search !== '' || $area !== '' || $category || $diet)<a href="{{ route('food.index') }}" class="link">{{ __('food.clear') }}</a>@endif</x-empty>
    @else
        <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">@foreach ($listings as $listing)<x-listing-card :listing="$listing"/>@endforeach</div>
        {{ $listings->links() }}
    @endif
</x-layouts.public>
