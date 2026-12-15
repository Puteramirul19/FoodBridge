<?php

namespace App\Http\Controllers\Admin;

use App\Enums\Role;
use App\Http\Controllers\Controller;
use App\Models\Partner;
use App\Models\User;
use App\Services\RescueService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class AccountController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->string('q')->trim()->limit(100, '')->toString();
        $role = Role::tryFrom($request->string('role')->toString());

        return view('admin.accounts', [
            'users' => User::with('partner')->withCount('rescues')
                ->when($role, fn ($query) => $query->where('role', $role))
                ->when($search !== '', fn ($query) => $query->where(fn ($match) => $match
                    ->whereLike('name', "%{$search}%")->orWhereLike('email', "%{$search}%")
                    ->orWhereHas('partner', fn ($partner) => $partner->whereLike('name', "%{$search}%"))))
                ->orderBy('name')->paginate(15)->withQueryString(),
            'search' => $search,
            'role' => $role,
        ]);
    }

    public function approve(Partner $partner): RedirectResponse
    {
        $partner->forceFill(['approved_at' => $partner->approved_at ?? now()])->save();

        return back()->with('success', __('messages.shop_approved', ['name' => $partner->name]));
    }

    public function status(Request $request, User $user, RescueService $rescues): RedirectResponse
    {
        abort_if($user->role === Role::Admin, 403);

        $active = (bool) $request->validate(['is_active' => ['required', 'boolean']])['is_active'];

        DB::transaction(function () use ($user, $active, $rescues) {
            $user->forceFill(['is_active' => $active])->save();

            if (! $active) {
                $rescues->releaseFor($user);
            }
        });

        return back()->with('success', __($active ? 'messages.account_restored' : 'messages.account_suspended', ['name' => $user->name]));
    }
}
