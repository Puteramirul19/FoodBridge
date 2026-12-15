<?php

namespace App\Enums;

/** Worked out by Listing::state(), never stored. */
enum ListingState: string
{
    case Open = 'open';
    case Full = 'full';
    case Ended = 'ended';
    case Withdrawn = 'withdrawn';

    public function label(): string
    {
        return __('enums.listing_state.'.$this->value);
    }

    public function tone(): string
    {
        return match ($this) {
            self::Open => 'green',
            self::Full => 'amber',
            self::Ended => 'grey',
            self::Withdrawn => 'red',
        };
    }
}
