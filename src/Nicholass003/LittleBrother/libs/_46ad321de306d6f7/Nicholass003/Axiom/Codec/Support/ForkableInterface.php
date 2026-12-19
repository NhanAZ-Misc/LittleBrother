<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_46ad321de306d6f7\Nicholass003\Axiom\Codec\Support;

interface ForkableInterface{

    public function fork() : static;
}