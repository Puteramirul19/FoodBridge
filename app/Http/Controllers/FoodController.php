<?php

namespace App\Http\Controllers;

use App\Enums\Diet;
use App\Enums\FoodCategory;
use App\Enums\RescueStatus;
use App\Models\Listing;
use App\Models\Partner;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FoodController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->string('q')->trim()->limit(100, '')->toString();
        $area = $request->string('area')->toString();
        $category = FoodCategory::tryFrom($request->string('category')->toString());
        $diet = Diet::tryFrom($request->string('diet')->toString());

        return view('food.index', [
            'listings' => Listing::available()->with('partner')
                ->when($category, fn ($query) => $query->where('category', $category))
                ->when($diet, fn ($query) => $query->whereJsonContains('diets', $diet->value))
                ->when($area !== '', fn ($query) => $query->whereRelation('partner', 'area', $area))
                ->when($search !== '', fn ($query) => $query->where(fn ($match) => $match
                    ->whereLike('title', "%{$search}%")
                    ->orWhereLike('description', "%{$search}%")
                    ->orWhereHas('partner', fn ($partner) => $partner->whereLike('name', "%{$search}%"))))
                ->orderBy('pickup_until')->orderBy('id')
                ->paginate(12)->withQueryString(),
            'areas' => Partner::visible()->distinct()->orderBy('area')->pluck('area'),
            'search' => $search,
            'area' => $area,
            'category' => $category,
            'diet' => $diet,
        ]);
    }

    public function show(Request $request, Listing $listing): View
    {
        // Ended listings stay readable, so shared links explain themselves.
        abort_unless($listing->partner->isVisible(), 404);

        return view('food.show', [
            'listing' => $listing,
            'mine' => $request->user()?->rescues()->whereBelongsTo($listing)
                ->where('status', '!=', RescueStatus::Cancelled)->first(),
        ]);
    }

    public function shop(Partner $partner): View
    {
        abort_unless($partner->isVisible(), 404);

        return view('food.shop', [
            'partner' => $partner,
            'listings' => $partner->listings()->available()->with('partner')->orderBy('pickup_until')->get(),
            'portions' => (int) $partner->rescues()->where('rescues.status', RescueStatus::Collected)->sum('rescues.portions'),
        ]);
    }
}
