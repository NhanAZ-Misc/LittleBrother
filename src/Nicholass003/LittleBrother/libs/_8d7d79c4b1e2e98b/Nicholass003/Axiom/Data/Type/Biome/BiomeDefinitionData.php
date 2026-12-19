<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_8d7d79c4b1e2e98b\Nicholass003\Axiom\Data\Type\Biome;

use Nicholass003\LittleBrother\libs\_8d7d79c4b1e2e98b\Nicholass003\Axiom\Data\Type\Biome\ChunkGen\BiomeDefinitionChunkGenData;

class BiomeDefinitionData{

    /**
     * @param list<int>|null $tagIndexes
     */
    public function __construct(
        public readonly int $nameIndex,
        public readonly int $id,
        public readonly float $temperature,
        public readonly float $downfall,
        public readonly float $foliageSnow,
        public readonly float $depth,
        public readonly float $scale,
        public readonly int $mapWaterColor, // ARGB
        public readonly bool $hasRain,
        public readonly ?array $tagIndexes,
        public readonly ?BiomeDefinitionChunkGenData $chunkGenData
    ){}
}