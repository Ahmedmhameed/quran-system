<?php

namespace App\Enums\Complaints;

enum ComplaintsStatus: string
{
    case New = "new";
    case InProgress = "in_progress";
    case Closed = "closed";

    public function label(): string
    {
        return match ($this) {
            self::New => 'new',
            self::InProgress => 'in_progress',
            self::Closed => 'Closed',
        };
    }

    public function isFinal(): bool
    {
        return $this === self::Closed;
    }
}
