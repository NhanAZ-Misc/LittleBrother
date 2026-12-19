<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_46ad321de306d6f7\Nicholass003\Axiom\Packet;

use Nicholass003\LittleBrother\libs\_46ad321de306d6f7\Nicholass003\Axiom\Data\PacketRecipient;

class DeathInfoPacket implements Packet{

    public const ID = PacketIds::DEATH_INFO;
    public const RECIPIENT = PacketRecipient::CLIENT;

    public string $causeAttackName;
    public array $messageList = [];
}