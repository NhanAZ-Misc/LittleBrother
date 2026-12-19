<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_8d7d79c4b1e2e98b\Nicholass003\Axiom\Packet;

use Nicholass003\LittleBrother\libs\_8d7d79c4b1e2e98b\Nicholass003\Axiom\Data\PacketRecipient;
use Nicholass003\LittleBrother\libs\_8d7d79c4b1e2e98b\Nicholass003\Axiom\Enum\GameMode;

class UpdatePlayerGameTypePacket implements Packet{

    public const ID = PacketIds::UPDATE_PLAYER_GAME_TYPE;
    public const RECIPIENT = PacketRecipient::CLIENT;

    public GameMode $gameMode;
    public int $playerActorUniqueId;
    public int $tick;
}