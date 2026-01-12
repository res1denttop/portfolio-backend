<?php

namespace App\Controller;

use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Uid\Uuid;

#[Route('/profile')]
final class ProfileController
{
    #[Route(
        path: '',
        name: 'app_profile',
        methods: ['GET']
    )]
    public function profile(): JsonResponse
    {
        return new JsonResponse(
            [
                'id' => Uuid::v4()->toRfc4122(),
                'name' => 'Aleksandr Bachmaga',
                'title' => 'Passionate software engineer with 10+ years of experience building scalable web applications.',
                'bio' => 'Hi, my name is Alexander. I am a software engineer with over 10 years of experience in web application development. I mainly specialize in backend development, but I also have solid experience building frontend solutions.
I focus not only on writing code, but on understanding business needs, diving into the specifics of each project, and designing technical solutions that deliver real business value.',
                'email' => 'aleksandrbachmaga@gmail.com',
                'github_url' => null,
                'linkedin_url' => null,
                'twitter_url' => null,
                'avatar_url' => '/me.jpg',
            ],
        );
    }
}
