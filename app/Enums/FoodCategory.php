<?php

namespace App\Enums;

enum FoodCategory: string
{
    case Bakery = 'bakery';
    case Meals = 'meals';
    case Produce = 'produce';
    case Pantry = 'pantry';
    case Dairy = 'dairy';
    case Other = 'other';

    public function label(): string
    {
        return __('enums.category.'.$this->value);
    }
}
