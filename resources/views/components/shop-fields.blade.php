@props(['partner' => null])
<x-field name="shop_name" :label="__('partner.shop_name')" :value="$partner?->name" maxlength="255" autocomplete="organization" class="sm:col-span-2"/>
<x-field name="type" type="select" :label="__('partner.shop_type')"><option value="">{{ __('app.choose') }}</option>@foreach (App\Enums\PartnerType::cases() as $case)<option value="{{ $case->value }}" @selected(old('type', $partner?->type->value) === $case->value)>{{ $case->label() }}</option>@endforeach</x-field>
<x-field name="shop_phone" type="tel" :label="__('partner.shop_phone')" :value="$partner?->phone" placeholder="03-5550 1234"/>
<x-field name="area" :label="__('food.area')" :value="$partner?->area" maxlength="100" placeholder="Bangsar"/>
<x-field name="address" :label="__('food.address')" :value="$partner?->address" maxlength="255" autocomplete="street-address"/>
<x-field name="about" type="textarea" :label="__('partner.about')" optional :value="$partner?->about" maxlength="300" class="sm:col-span-2"/>
