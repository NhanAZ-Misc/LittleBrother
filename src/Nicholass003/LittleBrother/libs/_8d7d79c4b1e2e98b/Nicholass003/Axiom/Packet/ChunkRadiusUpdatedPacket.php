<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_8d7d79c4b1e2e98b\Nicholass003\Axiom\Packet;

use Nicholass003\LittleBrother\libs\_8d7d79c4b1e2e98b\Nicholass003\Axiom\Data\PacketRecipient;

class ChunkRadiusUpdatedPacket implements Packet{

    public const ID = PacketIds::CHUNK_RADIUS_UPDATED;
    public const RECIPIENT = PacketRecipient::CLIENT;

    public int $radius;
}