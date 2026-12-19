<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_8d7d79c4b1e2e98b\Nicholass003\Axiom\Packet;

use Nicholass003\LittleBrother\libs\_8d7d79c4b1e2e98b\Nicholass003\Axiom\Data\PacketRecipient;
use Nicholass003\LittleBrother\libs\_8d7d79c4b1e2e98b\Nicholass003\Axiom\Data\Type\BlockPosition;
use Nicholass003\LittleBrother\libs\_8d7d79c4b1e2e98b\Nicholass003\Axiom\Enum\GameTestRotation;

class GameTestRequestPacket implements Packet{

    public const ID = PacketIds::GAME_TEST_REQUEST;
    public const RECIPIENT = PacketRecipient::SERVER;

    public int $maxTestsPerBatch;
    public int $repeatCount;
    public GameTestRotation $rotation;
    public bool $stopOnFailure;
    public BlockPosition $testPosition;
    public int $testsPerRow;
    public string $testName;
}