<?php

namespace app\enums;

enum RequestStatus: string
{
    case NEW = 'new';
    case PENDING = 'pending';
    case PENDING_FAILED = 'pending_failed';
    case APPROVED = 'approved';
    case DECLINED = 'declined';

    public static function getValues(): array
    {
        return array_map(static fn($status) => $status->value, self::cases());
    }
}
