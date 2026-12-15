<?php

namespace App\Http\Controllers\Admin;

use App\Enums\RescueStatus;
use App\Enums\Role;
use App\Http\Controllers\Controller;
use App\Models\Listing;
use App\Models\Partner;
use App\Models\Rescue;
use App\Models\User;
use App\Support\MonthlyTotals;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('admin.dashboard', [
            'portions' => (int) Rescue::where('status', RescueStatus::Collected)->sum('portions'),
            'available' => Listing::available()->count(),
            'shops' => Partner::visible()->count(),
            'rescuers' => User::where('role', Role::Rescuer)->count(),
            'trend' => MonthlyTotals::portions(Rescue::query()),
            'pending' => Partner::whereNull('approved_at')->whereRelation('user', 'is_active', true)->with('user')->oldest()->get(),
            'topShops' => Partner::withSum(['rescues as collected' => fn ($query) => $query->where('rescues.status', RescueStatus::Collected)], 'portions')
                ->orderByDesc('collected')->limit(5)->get()->where('collected', '>', 0),
        ]);
    }
}
