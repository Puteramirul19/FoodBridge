<?php

namespace App\Support;

class PickupCode
{
    // No 0/O, 1/I/L and similar: codes are read out loud and typed.
    private const ALPHABET = 'ACDEFGHJKMNPQRTUVWXY34679';

    public static function random(): string
    {
        $code = '';

        for ($i = 0; $i < 6; $i++) {
            $code .= self::ALPHABET[random_int(0, strlen(self::ALPHABET) - 1)];
        }

        return $code;
    }
}
