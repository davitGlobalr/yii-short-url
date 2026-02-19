<?php

namespace Enums;

enum Status: int
{
    case PENDING = 0;
    case APPROVED = 1;
    case REJECTED = 2;

    public function label(): string
    {
        return match ($this) {
            self::PENDING => 'Pending',
            self::APPROVED => 'Approved',
            self::REJECTED => 'Rejected',
        };
    }

    public static function getLabel(int $value): string
    {
        $case = self::tryFrom($value);
        return $case !== null ? $case->label() : (string) $value;
    }
}