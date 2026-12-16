@if (App\Services\DemoService::enabled() && request()->routeIs('register', 'register.shop', 'password.*', 'profile.edit', 'partner.shop.edit'))
    <p class="mb-6 rounded-lg bg-mango-100 px-4 py-3 font-medium">{{ __('demo.page_locked') }}</p>
@endif
@foreach (['success' => ['circle-check', 'border-pandan-700/25 bg-pandan-100 text-pandan-700'], 'error' => ['circle-alert', 'border-chilli-600/25 bg-chilli-100 text-chilli-700']] as $type => [$icon, $style])
    @if (session($type))
        <div data-notice role="{{ $type === 'error' ? 'alert' : 'status' }}" class="mb-6 flex items-start gap-3 rounded-lg border px-4 py-3 font-medium {{ $style }}">
            <x-icon :name="$icon" class="mt-0.5"/>
            <p class="flex-1">{{ session($type) }}</p>
            <button type="button" aria-label="{{ __('app.close') }}" class="-m-2 p-2"><x-icon name="x"/></button>
        </div>
    @endif
@endforeach
