<?php

namespace App\Enums;

use App\Traits\EnumOptions;

enum AdminRoles: string
{
    use EnumOptions;

    case SUPER_ADMIN        = 'super_admin';
    case FINANCE_MANAGER    = 'finance_manager';
     case REGIONAL_MANAGER  = 'regional_manager';
    case MANAGER            = 'manager';
    case CREDIT_OFFICER     = 'credit_officer';

    public static function values(): array
    {
       return array_column( self::cases(), 'value');
    }
}
