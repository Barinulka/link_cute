<?php

declare(strict_types=1);

namespace App\Service;

use App\Entity\Link;
use App\Interface\ShortCodeGeneratorInterface;
use Doctrine\DBAL\Exception\UniqueConstraintViolationException;
use Doctrine\Persistence\ManagerRegistry;
use RuntimeException;

final class LinkCreator
{
    private const MAX_ATTEMPTS = 5;

    public function __construct(
        private ManagerRegistry $managerRegistry,
        private ShortCodeGeneratorInterface $generator
    ) {
    }

    public function create(string $originalUrl): Link
    {
        for ($i = 0; $i < self::MAX_ATTEMPTS; ++$i) {
            $shortCode = $this->generator->generate();

            $link = new Link($originalUrl, $shortCode);
            $entityManager = $this->managerRegistry->getManager();

            try {
                $entityManager->persist($link);
                $entityManager->flush();

                return $link;
            } catch (UniqueConstraintViolationException $exception) {
                if ($i === self::MAX_ATTEMPTS - 1) {
                    throw new RuntimeException(
                        'Could not generate a unique short code after 5 attempts.',
                        0,
                        $exception,
                    );
                }

                $this->managerRegistry->resetManager();
            }
        }

        throw new \LogicException('Unreachable code.');
    }
}
