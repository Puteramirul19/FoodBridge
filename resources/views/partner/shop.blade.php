<x-layouts.workspace :title="__('app.nav.shop')">
    <x-page-header :title="__('app.nav.shop')" :lead="__('partner.shop_lead')">@if ($partner->isVisible())<a href="{{ route('shops.show', $partner) }}" class="btn btn-quiet"><x-icon name="eye"/> {{ __('partner.view_shop') }}</a>@endif</x-page-header>
    <form method="POST" action="{{ route('partner.shop.update') }}" class="card grid max-w-3xl gap-5 p-6 sm:grid-cols-2">@csrf @method('PUT')<x-shop-fields :partner="$partner"/><div class="sm:col-span-2"><button type="submit" class="btn btn-primary">{{ __('app.save') }}</button></div></form>
</x-layouts.workspace>
