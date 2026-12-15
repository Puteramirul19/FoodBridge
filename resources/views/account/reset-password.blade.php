<x-layouts.auth :title="__('account.new_password')">
    <form method="POST" action="{{ route('password.update') }}" class="space-y-5">
        @csrf <input type="hidden" name="token" value="{{ $token }}">
        <x-field name="email" type="email" :label="__('account.email')" :value="$email" autocomplete="username"/>
        <x-field name="password" type="password" :label="__('account.new_password')" autocomplete="new-password" minlength="8" :hint="__('account.password_hint')"/>
        <x-field name="password_confirmation" type="password" :label="__('account.password_repeat')" autocomplete="new-password"/>
        <button type="submit" class="btn btn-primary w-full">{{ __('app.save') }}</button>
    </form>
</x-layouts.auth>
