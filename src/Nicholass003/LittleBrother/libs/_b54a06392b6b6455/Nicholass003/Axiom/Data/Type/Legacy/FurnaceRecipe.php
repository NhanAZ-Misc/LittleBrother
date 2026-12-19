<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_b54a06392b6b6455\Nicholass003\Axiom\Data\Type\Legacy;

/** @since v41 */
class FurnaceRecipe implements RecipeEntry{

    /** A damage of null takes any damage of the input. */
    public function __construct(
        public readonly int $input,
        public readonly ?int $damage,
        public readonly ItemStack $result
    ){}
}