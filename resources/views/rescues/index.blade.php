<x-layouts.public :title="__('app.nav.pickups')">
    <x-page-header :title="__('app.nav.pickups')" :lead="$portions ? trans_choice('rescues.saved', $portions) : null"/>
    @if ($upcoming->isEmpty())
        <x-empty :title="__('rescues.none')" icon="clipboard-list" class="rounded-2xl border border-line">{{ __('rescues.none_text') }}<br><a href="{{ route('food.index') }}" class="btn btn-primary mt-5">{{ __('app.nav.find') }}</a></x-empty>
    @else
        <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($upcoming as $rescue)
                <a href="{{ route('rescues.show', $rescue) }}" class="flex flex-col rounded-2xl bg-mango-400 p-5 text-plum-900 hover:bg-mango-300">
                    <span class="font-medium">{{ $rescue->listing->partner->name }}, {{ $rescue->listing->partner->area }}</span>
                    <span class="mt-0.5 font-display text-xl font-semibold">{{ $rescue->listing->title }}</span>
                    <span class="mt-2 flex items-center gap-2 font-semibold"><x-icon name="clock" class="size-4"/> <x-pickup-window :listing="$rescue->listing"/></span>
                    <span class="mt-auto flex items-end justify-between pt-5"><span>{{ trans_choice('food.portions', $rescue->portions) }}</span><span class="font-display text-2xl font-bold tracking-widest">{{ $rescue->code }}</span></span>
                </a>
            @endforeach
        </div>
    @endif
    @if ($past->isNotEmpty())
        <h2 class="mt-12 mb-4 text-2xl">{{ __('rescues.past') }}</h2>
        <ul class="divide-y divide-line rounded-2xl border border-line">
            @foreach ($past as $rescue)
                <li><a href="{{ route('rescues.show', $rescue) }}" class="flex items-center justify-between gap-4 px-5 py-4 hover:bg-plum-50">
                    <span class="min-w-0"><span class="block font-semibold">{{ $rescue->listing->title }}</span><span class="block text-[15px] text-muted">{{ $rescue->listing->partner->name }}, {{ $rescue->listing->pickup_from->translatedFormat('j M Y') }}</span></span>
                    <x-badge :status="$rescue->state()"/>
                </a></li>
            @endforeach
        </ul>
        {{ $past->links() }}
    @endif
</x-layouts.public>
