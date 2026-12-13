<?php

declare(strict_types=1);

namespace App\Controller;

use App\Repository\LinkRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\Routing\Attribute\Route;

final class RedirectController extends AbstractController
{
    #[Route('/{code}', name: 'link_redirect', requirements: ['code' => '[A-Za-z0-9]{8}'], methods: ['GET'])]
    public function __invoke(
        string $code,
        LinkRepository $linkRepository,
    ): RedirectResponse {
        $link = $linkRepository->findOneBy(['code' => $code]);

        if (null === $link) {
            throw new NotFoundHttpException();
        }

        return $this->redirect($link->getOriginalUrl());
    }
}
