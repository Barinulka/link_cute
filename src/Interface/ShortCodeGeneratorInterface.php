<?php

declare(strict_types=1);

namespace App\Interface;

interface ShortCodeGeneratorInterface
{
    public function generate(): string;
}
