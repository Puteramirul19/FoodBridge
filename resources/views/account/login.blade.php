@php $demo = App\Services\DemoService::enabled(); @endphp
<x-layouts.auth :title="$demo ? __('demo.choose') : __('account.login')" :lead="$demo ? __('demo.choose_lead') : null">
@if ($demo)
    <div class="grid gap-3"><x-demo-roles big/></div>
@else
    <form method="POST" action="{{ route('login') }}" class="space-y-5">
        @csrf
        <x-field name="email" type="email" :label="__('account.email')" autocomplete="username" autofocus/>
        <x-field name="password" type="password" :label="__('account.password')" autocomplete="current-password"/>
        <div class="flex flex-wrap items-center justify-between gap-3"><label class="flex min-h-11 items-center gap-2.5"><input type="checkbox" name="remember" value="1" class="size-5 accent-plum-800"> {{ __('account.remember') }}</label><a href="{{ route('password.request') }}" class="link">{{ __('account.forgot') }}</a></div>
        <button type="submit" class="btn btn-primary w-full">{{ __('account.login') }}</button>
    </form>
    <p class="mt-6 text-muted">{{ __('account.new_here') }} <a href="{{ route('register') }}" class="link">{{ __('account.register') }}</a></p>
    @env('local')
        <div class="mt-8 rounded-lg bg-mango-100 p-4 text-[15px]"><p class="font-semibold">{{ __('account.samples') }}</p><p class="mt-1">aina@example.com<br>shop@example.com<br>admin@example.com</p><p class="mt-1">{{ __('account.password') }}: password</p></div>
    @endenv
@endif
</x-layouts.auth>
