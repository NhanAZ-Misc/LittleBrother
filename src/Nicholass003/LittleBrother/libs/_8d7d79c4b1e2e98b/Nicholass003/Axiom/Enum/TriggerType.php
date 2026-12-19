<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_8d7d79c4b1e2e98b\Nicholass003\Axiom\Enum;

enum TriggerType : int{

    case INVALID = -1;
    case UNKNOWN = 0;
    case PLAYER_INPUT = 1;
    case SIMULATION_TICK = 2;

    public static function safe(int $value) : self{
        return self::tryFrom($value) ?? self::INVALID;
    }
}