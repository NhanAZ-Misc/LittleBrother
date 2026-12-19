<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_8d7d79c4b1e2e98b\Nicholass003\Axiom\Packet;

use Nicholass003\LittleBrother\libs\_8d7d79c4b1e2e98b\Nicholass003\Axiom\Data\PacketRecipient;
use Nicholass003\LittleBrother\libs\_8d7d79c4b1e2e98b\Nicholass003\Axiom\Data\Type\Vec3;

class SetActorMotionPacket implements Packet{

    public const ID = PacketIds::SET_ACTOR_MOTION;
    public const RECIPIENT = PacketRecipient::CLIENT;

    public int $actorRuntimeId;
    public Vec3 $motion;
    public int $tick;
}