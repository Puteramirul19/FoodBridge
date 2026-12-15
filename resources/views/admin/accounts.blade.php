@php use App\Enums\Role; @endphp
<x-layouts.workspace :title="__('app.nav.accounts')">
    <x-page-header :title="__('app.nav.accounts')" :lead="trans_choice('admin.accounts', $users->total())"/>
    <form method="GET" role="search" class="card mb-6 grid gap-3 p-4 sm:grid-cols-[minmax(0,1fr)_12rem_auto]">
        <input type="search" name="q" value="{{ $search }}" aria-label="{{ __('admin.search') }}" placeholder="{{ __('admin.search') }}" class="input">
        <select name="role" aria-label="{{ __('admin.role') }}" class="input"><option value="">{{ __('admin.all_roles') }}</option>@foreach (Role::cases() as $case)<option value="{{ $case->value }}" @selected($role === $case)>{{ $case->label() }}</option>@endforeach</select>
        <button type="submit" class="btn btn-primary"><x-icon name="search"/> {{ __('app.search') }}</button>
    </form>
    <div class="card overflow-hidden">
        @if ($users->isEmpty())
            <x-empty :title="__('admin.no_accounts')" icon="users">{{ __('admin.no_accounts_text') }}</x-empty>
        @else
            <table class="table">
                <thead><tr><th>{{ __('admin.name') }}</th><th>{{ __('admin.role') }}</th><th>{{ __('admin.joined') }}</th><th>{{ __('admin.status') }}</th><th><span class="sr-only">{{ __('admin.action') }}</span></th></tr></thead>
                <tbody>
                    @foreach ($users as $user)
                        @php [$status, $tone] = match (true) { ! $user->is_active => [__('admin.suspended'), 'text-chilli-700'], $user->partner && ! $user->partner->approved_at => [__('admin.waiting'), 'text-[#6d4700]'], default => [__('admin.active'), 'text-pandan-700'] }; @endphp
                        <tr>
                            <td><span class="block font-semibold">{{ $user->partner->name ?? $user->name }}</span><span class="block text-sm break-all text-muted">{{ $user->email }}</span></td>
                            <td data-label="{{ __('admin.role') }}">{{ $user->role->label() }}</td>
                            <td data-label="{{ __('admin.joined') }}" class="whitespace-nowrap">{{ $user->created_at->translatedFormat('j M Y') }}</td>
                            <td data-label="{{ __('admin.status') }}"><span class="font-semibold {{ $tone }}">{{ $status }}</span></td>
                            <td class="text-right">
                                @if ($user->role !== Role::Admin)
                                    @if ($user->is_active)
                                        <x-confirm :action="route('admin.accounts.status', $user)" method="PUT" :fields="['is_active' => 0]" :label="__('admin.suspend')" :title="__('admin.suspend_title', ['name' => $user->name])" :yes="__('admin.suspend')" danger>{{ $user->role === Role::Partner ? __('admin.suspend_shop') : __('admin.suspend_rescuer') }}</x-confirm>
                                    @else
                                        <x-confirm :action="route('admin.accounts.status', $user)" method="PUT" :fields="['is_active' => 1]" :label="__('admin.restore')" :title="__('admin.restore_title', ['name' => $user->name])" :yes="__('admin.restore')">{{ __('admin.restore_text') }}</x-confirm>
                                    @endif
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
    {{ $users->links() }}
</x-layouts.workspace>
