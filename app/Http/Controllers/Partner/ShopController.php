<?php

namespace App\Http\Controllers\Partner;

use App\Http\Controllers\Controller;
use App\Http\Requests\ShopRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ShopController extends Controller
{
    public function edit(Request $request): View
    {
        return view('partner.shop', ['partner' => $request->user()->partner]);
    }

    public function update(ShopRequest $request): RedirectResponse
    {
        $request->user()->partner->update(ShopRequest::columns($request->validated()));

        return back()->with('success', __('messages.saved'));
    }
}
