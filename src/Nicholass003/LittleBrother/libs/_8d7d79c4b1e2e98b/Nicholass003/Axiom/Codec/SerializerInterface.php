<?php

declare(strict_types=1);

namespace Nicholass003\LittleBrother\libs\_8d7d79c4b1e2e98b\Nicholass003\Axiom\Codec;

use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;

interface SerializerInterface{

	public function read(ByteBufferReader $in, CodecType $codec) : mixed;

	public function write(ByteBufferWriter $out, mixed $data, CodecType $codec) : void;
}