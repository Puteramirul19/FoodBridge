<?php

namespace App\Enums;

enum PartnerType: string
{
    case Bakery = 'bakery';
    case Restaurant = 'restaurant';
    case Cafe = 'cafe';
    case Caterer = 'caterer';
    case Grocer = 'grocer';
    case Community = 'community';

    public function label(): string
    {
        return __('enums.partner_type.'.$this->value);
    }
}
