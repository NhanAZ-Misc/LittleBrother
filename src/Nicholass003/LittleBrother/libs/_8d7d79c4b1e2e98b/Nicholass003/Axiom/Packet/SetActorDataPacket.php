<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_8d7d79c4b1e2e98b\Nicholass003\Axiom\Packet;

use Nicholass003\LittleBrother\libs\_8d7d79c4b1e2e98b\Nicholass003\Axiom\Data\PacketRecipient;
use Nicholass003\LittleBrother\libs\_8d7d79c4b1e2e98b\Nicholass003\Axiom\Data\Type\MetadataEntry;
use Nicholass003\LittleBrother\libs\_8d7d79c4b1e2e98b\Nicholass003\Axiom\Data\Type\PropertySyncData;

class SetActorDataPacket implements Packet{

    public const ID = PacketIds::SET_ACTOR_DATA;
    public const RECIPIENT = PacketRecipient::BOTH;

    public int $actorRuntimeId;

    /** @var MetadataEntry[] */
    public array $metadata = [];

    public PropertySyncData $syncedProperties;

    public int $tick;
}