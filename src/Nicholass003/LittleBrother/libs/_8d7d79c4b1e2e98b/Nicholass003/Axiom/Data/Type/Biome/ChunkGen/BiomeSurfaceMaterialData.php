<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_8d7d79c4b1e2e98b\Nicholass003\Axiom\Data\Type\Biome\ChunkGen;

class BiomeSurfaceMaterialData{

    public function __construct(
        public readonly int $topBlock,
        public readonly int $midBlock,
        public readonly int $seaFloorBlock,
        public readonly int $foundationBlock,
        public readonly int $seaBlock,
        public readonly int $seaFloorDepth
    ){}
}