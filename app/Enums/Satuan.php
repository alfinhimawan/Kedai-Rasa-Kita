<?php

namespace App\Enums;

enum Satuan: string
{
    case Gram = 'g';
    case Mililiter = 'ml';
    case Pcs = 'pcs';

    public function label(): string
    {
        return $this->value;
    }
}
