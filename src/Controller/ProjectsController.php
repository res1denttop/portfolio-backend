<?php

namespace App\Controller;

use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/projects')]
final class ProjectsController
{
    #[Route(
        path: '',
        name: 'app_projects',
        methods: ['GET']
    )]
    public function experienceList(Request $request): JsonResponse
    {
        return new JsonResponse(
            [
            ],
        );
    }
}
