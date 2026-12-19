<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_8d7d79c4b1e2e98b\Nicholass003\Axiom\Enum;

/** @since v2225 */
enum AudioContentPlaybackType : int{
    use OrdinalEnumTrait;

    case MUSIC = 0;
    case SOUND = 1;
    /** @since v2259 */
    case CONCURRENT_MUSIC = 2;
}