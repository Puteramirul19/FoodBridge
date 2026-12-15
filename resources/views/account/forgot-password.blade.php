<x-layouts.auth :title="__('account.reset')" :lead="__('account.reset_lead')">
    <form method="POST" action="{{ route('password.email') }}" class="space-y-5">@csrf<x-field name="email" type="email" :label="__('account.email')" autocomplete="username" autofocus/><button type="submit" class="btn btn-primary w-full">{{ __('account.send_link') }}</button></form>
    <p class="mt-6"><a href="{{ route('login') }}" class="link">{{ __('account.login') }}</a></p>
</x-layouts.auth>
