<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_8d7d79c4b1e2e98b\Nicholass003\Axiom\Packet;

use Nicholass003\LittleBrother\libs\_8d7d79c4b1e2e98b\Nicholass003\Axiom\Data\PacketRecipient;
use Nicholass003\LittleBrother\libs\_8d7d79c4b1e2e98b\Nicholass003\Axiom\Data\Type\SubChunk\SubChunkPosition;
use Nicholass003\LittleBrother\libs\_8d7d79c4b1e2e98b\Nicholass003\Axiom\Data\Type\SubChunk\SubChunkPositionOffset;

class SubChunkRequestPacket implements Packet{

    public const ID = PacketIds::SUB_CHUNK_REQUEST;
    public const RECIPIENT = PacketRecipient::SERVER;

    public int $dimension;
    public SubChunkPosition $basePosition;
    /** @var list<SubChunkPositionOffset> */
    public array $entries = [];
}