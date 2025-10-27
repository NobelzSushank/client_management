<?php

namespace Modules\Clients\Enums;

enum SalutationEnum: string
{
    case MR = 'Mr';
    case MRS = 'Mrs';
    case MS = 'Ms';
    case DR = 'Dr';
    
    public static function getAllValues(): array
    {
        return array_column(self::cases(), 'value');
    }
}