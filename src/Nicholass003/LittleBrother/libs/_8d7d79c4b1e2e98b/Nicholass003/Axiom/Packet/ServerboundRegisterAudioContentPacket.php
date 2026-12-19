<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_8d7d79c4b1e2e98b\Nicholass003\Axiom\Packet;

use Nicholass003\LittleBrother\libs\_8d7d79c4b1e2e98b\Nicholass003\Axiom\Data\PacketRecipient;
use Nicholass003\LittleBrother\libs\_8d7d79c4b1e2e98b\Nicholass003\Axiom\Data\Type\Sound\AudioContentRegistrationEntry;

/** @since v2225 */
class ServerboundRegisterAudioContentPacket implements Packet{

    public const ID = PacketIds::SERVERBOUND_REGISTER_AUDIO_CONTENT;
    public const RECIPIENT = PacketRecipient::SERVER;

    /** @var list<AudioContentRegistrationEntry> */
    public array $registrations = [];
}