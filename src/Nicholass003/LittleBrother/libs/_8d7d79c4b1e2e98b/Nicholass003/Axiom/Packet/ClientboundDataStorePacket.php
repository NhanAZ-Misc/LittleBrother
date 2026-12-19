<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_8d7d79c4b1e2e98b\Nicholass003\Axiom\Packet;

use Nicholass003\LittleBrother\libs\_8d7d79c4b1e2e98b\Nicholass003\Axiom\Data\PacketRecipient;
use Nicholass003\LittleBrother\libs\_8d7d79c4b1e2e98b\Nicholass003\Axiom\Data\Type\DataStore\DataStore;

/** @since v859 */
class ClientboundDataStorePacket implements Packet{

    public const ID = PacketIds::CLIENTBOUND_DATA_STORE;
    public const RECIPIENT = PacketRecipient::CLIENT;

    /** @var list<DataStore> */
    public array $values = [];
}