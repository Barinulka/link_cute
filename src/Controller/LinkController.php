<?php

declare(strict_types=1);

namespace App\Controller;

use App\DTO\CreateLinkRequest;
use App\Entity\Link;
use App\Repository\LinkRepository;
use App\Service\LinkCreator;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpKernel\Attribute\MapRequestPayload;
use Symfony\Component\Routing\Attribute\Route;

class LinkController extends AbstractController
{
    public function __construct(
        private LinkCreator $linkCreator,
    ) {
    }

    #[Route('/api/links', name: 'api_links', methods: ['POST'])]
    public function create(
        #[MapRequestPayload] CreateLinkRequest $request
    ): JsonResponse {
        $link = $this->linkCreator->create($request->url);

        return $this->json($this->toArray($link), 201);
    }

    #[Route('/api/links', name: 'api_links_list', methods: ['GET'])]
    public function getLinks(
        LinkRepository $linkRepository,
    ): JsonResponse {
        $links = $linkRepository->findBy([], ['id' => 'DESC']);

        $linksList = array_map(fn (Link $link) => $this->toArray($link), $links);

        return $this->json($linksList);
    }

    private function toArray(Link $link): array
    {
        return [
            'id' => $link->getId(),
            'code' => $link->getCode(),
            'originalUrl' => $link->getOriginalUrl(),
            'createdAt' => $link->getCreatedAt()->format(DATE_ATOM),
        ];
    }
}
