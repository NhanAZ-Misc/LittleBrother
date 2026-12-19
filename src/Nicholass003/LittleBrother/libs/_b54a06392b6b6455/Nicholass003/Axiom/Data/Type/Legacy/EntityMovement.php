<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_b54a06392b6b6455\Nicholass003\Axiom\Data\Type\Legacy;

/** @since v41 */
class EntityMovement{

    public function __construct(
        public readonly int $eid,
        public readonly float $x,
        public readonly float $y,
        public readonly float $z,
        public readonly float $yaw,
        public readonly float $headYaw,
        public readonly float $pitch
    ){}
}