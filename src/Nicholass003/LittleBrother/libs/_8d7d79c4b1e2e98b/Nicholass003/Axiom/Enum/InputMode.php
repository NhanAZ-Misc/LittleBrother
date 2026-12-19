<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_8d7d79c4b1e2e98b\Nicholass003\Axiom\Enum;

enum InputMode : int{

    case MOUSE_KEYBOARD = 1;
    case TOUCHSCREEN = 2;
    case GAME_PAD = 3;

    /** @deprecated v859 */
    case MOTION_CONTROLLER = 4;

    /** @since v2259 */
    case GAME_PAD_AND_MOUSE = 5;

    public static function safe(int $value) : self{
        return self::tryFrom($value) ?? self::MOUSE_KEYBOARD;
    }
}