<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_b54a06392b6b6455\Nicholass003\Axiom\Data\Type\Chat;

/** @since v2259 */
class ChatFormatting{

    public function __construct(
        public readonly ?string $namePrefix = null,
        public readonly ?string $namePostfix = null,
        public readonly ?string $messagePrefix = null,
        public readonly ?string $messagePostfix = null
    ){}
}