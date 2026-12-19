<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_8d7d79c4b1e2e98b\Nicholass003\Axiom\Packet;

use Nicholass003\LittleBrother\libs\_8d7d79c4b1e2e98b\Nicholass003\Axiom\Data\PacketRecipient;

class PhotoTransferPacket implements Packet{

    public const ID = PacketIds::PHOTO_TRANSFER;
    public const RECIPIENT = PacketRecipient::CLIENT;

    public string $photoName;
    public string $photoData;
    public string $bookId;
    public int $type;
    public int $sourceType;
    public int $ownerActorUniqueId; // Signed long
    public string $newPhotoName;
}