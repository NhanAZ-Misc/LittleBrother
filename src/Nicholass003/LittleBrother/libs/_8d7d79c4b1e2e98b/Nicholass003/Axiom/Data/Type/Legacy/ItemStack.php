<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_8d7d79c4b1e2e98b\Nicholass003\Axiom\Data\Type\Legacy;

/**
 * An ID of zero or less is an empty slot on the wire.
 *
 * @since v41
 */
class ItemStack{

    public function __construct(
        public readonly int $id,
        public readonly int $count,
        public readonly int $damage,
        public readonly string $nbt
    ){}
}