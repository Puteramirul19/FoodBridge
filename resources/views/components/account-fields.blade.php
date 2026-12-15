<x-field name="name" :label="__('account.name')" autocomplete="name" maxlength="255"/>
<x-field name="phone" type="tel" :label="__('account.phone')" autocomplete="tel" placeholder="012-345 6789"/>
<x-field name="email" type="email" :label="__('account.email')" autocomplete="email" class="sm:col-span-2"/>
<x-field name="password" type="password" :label="__('account.password')" autocomplete="new-password" minlength="8" :hint="__('account.password_hint')"/>
<x-field name="password_confirmation" type="password" :label="__('account.password_repeat')" autocomplete="new-password"/>
