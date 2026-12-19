<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_8d7d79c4b1e2e98b\Nicholass003\Axiom\Enum;

/** @since v2259 */
enum MusicPlaybackState : string{

    case LOCAL = "local";
    case ONLINE = "online";
    case NOT_FOUND = "notfound";
    case PENDING = "pending";
}