<?php

declare(strict_types = 1);

namespace App\Tests\Service;

use App\Interface\ShortCodeGeneratorInterface;
use OutOfBoundsException;

class SequenceCodeGenerator implements ShortCodeGeneratorInterface
{
    private int $callsCount = 0;

    public function __construct(
        private array $codes,
    ) {
    }

    public function generate(): string
    {
        ++$this->callsCount;

        if ([] === $this->codes) {
            throw new OutOfBoundsException('No predefined short codes left.');
        }

        return array_shift($this->codes);
    }

    public function getCallsCount(): int
    {
        return $this->callsCount;
    }
}
