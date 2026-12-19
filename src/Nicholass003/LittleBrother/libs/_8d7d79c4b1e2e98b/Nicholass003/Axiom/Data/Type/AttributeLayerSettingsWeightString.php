<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_8d7d79c4b1e2e98b\Nicholass003\Axiom\Data\Type;

use Nicholass003\LittleBrother\libs\_8d7d79c4b1e2e98b\Nicholass003\Axiom\Enum\AttributeLayerSettingsWeightType;

class AttributeLayerSettingsWeightString extends AttributeLayerSettingsWeight{

    public function __construct(
        public readonly string $value
    ){
        parent::__construct(AttributeLayerSettingsWeightType::STRING);
    }
}