<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_b54a06392b6b6455\Nicholass003\Axiom\Data\Type;

use Nicholass003\LittleBrother\libs\_b54a06392b6b6455\Nicholass003\Axiom\Enum\NoiseAlignmentType;

final class NoiseAlignment{

    public function __construct(
        public readonly NoiseAlignmentType $type,
        public readonly int $value
    ){}
}