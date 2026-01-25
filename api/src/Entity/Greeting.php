<?php

namespace App\Entity;

use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Delete;
use ApiPlatform\Metadata\Get;
use ApiPlatform\Metadata\GetCollection;
use ApiPlatform\Metadata\Patch;
use ApiPlatform\Metadata\Post;
use ApiPlatform\Metadata\Put;
use App\Controller\GreetingNameInput;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Bridge\Doctrine\Types\UuidType;
use Symfony\Component\Serializer\Attribute\Groups;
use Symfony\Component\Uid\Uuid;
use Symfony\Component\Validator\Constraints as Assert;

/**
 * This is a dummy entity. Remove it!
 */
#[ApiResource(
    normalizationContext: ['groups' => ['admin:greeting:read']],
    denormalizationContext: ['groups' => ['admin:greeting:write']],
    mercure: true
)]
#[ApiResource(
    operations: [
        new Get(),
        new GetCollection(),
        new Post(),
        new Put(),
        new Patch(),
        new Delete(),
        new Patch(
            '/greetings/{id}/update-name',
            input: GreetingNameInput::class,
        )
    ],
    normalizationContext: ['groups' => ['greeting:read']],
    denormalizationContext: ['groups' => ['greeting:write']],
    mercure: true
)]

#[ORM\Entity]
class Greeting
{
    #[ORM\Id]
    #[ORM\Column(type: UuidType::NAME)]
    #[Groups(['greeting:read', 'greeting:write', 'admin:greeting:read', 'admin:greeting:write'])]
    public string $id;

    public function __construct(
        /**
         * A nice person
         */
        #[ORM\Column]
        #[Assert\NotBlank]
        #[Groups(['greeting:read', 'greeting:write', 'admin:greeting:read', 'admin:greeting:write'])]
        public string $name = '',
    )
    {
        $this->id = Uuid::v4();
    }
}
