<?php

namespace App\Enums;

enum ProductCategory: string
{
    case Thermal = 'thermal';
    case Refractory = 'refractory';
    case Acoustic = 'acoustic';
    case Accessories = 'accessories';

    public function label(): string
    {
        return match ($this) {
            self::Thermal => 'Thermal Insulation',
            self::Refractory => 'Refractory Materials',
            self::Acoustic => 'Acoustic Insulation',
            self::Accessories => 'Accessories',
        };
    }

    /** One-word label for filter tabs. */
    public function shortLabel(): string
    {
        return strtok($this->label(), ' ');
    }

    /** Badge shown on a product card. */
    public function badge(): string
    {
        return $this === self::Accessories ? 'Accessory' : $this->shortLabel();
    }
}
