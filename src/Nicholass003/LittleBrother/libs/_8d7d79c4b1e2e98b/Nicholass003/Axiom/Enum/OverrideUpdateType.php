<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_8d7d79c4b1e2e98b\Nicholass003\Axiom\Enum;

enum OverrideUpdateType : int{

    case UNKNOWN = -1;
    case CLEAR_OVERRIDES = 0;
    case REMOVE_OVERRIDE = 1;
    case SET_INT_OVERRIDE = 2;
    case SET_FLOAT_OVERRIDE = 3;

    public static function safe(int $value) : self{
        return self::tryFrom($value) ?? self::UNKNOWN;
    }
}