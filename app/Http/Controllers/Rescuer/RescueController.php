<?php

namespace App\Http\Controllers\Rescuer;

use App\Enums\RescueStatus;
use App\Http\Controllers\Controller;
use App\Models\Listing;
use App\Models\Rescue;
use App\Services\RescueService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RescueController extends Controller
{
    public function __construct(private RescueService $rescues) {}

    public function index(Request $request): View
    {
        $user = $request->user();
        $upcoming = $user->rescues()->upcoming()->with('listing.partner')->get()->sortBy('listing.pickup_from');

        return view('rescues.index', [
            'upcoming' => $upcoming,
            'past' => $user->rescues()->whereKeyNot($upcoming->modelKeys())->with('listing.partner')
                ->latest()->latest('id')->paginate(10),
            'portions' => (int) $user->rescues()->where('status', RescueStatus::Collected)->sum('portions'),
        ]);
    }

    /** Where "log in to reserve" lands, so people return to the food. */
    public function create(Listing $listing): RedirectResponse
    {
        return redirect()->route('food.show', $listing);
    }

    public function store(Request $request, Listing $listing): RedirectResponse
    {
        $portions = $request->validate(['portions' => ['required', 'integer', 'min:1']])['portions'];
        $rescue = $this->rescues->reserve($listing, $request->user(), (int) $portions);

        return redirect()->route('rescues.show', $rescue)->with('success', __('messages.reserved'));
    }

    public function show(Rescue $rescue): View
    {
        $this->authorize('own', $rescue);

        return view('rescues.show', ['rescue' => $rescue->load('listing.partner')]);
    }

    public function cancel(Rescue $rescue): RedirectResponse
    {
        $this->authorize('own', $rescue);
        $this->rescues->cancel($rescue);

        return redirect()->route('rescues.index')->with('success', __('messages.rescue_cancelled'));
    }
}
