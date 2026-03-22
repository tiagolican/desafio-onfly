<?php

namespace App\Enums;

enum TravelRequestStatus: string
{
    case REQUESTED = 'requested';
    case APPROVED = 'approved';
    case CANCELED = 'canceled';

    public function canTransitionTo(self $newStatus): bool
    {
        return match ($this) {
            self::REQUESTED => in_array($newStatus, [self::APPROVED, self::CANCELED]),
            self::APPROVED => false,
            self::CANCELED => false,
        };
    }
}
