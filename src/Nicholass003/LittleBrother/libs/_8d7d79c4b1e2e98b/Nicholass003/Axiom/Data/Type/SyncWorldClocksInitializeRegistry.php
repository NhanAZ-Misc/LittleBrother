<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_8d7d79c4b1e2e98b\Nicholass003\Axiom\Data\Type;

use Nicholass003\LittleBrother\libs\_8d7d79c4b1e2e98b\Nicholass003\Axiom\Enum\SyncWorldClocksType;

class SyncWorldClocksInitializeRegistry extends SyncWorldClocksPayload{

    public function __construct(
        public readonly array $clocks
    ){
        parent::__construct(SyncWorldClocksType::INITIALIZE_REGISTRY);
    }
}