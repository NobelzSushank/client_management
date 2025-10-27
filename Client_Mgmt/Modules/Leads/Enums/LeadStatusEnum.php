<?php

namespace Modules\Leads\Enums;

enum LeadStatusEnum: string
{
    case NEW = 'new';
    case ATTEMPTED = 'attempted';
    case NOTATTEMPTED = 'not_attempted';
    case WORKING = 'working';
    case CONTACTED = 'contacted';
    case QUALIFIED = 'qualified';
    case DISQUALIFIED = 'disqualified';
    
    public static function getAllValues(): array
    {
        return array_column(self::cases(), 'value');
    }
}