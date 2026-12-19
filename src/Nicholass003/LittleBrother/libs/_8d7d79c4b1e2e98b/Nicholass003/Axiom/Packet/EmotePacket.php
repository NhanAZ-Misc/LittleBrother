<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_8d7d79c4b1e2e98b\Nicholass003\Axiom\Packet;

use Nicholass003\LittleBrother\libs\_8d7d79c4b1e2e98b\Nicholass003\Axiom\Data\PacketRecipient;
use Nicholass003\LittleBrother\libs\_8d7d79c4b1e2e98b\Nicholass003\Axiom\Data\Type\EmoteFlags;

class EmotePacket implements Packet{

    public const ID = PacketIds::EMOTE;
    public const RECIPIENT = PacketRecipient::BOTH;

    public int $actorRuntimeId;
    public string $emoteId;
    public int $emoteLengthTicks;
    public string $xboxUserId;
    public string $platformChatId;
    public EmoteFlags $flags;
}