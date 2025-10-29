<?php

namespace App\Enums;

use App\Traits\EnumOptions;

enum Status: string
{
    use EnumOptions;
   
    case ACTIVE   = 'active';
    case NOT_ACTIVE   = 'not_active';

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }

}
