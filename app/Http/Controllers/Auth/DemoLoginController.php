<?php

namespace App\Http\Controllers\Auth;

use App\Enums\Role;
use App\Http\Controllers\Controller;
use App\Services\DemoService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DemoLoginController extends Controller
{
    /** Signs in, or switches straight from one role to another. */
    public function __invoke(Request $request, Role $role, DemoService $demo): RedirectResponse
    {
        abort_unless(DemoService::enabled(), 404);

        $session = $request->session();
        Auth::login($demo->account($role, $session));
        $intended = $session->pull('url.intended');

        // Only someone collecting food is sent back to what they were reserving.
        return $role === Role::Rescuer && $intended ? redirect()->to($intended) : redirect()->route('dashboard');
    }
}
