<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_8d7d79c4b1e2e98b\Nicholass003\Axiom\Packet;

use Nicholass003\LittleBrother\libs\_8d7d79c4b1e2e98b\Nicholass003\Axiom\Data\PacketRecipient;

class ModalFormResponsePacket implements Packet{

    public const ID = PacketIds::MODAL_FORM_RESPONSE;
    public const RECIPIENT = PacketRecipient::SERVER;

    public int $formId;
    public ?string $formData = null;
    public ?int $cancelReason = null;
}