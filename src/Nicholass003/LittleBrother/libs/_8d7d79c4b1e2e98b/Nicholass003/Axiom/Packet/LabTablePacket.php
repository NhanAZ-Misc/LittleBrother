<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_8d7d79c4b1e2e98b\Nicholass003\Axiom\Packet;

use Nicholass003\LittleBrother\libs\_8d7d79c4b1e2e98b\Nicholass003\Axiom\Data\PacketRecipient;
use Nicholass003\LittleBrother\libs\_8d7d79c4b1e2e98b\Nicholass003\Axiom\Data\Type\BlockPosition;
use Nicholass003\LittleBrother\libs\_8d7d79c4b1e2e98b\Nicholass003\Axiom\Enum\LabTableActionType;

class LabTablePacket implements Packet{

    public const ID = PacketIds::LAB_TABLE;
    public const RECIPIENT = PacketRecipient::BOTH;

    public LabTableActionType $actionType;
    public BlockPosition $blockPosition;
    public int $reactionType;
}