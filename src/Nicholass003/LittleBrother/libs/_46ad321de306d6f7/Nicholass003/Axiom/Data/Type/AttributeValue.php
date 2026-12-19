<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_46ad321de306d6f7\Nicholass003\Axiom\Data\Type;

use Nicholass003\LittleBrother\libs\_46ad321de306d6f7\Nicholass003\Axiom\Enum\AttributeValueType;

abstract class AttributeValue{

    public function __construct(
        public readonly AttributeValueType $type
    ){}
}