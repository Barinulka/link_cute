<?php

declare(strict_types=1);

namespace App\Service;

use App\Interface\ShortCodeGeneratorInterface;
use Random\RandomException;

final class ShortCodeGenerator implements ShortCodeGeneratorInterface
{
    private const ALLOWED_CHARACTERS_STRING = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
    private const LIMIT_ITERATIONS = 8;

    /**
     * @throws RandomException
     */
    public function generate(): string
    {
        $shortCode = '';
        for ($i = 0; $i < self::LIMIT_ITERATIONS; $i++) {
            $shortCode .= self::ALLOWED_CHARACTERS_STRING[random_int(0, strlen(self::ALLOWED_CHARACTERS_STRING) - 1)];
        }

        return $shortCode;
    }
}
