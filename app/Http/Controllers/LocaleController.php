<?php

namespace App\Http\Controllers;

use App\Services\DemoService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class LocaleController extends Controller
{
    public function __invoke(Request $request): RedirectResponse
    {
        $locale = $request->validate(['locale' => ['required', Rule::in(array_keys(config('foodbridge.locales')))]])['locale'];

        $request->session()->put('locale', $locale);

        // Demo accounts are shared, so there the choice stays with the visitor.
        if (! DemoService::enabled()) {
            $request->user()?->update(['locale' => $locale]);
        }

        return back();
    }
}
