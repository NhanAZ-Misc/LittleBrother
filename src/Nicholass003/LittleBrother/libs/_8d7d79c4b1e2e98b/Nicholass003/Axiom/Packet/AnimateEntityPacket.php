<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_8d7d79c4b1e2e98b\Nicholass003\Axiom\Packet;

use Nicholass003\LittleBrother\libs\_8d7d79c4b1e2e98b\Nicholass003\Axiom\Data\PacketRecipient;

class AnimateEntityPacket implements Packet{

    public const ID = PacketIds::ANIMATE_ENTITY;
    public const RECIPIENT = PacketRecipient::CLIENT;

    public string $animation;
    public string $nextState;
    public string $stopExpression;
    public int $stopExpressionVersion;
    public string $controller;
    public float $blendOutTime;
    /** @var list<int> */
    public array $actorRuntimeIds = [];
}