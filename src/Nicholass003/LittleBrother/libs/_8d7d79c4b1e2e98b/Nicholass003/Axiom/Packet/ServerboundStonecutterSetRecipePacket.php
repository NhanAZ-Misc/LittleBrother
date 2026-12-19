<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_8d7d79c4b1e2e98b\Nicholass003\Axiom\Packet;

use Nicholass003\LittleBrother\libs\_8d7d79c4b1e2e98b\Nicholass003\Axiom\Data\PacketRecipient;

/** @since v2225 */
class ServerboundStonecutterSetRecipePacket implements Packet{

    public const ID = PacketIds::SERVERBOUND_STONECUTTER_SET_RECIPE;
    public const RECIPIENT = PacketRecipient::SERVER;

    public int $containerId;
    public int $recipeIndex;
}