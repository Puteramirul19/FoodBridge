<?php

namespace App\Enums;

enum Role: string
{
    case Rescuer = 'rescuer';
    case Partner = 'partner';
    case Admin = 'admin';

    public function label(): string
    {
        return __('enums.role.'.$this->value);
    }
}
