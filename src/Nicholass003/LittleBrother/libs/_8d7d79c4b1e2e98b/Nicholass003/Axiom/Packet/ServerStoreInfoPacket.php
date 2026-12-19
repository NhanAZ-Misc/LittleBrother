<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_8d7d79c4b1e2e98b\Nicholass003\Axiom\Packet;

use Nicholass003\LittleBrother\libs\_8d7d79c4b1e2e98b\Nicholass003\Axiom\Data\PacketRecipient;
use Nicholass003\LittleBrother\libs\_8d7d79c4b1e2e98b\Nicholass003\Axiom\Data\Type\ClientStoreEntrypointConfig;

/** @since v975 */
class ServerStoreInfoPacket implements Packet{

    public const ID = PacketIds::SERVER_STORE_INFO;
    public const RECIPIENT = PacketRecipient::CLIENT;

    public ?ClientStoreEntrypointConfig $clientStoreEntrypointConfig = null;
}