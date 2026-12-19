<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_8d7d79c4b1e2e98b\Nicholass003\Axiom\Packet;

use Nicholass003\LittleBrother\libs\_8d7d79c4b1e2e98b\Nicholass003\Axiom\Data\PacketRecipient;
use Nicholass003\LittleBrother\libs\_8d7d79c4b1e2e98b\Nicholass003\Axiom\Enum\AudioContentPlaybackType;

/** @since v2225 */
class ClientboundPlayAudioContentPacket implements Packet{

    public const ID = PacketIds::CLIENTBOUND_PLAY_AUDIO_CONTENT;
    public const RECIPIENT = PacketRecipient::CLIENT;

    /** Compact JWT in the spec. */
    public string $sharedMetadata;
    /** Compact JWT in the spec. */
    public string $playbackContent;
    public AudioContentPlaybackType $playbackType;
    public PlaySoundPacket $playSound;
}