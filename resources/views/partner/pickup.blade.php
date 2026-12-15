@php $state = $rescue->state(); $open = $rescue->status === App\Enums\RescueStatus::Reserved; @endphp
<x-layouts.workspace :title="$rescue->code">
    <x-page-header :title="$rescue->user->name" :back="route('partner.dashboard')" :backLabel="__('app.nav.today')"/>
    <div class="card max-w-xl p-6 sm:p-8">
        <div class="flex items-center justify-between gap-4"><span class="font-display text-3xl font-bold tracking-widest">{{ $rescue->code }}</span><x-badge :status="$state"/></div>
        <p class="mt-6 font-display text-5xl font-semibold">{{ trans_choice('food.portions', $rescue->portions) }}</p>
        <p class="mt-2 text-lg">{{ $rescue->listing->title }}</p>
        <dl class="mt-6 grid gap-5 sm:grid-cols-2"><x-fact :label="__('food.window')" icon="clock"><x-pickup-window :listing="$rescue->listing"/></x-fact><x-fact :label="__('account.phone')" icon="phone"><x-phone-link :number="$rescue->user->phone"/></x-fact></dl>
        @if ($open)
            @if ($state === App\Enums\RescueStatus::Missed)<p class="mt-6 rounded-lg bg-mango-100 p-4">{{ __('partner.late_text') }}</p>@endif
            <form method="POST" action="{{ route('partner.pickups.collect', $rescue) }}" class="mt-6">@csrf<button type="submit" class="btn btn-primary min-h-14 w-full text-lg"><x-icon name="check"/> {{ trans_choice('partner.hand_over', $rescue->portions) }}</button></form>
        @elseif ($rescue->closed_at)
            <p class="mt-6 rounded-lg bg-plum-50 p-4 font-semibold">{{ $state->label() }}, {{ $rescue->closed_at->translatedFormat('j M, g:i A') }}</p>
        @endif
    </div>
</x-layouts.workspace>
