<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_8d7d79c4b1e2e98b\Nicholass003\Axiom\Packet;

use Nicholass003\LittleBrother\libs\_8d7d79c4b1e2e98b\Nicholass003\Axiom\Data\PacketRecipient;

class NetworkStackLatencyPacket implements Packet{

    public const ID = PacketIds::NETWORK_STACK_LATENCY;
    public const RECIPIENT = PacketRecipient::BOTH;

    public int $timestamp;
    public bool $needResponse;
}