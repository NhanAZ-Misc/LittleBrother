<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_8d7d79c4b1e2e98b\Nicholass003\Axiom\Enum;

enum TextureShiftAction : int{

    case UNKNOWN = -1;
	case INVALID = 0;
	case INITIALIZE = 1;
	case START = 2;
	case SET_ENABLED = 3;
	case SYNC = 4;

    public static function safe(int $value) : self{
        return self::tryFrom($value) ?? self::UNKNOWN;
    }
}