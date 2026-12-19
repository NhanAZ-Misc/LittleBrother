<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_8d7d79c4b1e2e98b\Nicholass003\Axiom\Data\Type\Inventory\StackRequest;

use Nicholass003\LittleBrother\libs\_8d7d79c4b1e2e98b\Nicholass003\Axiom\Enum\ItemStackRequestActionType;

/** @since v2259 */
class CraftDiscPressStackRequestAction extends ItemStackRequestAction{

    public function __construct(
        public readonly string $trackSoundEventId,
        public readonly int $numCrafts
    ){
        parent::__construct(ItemStackRequestActionType::CRAFTING_DISC_PRESS);
    }
}