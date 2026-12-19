<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_b54a06392b6b6455\Nicholass003\Axiom\Packet;

use Nicholass003\LittleBrother\libs\_b54a06392b6b6455\Nicholass003\Axiom\Data\PacketRecipient;

class ServerToClientHandshakePacket implements Packet{

    public const ID = PacketIds::SERVER_TO_CLIENT_HANDSHAKE;
    public const RECIPIENT = PacketRecipient::CLIENT;

    public string $jwt;
}