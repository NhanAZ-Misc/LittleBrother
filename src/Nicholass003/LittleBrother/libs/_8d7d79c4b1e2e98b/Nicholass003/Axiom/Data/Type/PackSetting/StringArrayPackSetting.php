<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_8d7d79c4b1e2e98b\Nicholass003\Axiom\Data\Type\PackSetting;

final class StringArrayPackSetting extends PackSetting{

    /** @var list<string> */
    public array $value;

    /**
     * @param string[] $value
     * @phpstan-param list<string> $value
     */
    public function __construct(string $name, array $value){
        parent::__construct($name);
        $this->value = $value;
    }
}