<?php

namespace App\Http\Controllers;

use App\Enums\RescueStatus;
use App\Enums\Role;
use App\Models\Listing;
use App\Models\Partner;
use App\Models\Rescue;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        return view('home', [
            'listings' => Listing::available()->with('partner')->orderBy('pickup_until')->limit(6)->get(),
            'portions' => (int) Rescue::where('status', RescueStatus::Collected)->sum('portions'),
            'pickups' => Rescue::where('status', RescueStatus::Collected)->count(),
            'shops' => Partner::visible()->count(),
        ]);
    }

    /** Sends each role to its own starting page. */
    public function dashboard(Request $request): RedirectResponse
    {
        $request->session()->reflash();

        return redirect()->route(match ($request->user()->role) {
            Role::Rescuer => 'food.index',
            Role::Partner => 'partner.dashboard',
            Role::Admin => 'admin.dashboard',
        });
    }
}
