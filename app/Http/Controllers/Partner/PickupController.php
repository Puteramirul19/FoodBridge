<?php

namespace App\Http\Controllers\Partner;

use App\Http\Controllers\Controller;
use App\Models\Rescue;
use App\Services\RescueService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class PickupController extends Controller
{
    /** Looks up the code a person shows at the counter. */
    public function find(Request $request): RedirectResponse
    {
        $code = $request->validate(['code' => ['required', 'string', 'max:20']])['code'];
        $code = Str::upper(preg_replace('/[^A-Za-z0-9]/', '', $code));

        $rescue = $request->user()->partner->rescues()->where('rescues.code', $code)->first();

        if (! $rescue) {
            throw ValidationException::withMessages(['code' => __('messages.code_unknown')]);
        }

        return redirect()->route('partner.pickups.show', $rescue);
    }

    public function show(Rescue $rescue): View
    {
        $this->authorize('handOver', $rescue);

        return view('partner.pickup', ['rescue' => $rescue->load('listing', 'user')]);
    }

    public function collect(Rescue $rescue, RescueService $rescues): RedirectResponse
    {
        $this->authorize('handOver', $rescue);
        $rescues->collect($rescue);

        return redirect()->route('partner.dashboard')->with('success', __('messages.collected', ['name' => $rescue->user->name]));
    }
}
