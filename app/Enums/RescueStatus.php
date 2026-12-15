<?php

namespace App\Enums;

enum RescueStatus: string
{
    case Reserved = 'reserved';
    case Collected = 'collected';
    case Cancelled = 'cancelled';

    /**
     * Never stored. A reservation counts as missed once the pickup window has
     * closed; see Rescue::state(). The shop can still confirm it late.
     */
    case Missed = 'missed';

    public function label(): string
    {
        return __('enums.rescue_status.'.$this->value);
    }

    public function tone(): string
    {
        return match ($this) {
            self::Reserved => 'amber',
            self::Collected => 'green',
            self::Cancelled => 'grey',
            self::Missed => 'red',
        };
    }
}
