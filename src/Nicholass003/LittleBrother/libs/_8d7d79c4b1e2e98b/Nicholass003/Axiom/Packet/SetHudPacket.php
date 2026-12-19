<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_8d7d79c4b1e2e98b\Nicholass003\Axiom\Packet;

use Nicholass003\LittleBrother\libs\_8d7d79c4b1e2e98b\Nicholass003\Axiom\Data\PacketRecipient;
use Nicholass003\LittleBrother\libs\_8d7d79c4b1e2e98b\Nicholass003\Axiom\Enum\HudElement;
use Nicholass003\LittleBrother\libs\_8d7d79c4b1e2e98b\Nicholass003\Axiom\Enum\HudVisibility;

class SetHudPacket implements Packet{

    public const ID = PacketIds::SET_HUD;
    public const RECIPIENT = PacketRecipient::CLIENT;

    /** @var list<HudElement> */
    public array $hudElements = [];
    public HudVisibility $visibility;
}