<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_8d7d79c4b1e2e98b\Nicholass003\Axiom\Enum;

enum PlayerPermissions : int{

    case UNKNOWN = -1;
    case VISITOR = 0;
    case MEMBER = 1;
    case OPERATOR = 2;
    case CUSTOM = 3;

    public static function safe(int $value) : self{
        return self::tryFrom($value) ?? self::UNKNOWN;
    }
}