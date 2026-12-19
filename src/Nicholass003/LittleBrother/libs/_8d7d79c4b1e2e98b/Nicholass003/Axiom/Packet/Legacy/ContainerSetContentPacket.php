<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_8d7d79c4b1e2e98b\Nicholass003\Axiom\Packet\Legacy;

use Nicholass003\LittleBrother\libs\_8d7d79c4b1e2e98b\Nicholass003\Axiom\Data\PacketRecipient;
use Nicholass003\LittleBrother\libs\_8d7d79c4b1e2e98b\Nicholass003\Axiom\Data\Type\Legacy\ItemStack;
use Nicholass003\LittleBrother\libs\_8d7d79c4b1e2e98b\Nicholass003\Axiom\Packet\Packet;

/** @since v41 */
class ContainerSetContentPacket implements Packet{

    public const ID = PacketIds::CONTAINER_SET_CONTENT;
    public const RECIPIENT = PacketRecipient::CLIENT;

    public const WINDOW_INVENTORY = 0;
    public const WINDOW_ARMOR = 0x78;
    public const WINDOW_CREATIVE = 0x79;

    public int $windowid;
    /** @var ItemStack[] */
    public array $slots = [];
    /** @var int[] */
    public array $hotbar = [];
}