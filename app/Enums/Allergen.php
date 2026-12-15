<?php

namespace App\Enums;

enum Allergen: string
{
    case Nuts = 'nuts';
    case Dairy = 'dairy';
    case Egg = 'egg';
    case Gluten = 'gluten';
    case Seafood = 'seafood';
    case Soy = 'soy';

    public function label(): string
    {
        return __('enums.allergen.'.$this->value);
    }
}
