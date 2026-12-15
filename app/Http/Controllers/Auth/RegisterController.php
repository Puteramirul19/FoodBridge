<?php

namespace App\Http\Controllers\Auth;

use App\Enums\Role;
use App\Http\Controllers\Controller;
use App\Http\Requests\ShopRequest;
use App\Models\Partner;
use App\Models\User;
use App\Support\PhoneNumber;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

/** Admins are made with "php artisan foodbridge:admin", never here. */
class RegisterController extends Controller
{
    public function create(): View
    {
        return view('account.register');
    }

    public function store(Request $request): RedirectResponse
    {
        $user = $this->makeUser($request->validate($this->accountRules()), Role::Rescuer);

        return $this->welcome($request, $user, __('messages.welcome'));
    }

    public function createShop(): View
    {
        return view('account.register-shop');
    }

    public function storeShop(Request $request): RedirectResponse
    {
        $data = $request->validate([...$this->accountRules(), ...ShopRequest::shopRules()]);

        $user = DB::transaction(function () use ($data) {
            $user = $this->makeUser($data, Role::Partner);
            $partner = new Partner(ShopRequest::columns($data));
            $partner->user_id = $user->id;
            $partner->save();

            return $user;
        });

        return $this->welcome($request, $user, __('messages.welcome_shop'));
    }

    private function accountRules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:users'],
            'phone' => ['required', 'string', PhoneNumber::RULE],
            'password' => ['required', 'confirmed', Password::min(8)],
        ];
    }

    private function makeUser(array $data, Role $role): User
    {
        $user = new User(Arr::only($data, ['name', 'email', 'phone', 'password']));
        $user->role = $role;
        $user->locale = app()->getLocale();
        $user->save();

        return $user;
    }

    private function welcome(Request $request, User $user, string $message): RedirectResponse
    {
        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->intended(route('dashboard'))->with('success', $message);
    }
}
