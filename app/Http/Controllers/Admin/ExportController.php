<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Rescue;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ExportController extends Controller
{
    /** Every rescue as a spreadsheet, without personal contact details. */
    public function __invoke(Request $request): StreamedResponse
    {
        return response()->streamDownload(function () {
            $out = fopen('php://output', 'w');
            fwrite($out, "\u{FEFF}"); // Lets Excel read it as UTF-8.
            fputcsv($out, __('admin.export_columns'), escape: '');

            Rescue::with('listing.partner')->lazyById(500)->each(fn (Rescue $rescue) => fputcsv($out, array_map($this->safe(...), [
                $rescue->code, $rescue->listing->partner->name, $rescue->listing->partner->area, $rescue->listing->title,
                $rescue->listing->category->label(), $rescue->portions, $rescue->state()->label(),
                $rescue->listing->pickup_from->format('Y-m-d H:i'), $rescue->closed_at?->format('Y-m-d H:i'),
            ]), escape: ''));

            fclose($out);
        }, 'foodbridge-rescues-'.today()->format('Y-m-d').'.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    /** Stops spreadsheet apps running text that starts like a formula. */
    private function safe(mixed $value): mixed
    {
        return is_string($value) && preg_match('/^[=+\-@\t\r]/', $value) ? "'".$value : $value;
    }
}
