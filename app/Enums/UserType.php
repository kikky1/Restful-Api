<?php

namespace App\Enums;

use App\Traits\EnumOptions;

enum UserType: string
{
    use EnumOptions;

    case ADMIN     = 'admin';
    case MEMBER    = 'member';
    case CUSTOMER  = 'customer';

    public static function values()
    {
        return array_column( self::cases(), 'value');
    }
}
