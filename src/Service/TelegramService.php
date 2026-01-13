<?php

declare(strict_types=1);

namespace App\Service;

use App\DTO\Telegram\TelegramMessage;
use Symfony\Contracts\HttpClient\HttpClientInterface;

readonly class TelegramService
{
    public function __construct(
        private string $telegramBotToken,
        private string $telegramChatId,
        private HttpClientInterface $telegramClient,
    ) {
    }

    public function sendMessage(TelegramMessage $message): void
    {
        $this->telegramClient->request(
            "POST",
            sprintf(
                'https://api.telegram.org/bot%s/sendMessage',
                $this->telegramBotToken
            ),
            [
                'body' => array_merge(
                    ['chat_id' => $this->telegramChatId],
                    $message->asArray()
                ),
            ]
        );
    }

    public function getUpdates(int $offset): array
    {
        $response = $this->telegramClient->request(
            "POST",
            sprintf(
                '/bot%s/getUpdates',
                $this->telegramBotToken
            ),
            [
                'body' => ['offset' => $offset, 'timeout' => 30],
                'timeout' => 5,
            ]
        );

        $result = json_decode($response->getContent(), true, 512, JSON_THROW_ON_ERROR);

        return isset($result['ok']) && $result['ok'] === true ? $result['result'] : [];
    }
}
