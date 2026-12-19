<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_8d7d79c4b1e2e98b\Nicholass003\Axiom\Packet;

use Nicholass003\LittleBrother\libs\_8d7d79c4b1e2e98b\Nicholass003\Axiom\Data\PacketRecipient;

/** @since v2259 */
class ServerboundRequestOnlineMusicPlaybackPacket implements Packet{

    public const ID = PacketIds::SERVERBOUND_REQUEST_ONLINE_MUSIC_PLAYBACK;
    public const RECIPIENT = PacketRecipient::SERVER;

    public int $requestId;
    public string $soundEventName;
}