<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_8d7d79c4b1e2e98b\Nicholass003\Axiom\Data\Type\Biome\ChunkGen;

class BiomeCappedSurfaceData{

    /**
     * @param list<int> $floorBlocks
     * @param list<int> $ceilingBlocks
     */
    public function __construct(
        public readonly array $floorBlocks,
        public readonly array $ceilingBlocks,
        public readonly ?int $seaBlock,
        public readonly ?int $foundationBlock,
        public readonly ?int $beachBlock,
    ){}
}