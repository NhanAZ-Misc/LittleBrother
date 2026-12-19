<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_8d7d79c4b1e2e98b\Nicholass003\Axiom\Enum;

enum AnimateAction : int{

    case UNKNOWN = 0;
    case SWING_ARM = 1;
    case WAKE_UP = 3;
    case CRITICAL_HIT = 4;
    case MAGIC_CRITICAL_HIT = 5;

    /** @deprecated v898 */
    case ROW_RIGHT = 128;
    /** @deprecated v898 */
    case ROW_LEFT = 129;

    public static function safe(int $value) : self{
        return self::tryFrom($value) ?? self::UNKNOWN;
    }
}