<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_b54a06392b6b6455\Nicholass003\Axiom\Packet;

use Nicholass003\LittleBrother\libs\_b54a06392b6b6455\Nicholass003\Axiom\Data\PacketRecipient;
use Nicholass003\LittleBrother\libs\_b54a06392b6b6455\Nicholass003\Axiom\Data\Type\ClientStoreEntrypointConfig;

/** @since v975 */
class ServerStoreInfoPacket implements Packet{

    public const ID = PacketIds::SERVER_STORE_INFO;
    public const RECIPIENT = PacketRecipient::CLIENT;

    public ?ClientStoreEntrypointConfig $clientStoreEntrypointConfig = null;
}