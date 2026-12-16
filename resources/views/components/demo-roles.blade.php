{{-- One button per role. "big" is for the log in page. --}}
@props(['big' => false])
@foreach (App\Enums\Role::cases() as $role)
    @php $on = auth()->user()?->role === $role; @endphp
    <form method="POST" action="{{ route('demo.login', $role) }}">
        @csrf
        @if ($big)
            <button type="submit" class="block w-full rounded-xl border border-line bg-white p-5 text-left transition-colors hover:border-plum-500 hover:bg-plum-50">
                <span class="block font-display text-xl font-semibold">{{ __('demo.roles.'.$role->value) }}</span>
                <span class="mt-1 block text-muted">{{ __('demo.about.'.$role->value) }}</span>
            </button>
        @else
            <button type="submit" aria-pressed="{{ $on ? 'true' : 'false' }}" class="min-h-10 rounded-lg px-3 text-[15px] font-semibold {{ $on ? 'bg-plum-800 text-white' : 'hover:bg-plum-200' }}">{{ __('demo.roles.'.$role->value) }}</button>
        @endif
    </form>
@endforeach
