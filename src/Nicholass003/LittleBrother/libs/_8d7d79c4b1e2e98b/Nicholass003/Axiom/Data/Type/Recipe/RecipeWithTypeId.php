<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_8d7d79c4b1e2e98b\Nicholass003\Axiom\Data\Type\Recipe;

use Nicholass003\LittleBrother\libs\_8d7d79c4b1e2e98b\Nicholass003\Axiom\Enum\RecipeType;

abstract class RecipeWithTypeId{

    public function __construct(
        public readonly RecipeType $typeId
    ){}
}