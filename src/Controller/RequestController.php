<?php

namespace App\Controller;

use App\DTO\CreateRequest;
use App\Service\RequestManager;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\MapRequestPayload;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/request')]
final readonly class RequestController
{
    public function __construct(private RequestManager $requestManager)
    {
    }

    #[Route(
        path: '',
        name: 'app_request',
        methods: ['POST']
    )]
    public function createRequest(
        #[MapRequestPayload] CreateRequest $createRequest
    ): JsonResponse {
        $this->requestManager->createRequest($createRequest);

        return new JsonResponse(status: Response::HTTP_CREATED);
    }
}
