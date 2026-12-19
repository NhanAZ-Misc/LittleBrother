<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_8d7d79c4b1e2e98b\Nicholass003\Axiom\Packet;

use Nicholass003\LittleBrother\libs\_8d7d79c4b1e2e98b\Nicholass003\Axiom\Data\PacketRecipient;
use Nicholass003\LittleBrother\libs\_8d7d79c4b1e2e98b\Nicholass003\Axiom\Data\Type\Vec3;

class RespawnPacket implements Packet{

    public const ID = PacketIds::RESPAWN;
    public const RECIPIENT = PacketRecipient::BOTH;

    public Vec3 $position;
    public int $respawnState;
    public int $actorRuntimeId;
}