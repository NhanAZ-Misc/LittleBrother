<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_8d7d79c4b1e2e98b\Nicholass003\Axiom\Packet;

use Nicholass003\LittleBrother\libs\_8d7d79c4b1e2e98b\Nicholass003\Axiom\Data\PacketRecipient;
use Nicholass003\LittleBrother\libs\_8d7d79c4b1e2e98b\Nicholass003\Axiom\Data\Type\Chat\ChatFormatting;
use Nicholass003\LittleBrother\libs\_8d7d79c4b1e2e98b\Nicholass003\Axiom\Data\Type\Chat\SignedChat;

/** @since v2259 */
class ChatPacket implements Packet{

    public const ID = PacketIds::CHAT;
    public const RECIPIENT = PacketRecipient::BOTH;

    public SignedChat $signedChat;
    public ?string $roomId = null;
    public ?ChatFormatting $formatting = null;
}