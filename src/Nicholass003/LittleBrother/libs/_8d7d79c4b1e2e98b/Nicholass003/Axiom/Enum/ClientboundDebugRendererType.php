<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_8d7d79c4b1e2e98b\Nicholass003\Axiom\Enum;

enum ClientboundDebugRendererType : int{

    case UNKNOWN = -1;
    case CLEAR = 1;
    case ADD_CUBE = 2;

    public static function safe(int $value) : self{
        return self::tryFrom($value) ?? self::UNKNOWN;
    }

    public static function fromString(string $value) : self{
        return match($value){
            "cleardebugmarkers" => self::CLEAR,
            "adddebugmarkercube" => self::ADD_CUBE,
            default => self::UNKNOWN,
        };
    }

    public function toString() : string{
        return match($this){
            self::CLEAR => "cleardebugmarkers",
            self::ADD_CUBE => "adddebugmarkercube",
            self::UNKNOWN => "unknown",
        };
    }
}