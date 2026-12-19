<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_8d7d79c4b1e2e98b\Nicholass003\Axiom\Data\Type\Sound;

/** @since v2225 */
final class AudioContentRegistrationEntry{

    public function __construct(
        public readonly string $audioContentId,
        public readonly string $sharedMetadata,
        public readonly string $serverContent,
        public readonly string $playbackContent
    ){}
}