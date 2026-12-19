<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_b54a06392b6b6455\Nicholass003\Axiom\Packet;

use Nicholass003\LittleBrother\libs\_b54a06392b6b6455\Nicholass003\Axiom\Data\PacketRecipient;
use Nicholass003\LittleBrother\libs\_b54a06392b6b6455\Nicholass003\Axiom\Data\Type\Enchant\EnchantOption;

class PlayerEnchantOptionsPacket implements Packet{

    public const ID = PacketIds::PLAYER_ENCHANT_OPTIONS;
    public const RECIPIENT = PacketRecipient::CLIENT;

    /** @var list<EnchantOption> */
    public array $options = [];
}