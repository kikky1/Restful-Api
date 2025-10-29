<?php

namespace App\Enums;

use App\Traits\EnumOptions;

enum TransactionStatus: string
{
   use EnumOptions;
   
   case PENDING   = 'pending';
   case APPROVED  = 'approved';
   case CANCELLED = 'cancelled';

   public static function values(): array
   {
        return array_column(self::cases(), 'value');
   }
}