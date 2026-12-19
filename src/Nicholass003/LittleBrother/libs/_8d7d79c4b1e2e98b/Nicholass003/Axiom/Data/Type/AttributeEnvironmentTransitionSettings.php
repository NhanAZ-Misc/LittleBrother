<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_8d7d79c4b1e2e98b\Nicholass003\Axiom\Data\Type;

use Nicholass003\LittleBrother\libs\_8d7d79c4b1e2e98b\Nicholass003\Axiom\Enum\CameraSetInstructionEaseType;

/** @since v2225 */
final class AttributeEnvironmentTransitionSettings{

    public function __construct(
        public readonly int $totalTransitionTicks,
        public readonly int $currentTransitionTicks,
        public readonly CameraSetInstructionEaseType $easeType,
        public readonly string $clockName
    ){}
}