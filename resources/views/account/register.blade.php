<x-layouts.auth :title="__('account.register')" :lead="__('account.register_lead')" wide>
    <form method="POST" action="{{ route('register') }}" class="grid gap-5 sm:grid-cols-2">@csrf<x-account-fields/><button type="submit" class="btn btn-primary sm:col-span-2">{{ __('account.register') }}</button></form>
    <p class="mt-6 text-muted">{{ __('account.have_account') }} <a href="{{ route('login') }}" class="link">{{ __('account.login') }}</a></p>
    <p class="mt-2 text-muted">{{ __('account.is_shop') }} <a href="{{ route('register.shop') }}" class="link">{{ __('account.register_shop') }}</a></p>
</x-layouts.auth>
