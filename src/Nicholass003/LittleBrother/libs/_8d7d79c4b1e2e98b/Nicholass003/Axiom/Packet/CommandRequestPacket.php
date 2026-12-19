<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_8d7d79c4b1e2e98b\Nicholass003\Axiom\Packet;

use Nicholass003\LittleBrother\libs\_8d7d79c4b1e2e98b\Nicholass003\Axiom\Data\PacketRecipient;
use Nicholass003\LittleBrother\libs\_8d7d79c4b1e2e98b\Nicholass003\Axiom\Data\Type\Command\CommandOriginData;

class CommandRequestPacket implements Packet{

    public const ID = PacketIds::COMMAND_REQUEST;
    public const RECIPIENT = PacketRecipient::SERVER;

    public string $command;
    public CommandOriginData $originData;
    public bool $isInternal;
    /** @since v898 string $version */
    public int|string $version;
}