<?php

declare(strict_types=1);

namespace App\DTO;

use Symfony\Component\Validator\Constraints as Assert;

final class CreateLinkRequest
{
    #[Assert\NotBlank(message: 'Ссылка не может быть пустой')]
    #[Assert\Url(requireTld: false)]
    public ?string $url = null;
}
