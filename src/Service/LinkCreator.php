<?php

declare(strict_types=1);

namespace App\Service;

use App\Entity\Link;
use Doctrine\ORM\EntityManagerInterface;

final class LinkCreator
{
    public function __construct(
        private EntityManagerInterface $entityManager,
        private ShortCodeGenerator $generator
    ) {
    }

    public function create(string $originalUrl): Link
    {
        $shortCode = $this->generator->generate();

        $link = new Link($originalUrl, $shortCode);

        $this->entityManager->persist($link);
        $this->entityManager->flush();

        return $link;
    }
}
