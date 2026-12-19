<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_8d7d79c4b1e2e98b\Nicholass003\Axiom\Enum;

enum PositionTrackingAction : int{

    case UNKNOWN = -1;
    case UPDATE = 0;
    case DESTROY = 1;
    case NOT_FOUND = 2;

    public static function safe(int $value) : self{
        return self::tryFrom($value) ?? self::UNKNOWN;
    }
}