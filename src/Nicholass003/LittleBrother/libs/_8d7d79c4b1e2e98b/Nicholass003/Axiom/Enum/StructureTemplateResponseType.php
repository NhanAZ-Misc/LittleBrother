<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_8d7d79c4b1e2e98b\Nicholass003\Axiom\Enum;

enum StructureTemplateResponseType : int{

    case UNKNOWN = -1;
    case FAILURE = 0;
    case EXPORT = 1;
    case QUERY = 2;

    public static function safe(int $value) : self{
        return self::tryFrom($value) ?? self::UNKNOWN;
    }
}