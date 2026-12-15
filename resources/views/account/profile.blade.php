<x-dynamic-component :component="$user->role === App\Enums\Role::Rescuer ? 'layouts.public' : 'layouts.workspace'" :title="__('app.nav.profile')">
    <x-page-header :title="__('app.nav.profile')">@if ($user->role === App\Enums\Role::Rescuer)<form method="POST" action="{{ route('logout') }}">@csrf<button type="submit" class="btn btn-quiet"><x-icon name="log-out"/> {{ __('app.nav.logout') }}</button></form>@endif</x-page-header>
    <div class="grid items-start gap-6 lg:grid-cols-2">
        <form method="POST" action="{{ route('profile.update') }}" class="card space-y-5 p-6">@csrf @method('PUT')
            <h2 class="text-xl">{{ __('account.details') }}</h2>
            <x-field name="name" :label="__('account.name')" :value="$user->name" autocomplete="name"/>
            <x-field name="email" type="email" :label="__('account.email')" :value="$user->email" autocomplete="email"/>
            <x-field name="phone" type="tel" :label="__('account.phone')" :value="$user->phone" autocomplete="tel"/>
            <button type="submit" class="btn btn-primary">{{ __('app.save') }}</button>
        </form>
        <form method="POST" action="{{ route('profile.password') }}" class="card space-y-5 p-6">@csrf @method('PUT')
            <h2 class="text-xl">{{ __('account.password') }}</h2>
            <x-field name="current_password" type="password" :label="__('account.current_password')" bag="password" autocomplete="current-password"/>
            <x-field name="password" type="password" :label="__('account.new_password')" bag="password" autocomplete="new-password" minlength="8" :hint="__('account.password_hint')"/>
            <x-field name="password_confirmation" type="password" :label="__('account.password_repeat')" bag="password" autocomplete="new-password"/>
            <button type="submit" class="btn btn-primary">{{ __('account.change_password') }}</button>
        </form>
    </div>
</x-dynamic-component>
