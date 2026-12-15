<?php

namespace App\Http\Controllers\Partner;

use App\Enums\RescueStatus;
use App\Http\Controllers\Controller;
use App\Support\MonthlyTotals;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $partner = $request->user()->partner;

        return view('partner.dashboard', [
            'partner' => $partner,
            'live' => $partner->listings()->live()->orderBy('pickup_from')->get(),
            // Includes the last two days, so late pickups can still be confirmed.
            'waiting' => $partner->rescues()->where('rescues.status', RescueStatus::Reserved)
                ->where('listings.pickup_until', '>', now()->subDays(2))
                ->with('listing', 'user')->orderBy('listings.pickup_from')->limit(50)->get(),
            'portions' => (int) $partner->rescues()->where('rescues.status', RescueStatus::Collected)->sum('rescues.portions'),
            'trend' => MonthlyTotals::portions($partner->rescues()),
        ]);
    }
}
