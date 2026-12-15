<?php

namespace App\Support;

use App\Enums\RescueStatus;
use Illuminate\Contracts\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

class MonthlyTotals
{
    /**
     * Portions collected in each of the last six months, oldest first.
     * Grouped in PHP so it works on any database.
     *
     * @return Collection<int, array{label: string, value: int}>
     */
    public static function portions(Builder $rescues): Collection
    {
        $start = today()->startOfMonth()->subMonths(5);

        $totals = $rescues->where('rescues.status', RescueStatus::Collected)
            ->where('rescues.closed_at', '>=', $start)
            ->get(['rescues.closed_at', 'rescues.portions'])
            ->groupBy(fn ($rescue) => $rescue->closed_at->format('Y-m'))
            ->map->sum('portions');

        return collect(range(0, 5))->map(function (int $offset) use ($start, $totals) {
            $month = $start->copy()->addMonths($offset);

            return ['label' => $month->translatedFormat('M'), 'value' => (int) $totals->get($month->format('Y-m'), 0)];
        });
    }
}
