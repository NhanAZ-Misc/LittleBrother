<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_8d7d79c4b1e2e98b\Nicholass003\Axiom\Packet;

use Nicholass003\LittleBrother\libs\_8d7d79c4b1e2e98b\Nicholass003\Axiom\Data\PacketRecipient;
use Nicholass003\LittleBrother\libs\_8d7d79c4b1e2e98b\Nicholass003\Axiom\Enum\SimpleEventType;

class SimpleEventPacket implements Packet{

    public const ID = PacketIds::SIMPLE_EVENT;
    public const RECIPIENT = PacketRecipient::CLIENT;

    public SimpleEventType $eventType;
}