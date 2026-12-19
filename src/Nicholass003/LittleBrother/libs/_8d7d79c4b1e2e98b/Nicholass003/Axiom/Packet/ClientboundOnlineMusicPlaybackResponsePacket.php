<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_8d7d79c4b1e2e98b\Nicholass003\Axiom\Packet;

use Nicholass003\LittleBrother\libs\_8d7d79c4b1e2e98b\Nicholass003\Axiom\Data\PacketRecipient;
use Nicholass003\LittleBrother\libs\_8d7d79c4b1e2e98b\Nicholass003\Axiom\Enum\MusicPlaybackState;

/** @since v2259 */
class ClientboundOnlineMusicPlaybackResponsePacket implements Packet{

    public const ID = PacketIds::CLIENTBOUND_ONLINE_MUSIC_PLAYBACK_RESPONSE;
    public const RECIPIENT = PacketRecipient::CLIENT;

    public int $requestId;
    public MusicPlaybackState $state;
    /** Compact JWT in the spec. */
    public string $sharedMetadata;
    /** Compact JWT in the spec. */
    public string $playbackContent;
}