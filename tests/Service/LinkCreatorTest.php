<?php

declare(strict_types=1);

namespace App\Tests\Service;

use App\Entity\Link;
use App\Service\LinkCreator;
use Doctrine\DBAL\Exception\UniqueConstraintViolationException;
use Doctrine\Persistence\ManagerRegistry;
use RuntimeException;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;

final class LinkCreatorTest extends KernelTestCase
{
    private ManagerRegistry $managerRegistry;

    protected function setUp(): void
    {
        parent::setUp();

        self::bootKernel();

        $container = static::getContainer();

        self::assertSame(
            'test',
            $container->getParameter('kernel.environment'),
        );

        $this->managerRegistry = $container->get(ManagerRegistry::class);
        $this->managerRegistry->resetManager();

        $this->managerRegistry
            ->getConnection()
            ->executeStatement('TRUNCATE links RESTART IDENTITY CASCADE');
    }

    public function testRetriesWithAnotherCodeAfterCollision(): void
    {
        $this->createLinkWithCode('sameCODE');

        $generator = new SequenceCodeGenerator([
            'sameCODE',
            'newCODE1',
        ]);

        $linkCreator = new LinkCreator(
            $this->managerRegistry,
            $generator,
        );

        $createdLink = $linkCreator->create('https://example.com/new');

        self::assertSame('newCODE1', $createdLink->getCode());
        self::assertSame(2, $generator->getCallsCount());
        self::assertSame(2, $this->getLinksCount());
    }

    public function testStopsAfterFiveCollisions(): void
    {
        $this->createLinkWithCode('sameCODE');

        $generator = new SequenceCodeGenerator(
            array_fill(0, 5, 'sameCODE'),
        );

        $linkCreator = new LinkCreator(
            $this->managerRegistry,
            $generator,
        );

        try {
            $linkCreator->create('https://example.com/new');

            self::fail('Expected RuntimeException was not thrown.');
        } catch (RuntimeException $exception) {
            self::assertSame(
                'Could not generate a unique short code after 5 attempts.',
                $exception->getMessage(),
            );

            self::assertInstanceOf(
                UniqueConstraintViolationException::class,
                $exception->getPrevious(),
            );
        }

        self::assertSame(5, $generator->getCallsCount());
        self::assertSame(1, $this->getLinksCount());
    }

    private function createLinkWithCode(string $code): void
    {
        $link = new Link(
            'https://example.com/existing',
            $code,
        );

        $entityManager = $this->managerRegistry->getManager();
        $entityManager->persist($link);
        $entityManager->flush();
    }

    private function getLinksCount(): int
    {
        return (int) $this->managerRegistry
            ->getConnection()
            ->fetchOne('SELECT COUNT(*) FROM links');
    }
}
