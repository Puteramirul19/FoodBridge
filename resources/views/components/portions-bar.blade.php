@props(['listing'])
<span {{ $attributes->class('block') }}>
    <span class="block h-2 overflow-hidden rounded-full bg-plum-100" aria-hidden="true"><span class="block h-full rounded-full bg-plum-500" style="width: {{ $listing->portionsTaken() / $listing->portions * 100 }}%"></span></span>
    <span class="mt-1 block text-sm">{{ __('partner.taken', ['taken' => $listing->portionsTaken(), 'total' => $listing->portions]) }}</span>
</span>
