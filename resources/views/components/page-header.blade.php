@props(['title', 'lead' => null, 'back' => null, 'backLabel' => null])
<header class="mb-7">
    @if ($back)
        <a href="{{ $back }}" class="mb-3 inline-flex items-center gap-1.5 py-1 font-semibold text-plum-700 hover:underline"><x-icon name="arrow-left" class="size-4"/> {{ $backLabel ?? __('app.back') }}</a>
    @endif
    <div class="flex flex-wrap items-center justify-between gap-x-6 gap-y-4">
        <div class="min-w-0">
            <h1 class="text-3xl break-words">{{ $title }}</h1>
            @if ($lead)<p class="mt-1 text-muted">{{ $lead }}</p>@endif
        </div>
        @if ($slot->isNotEmpty())<div class="flex flex-wrap gap-3">{{ $slot }}</div>@endif
    </div>
</header>
