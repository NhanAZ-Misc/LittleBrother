<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_8d7d79c4b1e2e98b\Nicholass003\Axiom\Data\Type;

use Nicholass003\LittleBrother\libs\_8d7d79c4b1e2e98b\Nicholass003\Axiom\Codec\Common\Color;
use Nicholass003\LittleBrother\libs\_8d7d79c4b1e2e98b\Nicholass003\Axiom\Enum\AttributeValueColorType;

class AttributeValueColorArray extends AttributeValueColorValue{

    public function __construct(
        public readonly Color $value
    ){
        parent::__construct(AttributeValueColorType::RGB);
    }
}