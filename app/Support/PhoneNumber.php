<?php

namespace App\Support;

class PhoneNumber
{
    public const RULE = 'regex:/^\+?[0-9][0-9\s\-]{7,18}$/';

    /** Digits with the Malaysian country code, e.g. 60123456789. */
    public static function normalise(string $value): string
    {
        $digits = preg_replace('/\D/', '', $value);

        return match (true) {
            str_starts_with($digits, '60') => $digits,
            str_starts_with($digits, '0') => '6'.$digits,
            str_starts_with($digits, '1') && in_array(strlen($digits), [9, 10], true) => '60'.$digits,
            default => $digits,
        };
    }
}
