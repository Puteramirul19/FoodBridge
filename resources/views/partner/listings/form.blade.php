@php
    $editing = $listing->exists;
    $locked = $editing && $listing->portionsTaken() > 0;
    $from = $listing->pickup_from;
    $picked = fn ($field) => collect(old($field, session()->hasOldInput() ? [] : $listing->$field->map->value->all()));
@endphp
<x-layouts.workspace :title="$editing ? __('partner.edit_listing') : __('partner.list_food')">
    <x-page-header :title="$editing ? __('partner.edit_listing') : __('partner.list_food')" :back="$editing ? route('partner.listings.show', $listing) : route('partner.listings.index')" :backLabel="$editing ? $listing->title : __('app.nav.listings')"/>
    <form method="POST" enctype="multipart/form-data" action="{{ $editing ? route('partner.listings.update', $listing) : route('partner.listings.store') }}" class="card max-w-3xl divide-y divide-line">
        @csrf
        @if ($editing) @method('PUT') @endif
        <div class="grid gap-5 p-6 sm:grid-cols-2">
            <h2 class="text-xl sm:col-span-2">{{ __('partner.section_food') }}</h2>
            <x-field name="title" :label="__('partner.title')" :value="$listing->title" maxlength="100" :placeholder="__('partner.title_example')" class="sm:col-span-2"/>
            <x-field name="category" type="select" :label="__('food.category')"><option value="">{{ __('app.choose') }}</option>@foreach (App\Enums\FoodCategory::cases() as $case)<option value="{{ $case->value }}" @selected(old('category', $listing->category?->value) === $case->value)>{{ $case->label() }}</option>@endforeach</x-field>
            @unless (App\Services\DemoService::enabled())<x-field name="photo" type="file" :label="__('partner.photo')" optional accept="image/jpeg,image/png,image/webp" :hint="__('partner.photo_hint')"/>@endunless
            <x-field name="description" type="textarea" :label="__('partner.description')" optional :value="$listing->description" maxlength="500" class="sm:col-span-2"/>
            @foreach (['diets' => [App\Enums\Diet::cases(), __('food.diet'), __('partner.diet_hint')], 'allergens' => [App\Enums\Allergen::cases(), __('food.allergens'), __('partner.allergen_hint')]] as $field => [$cases, $label, $hint])
                <fieldset class="sm:col-span-2"><legend class="font-semibold">{{ $label }}</legend><p class="mb-2.5 text-sm text-muted">{{ $hint }}</p>
                    <div class="flex flex-wrap gap-2.5">@foreach ($cases as $case)<label class="flex min-h-11 cursor-pointer items-center gap-2.5 rounded-lg border border-line px-3.5 font-medium has-checked:border-plum-800 has-checked:bg-mango-100"><input type="checkbox" name="{{ $field }}[]" value="{{ $case->value }}" class="size-5 accent-plum-800" @checked($picked($field)->contains($case->value))> {{ $case->label() }}</label>@endforeach</div>
                </fieldset>
            @endforeach
        </div>
        <div class="grid gap-5 p-6 sm:grid-cols-2">
            <h2 class="text-xl sm:col-span-2">{{ __('partner.section_pickup') }}</h2>
            <x-field name="portions" type="number" :label="__('partner.portions')" :value="$listing->portions" :min="$editing ? max(1, $listing->portionsTaken()) : 1" max="500" inputmode="numeric" :hint="__('partner.portions_hint')"/>
            <x-field name="max_per_person" type="number" :label="__('partner.max_per_person')" :value="$listing->max_per_person ?? 2" min="1" max="500" inputmode="numeric"/>
            @if ($locked)
                <p class="rounded-lg bg-plum-50 p-4 sm:col-span-2"><span class="font-semibold"><x-pickup-window :listing="$listing"/></span><br>{{ __('partner.times_locked') }}</p>
            @else
                <x-field name="pickup_date" type="date" :label="__('partner.date')" :value="($from ?? today())->format('Y-m-d')" :min="today()->format('Y-m-d')" class="sm:col-span-2 sm:max-w-[calc(50%-0.625rem)]"/>
                <x-field name="from_time" type="time" :label="__('partner.from')" :value="$from?->format('H:i')"/>
                <x-field name="until_time" type="time" :label="__('partner.until')" :value="$listing->pickup_until?->format('H:i')"/>
            @endif
            <x-field name="instructions" type="textarea" :label="__('food.instructions')" optional :value="$listing->instructions" rows="2" maxlength="300" :placeholder="__('partner.instructions_example')" class="sm:col-span-2"/>
        </div>
        <div class="flex flex-wrap gap-3 p-6"><button type="submit" class="btn btn-primary">{{ $editing ? __('app.save') : __('partner.publish') }}</button><a href="{{ $editing ? route('partner.listings.show', $listing) : route('partner.listings.index') }}" class="btn btn-quiet">{{ __('app.cancel') }}</a></div>
    </form>
</x-layouts.workspace>
