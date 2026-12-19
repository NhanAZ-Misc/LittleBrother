<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_46ad321de306d6f7\Nicholass003\Axiom\Data\Type;

/** @since v2225 */
final class PlayerPartyInfo{

    public function __construct(
        public readonly string $partyId,
        public readonly bool $partyLeader
    ){}
}