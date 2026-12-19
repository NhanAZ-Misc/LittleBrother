<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_b54a06392b6b6455\Nicholass003\Axiom\Enum;

/** @since v2225 */
enum EmoteType : int{
    use OrdinalEnumTrait;

    case STANDING = 0;
    case RIDING = 1;
    case LAYING = 2;
}