<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_46ad321de306d6f7\Nicholass003\Axiom\Packet;

use Nicholass003\LittleBrother\libs\_46ad321de306d6f7\Nicholass003\Axiom\Data\PacketRecipient;

class PlayerFogPacket implements Packet{

    public const ID = PacketIds::PLAYER_FOG;
    public const RECIPIENT = PacketRecipient::CLIENT;

    public array $fogStack = [];
}