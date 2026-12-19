<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_8d7d79c4b1e2e98b\Nicholass003\Axiom\Packet;

use Nicholass003\LittleBrother\libs\_8d7d79c4b1e2e98b\Nicholass003\Axiom\Data\PacketRecipient;
use Nicholass003\LittleBrother\libs\_8d7d79c4b1e2e98b\Nicholass003\Axiom\Data\Type\GatheringJoinInfo;
use Nicholass003\LittleBrother\libs\_8d7d79c4b1e2e98b\Nicholass003\Axiom\Data\Type\TransferPlayerUIOptions;

class TransferPacket implements Packet{

    public const ID = PacketIds::TRANSFER;
    public const RECIPIENT = PacketRecipient::CLIENT;

    public string $address;
    public int $port;
    public bool $reloadWorld = false;
    /** @since v2168 */
    public ?GatheringJoinInfo $gatheringsConfig = null;
    /** @since v2259 */
    public ?TransferPlayerUIOptions $serverTransferSettings = null;
}