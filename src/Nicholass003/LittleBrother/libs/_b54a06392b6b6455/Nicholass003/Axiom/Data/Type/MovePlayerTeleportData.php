<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_b54a06392b6b6455\Nicholass003\Axiom\Data\Type;

final class MovePlayerTeleportData{

    public function __construct(
        public readonly int $cause,
        public readonly int $sourceActorType
    ){}
}