<x-layouts.workspace :title="__('app.nav.listings')">
    <x-page-header :title="__('app.nav.listings')"><a href="{{ route('partner.listings.create') }}" class="btn btn-primary"><x-icon name="plus"/> {{ __('partner.list_food') }}</a></x-page-header>
    <div class="card overflow-hidden">
        @if ($listings->isEmpty())
            <x-empty :title="__('partner.no_listings')" icon="package">{{ __('partner.no_live_text') }}</x-empty>
        @else
            <table class="table">
                <thead><tr><th>{{ __('partner.food') }}</th><th>{{ __('food.window') }}</th><th>{{ __('partner.reserved') }}</th><th>{{ __('partner.status') }}</th><th><span class="sr-only">{{ __('partner.again') }}</span></th></tr></thead>
                <tbody>
                    @foreach ($listings as $listing)
                        <tr class="hover:bg-plum-50">
                            <td><a href="{{ route('partner.listings.show', $listing) }}" class="flex items-center gap-4 font-semibold hover:underline"><x-food-art :listing="$listing" class="h-12 w-16! shrink-0 rounded-md"/>{{ $listing->title }}</a></td>
                            <td data-label="{{ __('food.window') }}"><x-pickup-window :listing="$listing"/></td>
                            <td data-label="{{ __('partner.reserved') }}">{{ $listing->portionsTaken() }}/{{ $listing->portions }}</td>
                            <td data-label="{{ __('partner.status') }}"><x-badge :status="$listing->state()"/></td>
                            <td><a href="{{ route('partner.listings.create', ['from' => $listing->id]) }}" class="link whitespace-nowrap">{{ __('partner.again') }}</a></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
    {{ $listings->links() }}
</x-layouts.workspace>
