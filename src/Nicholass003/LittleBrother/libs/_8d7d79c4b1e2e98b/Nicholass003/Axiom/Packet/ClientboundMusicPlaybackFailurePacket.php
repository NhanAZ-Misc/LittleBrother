<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_8d7d79c4b1e2e98b\Nicholass003\Axiom\Packet;

use Nicholass003\LittleBrother\libs\_8d7d79c4b1e2e98b\Nicholass003\Axiom\Data\PacketRecipient;
use Nicholass003\LittleBrother\libs\_8d7d79c4b1e2e98b\Nicholass003\Axiom\Data\Type\MusicPlaybackFailureEntry;

/** @since v2259 */
class ClientboundMusicPlaybackFailurePacket implements Packet{

    public const ID = PacketIds::CLIENTBOUND_MUSIC_PLAYBACK_FAILURE;
    public const RECIPIENT = PacketRecipient::CLIENT;

    /** @var MusicPlaybackFailureEntry[] */
    public array $failures = [];
}