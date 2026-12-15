<?php

namespace App\Http\Controllers\Partner;

use App\Http\Controllers\Controller;
use App\Http\Requests\ListingRequest;
use App\Models\Listing;
use App\Services\RescueService;
use App\Support\ListingPhoto;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class ListingController extends Controller
{
    public function index(Request $request): View
    {
        return view('partner.listings.index', [
            'listings' => $request->user()->partner->listings()->latest('pickup_from')->latest('id')->paginate(12),
        ]);
    }

    public function create(Request $request): View
    {
        // "List again" starts from an earlier listing, without its times or photo.
        $source = $request->user()->partner->listings()->find($request->integer('from'));

        return view('partner.listings.form', [
            'listing' => $source?->replicate(['pickup_from', 'pickup_until', 'photo_path', 'withdrawn_at']) ?? new Listing,
        ]);
    }

    public function store(ListingRequest $request): RedirectResponse
    {
        $listing = $request->user()->partner->listings()->make($request->details());
        $listing->portions_left = $listing->portions;

        if ($request->hasFile('photo')) {
            $listing->photo_path = ListingPhoto::store($request->file('photo'));
        }

        $listing->save();

        return redirect()->route('partner.listings.show', $listing)->with('success', __('messages.listing_created'));
    }

    public function show(Listing $listing): View
    {
        $this->authorize('manage', $listing);

        return view('partner.listings.show', [
            'listing' => $listing,
            'rescues' => $listing->rescues()->with('user', 'listing')->orderBy('status')->latest()->get()
                ->sortBy(fn ($rescue) => $rescue->status->value !== 'reserved'),
        ]);
    }

    public function edit(Listing $listing): View
    {
        $this->authorize('change', $listing);

        return view('partner.listings.form', ['listing' => $listing]);
    }

    public function update(ListingRequest $request, Listing $listing): RedirectResponse
    {
        $this->authorize('change', $listing);
        $details = $request->details();
        $oldPhoto = $listing->photo_path;
        $photo = $request->hasFile('photo') ? ListingPhoto::store($request->file('photo')) : $oldPhoto;

        DB::transaction(function () use ($listing, $details, $photo) {
            // Someone may have reserved since the form was opened.
            $locked = Listing::whereKey($listing->id)->lockForUpdate()->firstOrFail();
            $this->authorize('change', $locked);
            $taken = $locked->portionsTaken();

            if ($details['portions'] < $taken) {
                throw ValidationException::withMessages(['portions' => trans_choice('messages.portions_taken', $taken)]);
            }

            if ($taken) {
                unset($details['pickup_from'], $details['pickup_until']);
            }

            $locked->fill($details);
            $locked->portions_left = $locked->portions - $taken;
            $locked->photo_path = $photo;
            $locked->save();
        });

        if ($oldPhoto && $photo !== $oldPhoto) {
            Storage::disk(config('foodbridge.photo_disk'))->delete($oldPhoto);
        }

        return redirect()->route('partner.listings.show', $listing)->with('success', __('messages.saved'));
    }

    public function withdraw(Listing $listing, RescueService $rescues): RedirectResponse
    {
        $this->authorize('manage', $listing);
        $rescues->withdraw($listing);

        return redirect()->route('partner.listings.show', $listing)->with('success', __('messages.listing_withdrawn'));
    }
}
