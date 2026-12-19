<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_46ad321de306d6f7\Nicholass003\Axiom\Data\Type\PackSetting;

class BoolPackSetting extends PackSetting{

    public function __construct(
        string $name,
        public readonly bool $value
    ){
        parent::__construct($name);
    }
}