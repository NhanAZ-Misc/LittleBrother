<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_8d7d79c4b1e2e98b\Nicholass003\Axiom\Packet;

use Nicholass003\LittleBrother\libs\_8d7d79c4b1e2e98b\Nicholass003\Axiom\Data\PacketRecipient;

class GameTestResultsPacket implements Packet{

    public const ID = PacketIds::GAME_TEST_RESULTS;
    public const RECIPIENT = PacketRecipient::CLIENT;

    public bool $success;
    public string $error;
    public string $testName;
}