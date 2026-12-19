<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_8d7d79c4b1e2e98b\Nicholass003\Axiom\Enum;

enum GraphicsMode : int{

    case UNKNOWN = -1;
    case SIMPLE = 0;
    case FANCY = 1;
    case ADVANCED = 2;
    case RAY_TRACED = 3;

    public static function safe(int $value) : self{
        return self::tryFrom($value) ?? self::UNKNOWN;
    }
}