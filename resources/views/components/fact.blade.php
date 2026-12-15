@props(['label', 'icon'])
<div class="flex gap-3">
    <x-icon :name="$icon" class="mt-0.5 text-plum-500"/>
    <div class="min-w-0"><dt class="text-sm text-muted">{{ $label }}</dt><dd class="font-medium break-words">{{ $slot }}</dd></div>
</div>
