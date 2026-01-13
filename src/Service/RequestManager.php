<?php

declare(strict_types=1);

namespace App\Service;

use App\DTO\CreateRequest;
use App\DTO\Telegram\RequestTelegramMessage;
use Psr\EventDispatcher\EventDispatcherInterface;

readonly class RequestManager
{
    public function __construct(
        private EventDispatcherInterface $eventDispatcher,
        private TelegramService $telegramService,
    ) {
    }

    public function createRequest(CreateRequest $createRequest): void
    {
        $this->telegramService->sendMessage(
            new RequestTelegramMessage(
                name: $createRequest->name,
                email: $createRequest->email,
                message: $createRequest->message,
            )
        );
    }
}
