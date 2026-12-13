<?php

declare(strict_types=1);

namespace App\Tests\Service;

use App\Service\ShortCodeGenerator;
use PHPUnit\Framework\TestCase;

final class ShortCodeGeneratorTest extends TestCase
{
    public function testShortCodeGenerator(): void
    {
        $generator = new ShortCodeGenerator();

        for ($i = 0; $i < 1000; $i++) {
            self::assertMatchesRegularExpression(
                '/^[A-Za-z0-9]{8}$/',
                $generator->generate(),
            );
        }
    }
}
