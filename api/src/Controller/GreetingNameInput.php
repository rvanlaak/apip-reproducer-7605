<?php

namespace App\Controller;

use App\Entity\Greeting;
use Symfony\Component\ObjectMapper\Attribute\Map;
use Symfony\Component\Serializer\Attribute\Groups;
use Symfony\Component\Validator\Constraints as Assert;

#[Groups(['greeting:write'])]
#[Map(target: Greeting::class)]
final readonly class GreetingNameInput
{
    public function __construct(
        #[Assert\NotBlank()]
        public string $name,
    )
    {
    }
}
