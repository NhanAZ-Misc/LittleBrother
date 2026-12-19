<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_8d7d79c4b1e2e98b\Nicholass003\Axiom\Packet;

use Nicholass003\LittleBrother\libs\_8d7d79c4b1e2e98b\Nicholass003\Axiom\Data\PacketRecipient;
use Nicholass003\LittleBrother\libs\_8d7d79c4b1e2e98b\Nicholass003\Axiom\Enum\VirtualContainerCloseCause;
use Nicholass003\LittleBrother\libs\_8d7d79c4b1e2e98b\Nicholass003\Axiom\Enum\VirtualContainerCloseRequestKind;

/** @since v2259 */
class VirtualContainerClosePacket implements Packet{

    public const ID = PacketIds::VIRTUAL_CONTAINER_CLOSE;
    public const RECIPIENT = PacketRecipient::BOTH;

    /** at least 1 */
    public int $sessionId;
    public VirtualContainerCloseRequestKind $kind;
    public VirtualContainerCloseCause $cause;
}