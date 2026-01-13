<?php

declare(strict_types=1);

namespace App\DTO;

readonly class CreateRequest
{
    public function __construct(public string $name, public string $email, public ?string $message)
    {
    }
}
