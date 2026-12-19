<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_8d7d79c4b1e2e98b\Nicholass003\Axiom\Packet;

use Nicholass003\LittleBrother\libs\_8d7d79c4b1e2e98b\Nicholass003\Axiom\Data\PacketRecipient;

class SetDisplayObjectivePacket implements Packet{

    public const ID = PacketIds::SET_DISPLAY_OBJECTIVE;
    public const RECIPIENT = PacketRecipient::CLIENT;

    public string $displaySlot;
    public string $objectiveName;
    public string $displayName;
    public string $criteriaName;
    public int $sortOrder;
}