@props(['data'])
@php $max = max(1, $data->max('value')); @endphp
@if ($data->sum('value') === 0)
    <p class="py-12 text-center text-muted">{{ __('app.chart_empty') }}</p>
@else
    <ol class="flex h-56 items-stretch gap-2 border-b border-line sm:gap-5">
        @foreach ($data as $month)
            <li class="flex flex-1 flex-col items-center justify-end" title="{{ $month['label'] }}: {{ $month['value'] }}">
                <span class="mb-1.5 text-sm font-semibold">{{ $month['value'] }}</span>
                <span class="w-full max-w-12 rounded-t bg-plum-500" style="height: {{ round($month['value'] / $max * 82, 1) }}%"></span>
            </li>
        @endforeach
    </ol>
    <ol class="mt-2 flex gap-2 text-sm text-muted sm:gap-5" aria-hidden="true">
        @foreach ($data as $month)<li class="flex-1 text-center">{{ $month['label'] }}</li>@endforeach
    </ol>
@endif
