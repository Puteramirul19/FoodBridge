@props(['listing', 'heading' => 'h2'])
<a href="{{ route('food.show', $listing) }}" class="group flex flex-col overflow-hidden rounded-2xl border border-line bg-white transition-colors hover:border-plum-500">
    <x-food-art :listing="$listing" class="h-44"/>
    <div class="flex flex-1 flex-col p-5">
        <p class="text-[15px] text-muted">{{ $listing->partner->name }}, {{ $listing->partner->area }}</p>
        <{{ $heading }} class="mt-0.5 text-xl group-hover:underline">{{ $listing->title }}</{{ $heading }}>
        @if ($listing->diets->isNotEmpty())<p class="mt-1.5 text-sm font-medium text-pandan-700">{{ $listing->diets->map->label()->join(', ') }}</p>@endif
        <div class="mt-auto pt-4 font-semibold">
            <p class="flex items-center gap-2"><x-icon name="clock" class="size-4 text-plum-500"/> <x-pickup-window :listing="$listing"/></p>
            <p class="mt-1 flex items-center gap-2"><x-icon name="package" class="size-4 text-plum-500"/> {{ trans_choice('food.left', $listing->portions_left) }}</p>
        </div>
    </div>
</a>
