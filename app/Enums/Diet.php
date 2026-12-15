<?php

namespace App\Enums;

enum Diet: string
{
    case HalalCertified = 'halal';
    case NoPork = 'no_pork';
    case Vegetarian = 'vegetarian';

    public function label(): string
    {
        return __('enums.diet.'.$this->value);
    }
}
