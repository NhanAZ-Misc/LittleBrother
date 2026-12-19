<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_8d7d79c4b1e2e98b\Nicholass003\Axiom\Packet;

use Nicholass003\LittleBrother\libs\_8d7d79c4b1e2e98b\Nicholass003\Axiom\Data\PacketRecipient;
use Nicholass003\LittleBrother\libs\_8d7d79c4b1e2e98b\Nicholass003\Axiom\Data\Type\BlockPosition;
use Nicholass003\LittleBrother\libs\_8d7d79c4b1e2e98b\Nicholass003\Axiom\Data\Type\Structure\StructureEditorData;

class StructureBlockUpdatePacket implements Packet{

    public const ID = PacketIds::STRUCTURE_BLOCK_UPDATE;
    public const RECIPIENT = PacketRecipient::SERVER;

    public BlockPosition $blockPosition;
    public StructureEditorData $structureEditorData;
    public bool $isPowered;
    public bool $waterlogged;
    /** @since v2259 */
    public bool $keepStructureVoid = false;
}