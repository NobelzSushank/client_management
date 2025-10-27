<?php

namespace Modules\User\Enums;

enum UserStatusEnum: string
{
    case ACTIVE = 'active';
    case INACTIVE = 'inactive';
    
    public static function getAllValues(): array
    {
        return array_column(self::cases(), 'value');
    }
}