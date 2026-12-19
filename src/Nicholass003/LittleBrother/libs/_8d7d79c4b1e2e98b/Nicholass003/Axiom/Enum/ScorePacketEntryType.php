<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_8d7d79c4b1e2e98b\Nicholass003\Axiom\Enum;

enum ScorePacketEntryType : string{
    use OrdinalEnumTrait;

	case REMOVE = "remove";
	case CHANGE_PLAYER = "changeplayer";
	case CHANGE_ENTITY = "changeentity";
	case CHANGE_FAKE_PLAYER = "changefakeplayer";
}