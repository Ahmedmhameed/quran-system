<?php

namespace App\Enums\Circles;

enum CircleStatus: string
{
    case Active = "active";
    case Paused = "paused";
    case Closed = "closed";

    public function label(): string
    {
        return match ($this) {
            self::Active => 'active',
            self::Paused => 'paused',
            self::Closed => 'Closed',
        };
    }

    public function isFinal(): bool
    {
        return $this === self::Closed;
    }
}
