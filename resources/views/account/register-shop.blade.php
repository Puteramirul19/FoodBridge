<x-layouts.auth :title="__('account.register_shop')" :lead="__('account.register_shop_lead')" wide>
    <form method="POST" action="{{ route('register.shop') }}" class="space-y-8">
        @csrf
        <div class="grid gap-5 sm:grid-cols-2"><h2 class="text-xl sm:col-span-2">{{ __('account.your_shop') }}</h2><x-shop-fields/></div>
        <div class="grid gap-5 border-t border-line pt-7 sm:grid-cols-2"><h2 class="text-xl sm:col-span-2">{{ __('account.your_login') }}</h2><x-account-fields/></div>
        <button type="submit" class="btn btn-primary w-full">{{ __('account.register_shop') }}</button>
    </form>
    <p class="mt-6 text-muted">{{ __('account.have_account') }} <a href="{{ route('login') }}" class="link">{{ __('account.login') }}</a></p>
</x-layouts.auth>
