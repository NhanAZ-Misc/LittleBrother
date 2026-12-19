<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_8d7d79c4b1e2e98b\Nicholass003\Axiom\Data\Type\Enchant;

class EnchantOption{

    /**
     * @param list<Enchant> $equipActivatedEnchantments
     * @param list<Enchant> $heldActivatedEnchantments
     * @param list<Enchant> $selfActivatedEnchantments
     */
    public function __construct(
        public readonly int $cost,
        public readonly int $slotFlags,
        public readonly array $equipActivatedEnchantments,
        public readonly array $heldActivatedEnchantments,
        public readonly array $selfActivatedEnchantments,
        public readonly string $name,
        public readonly int $optionId
    ){}
}