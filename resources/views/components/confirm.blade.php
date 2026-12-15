{{-- A button that asks before submitting. The slot is the explanation. --}}
@props(['action', 'method' => 'POST', 'label', 'title', 'yes', 'no' => null, 'icon' => null, 'danger' => false, 'fields' => []])
@php $id = 'confirm-'.substr(md5($action.$method.json_encode($fields)), 0, 10); @endphp
<button type="button" data-dialog="{{ $id }}" {{ $attributes->class(['btn', 'btn-quiet' => ! str_contains($attributes->get('class', ''), 'btn-')]) }}>
    @if ($icon)<x-icon :name="$icon"/>@endif {{ $label }}
</button>
<dialog id="{{ $id }}" aria-labelledby="{{ $id }}-title" class="m-auto w-[min(28rem,calc(100vw-2rem))] rounded-xl bg-white p-0 text-left text-ink">
    <form method="POST" action="{{ $action }}" class="p-6">
        @csrf
        @method($method)
        @foreach ($fields as $name => $value)<input type="hidden" name="{{ $name }}" value="{{ $value }}">@endforeach
        <h2 id="{{ $id }}-title" class="text-xl">{{ $title }}</h2>
        <div class="mt-2 text-base font-normal whitespace-normal text-muted">{{ $slot }}</div>
        <div class="mt-6 flex flex-wrap justify-end gap-3">
            <button type="button" data-close class="btn btn-quiet">{{ $no ?? __('app.go_back') }}</button>
            <button type="submit" class="btn {{ $danger ? 'btn-danger' : 'btn-primary' }}">{{ $yes }}</button>
        </div>
    </form>
</dialog>
