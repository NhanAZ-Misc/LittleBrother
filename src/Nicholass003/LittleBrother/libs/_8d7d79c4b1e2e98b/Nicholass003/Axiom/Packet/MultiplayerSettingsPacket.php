<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_8d7d79c4b1e2e98b\Nicholass003\Axiom\Packet;

use Nicholass003\LittleBrother\libs\_8d7d79c4b1e2e98b\Nicholass003\Axiom\Data\PacketRecipient;
use Nicholass003\LittleBrother\libs\_8d7d79c4b1e2e98b\Nicholass003\Axiom\Enum\MultiplayerSettingsAction;

class MultiplayerSettingsPacket implements Packet{

    public const ID = PacketIds::MULTIPLAYER_SETTINGS;
    public const RECIPIENT = PacketRecipient::BOTH;

    public MultiplayerSettingsAction $action;
}