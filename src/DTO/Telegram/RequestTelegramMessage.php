<?php

declare(strict_types=1);

namespace App\DTO\Telegram;

class RequestTelegramMessage extends TelegramMessage
{
    public function __construct(
        private readonly string $name,
        private readonly string $email,
        private readonly string $message,
    ) {
    }

    public function asArray(): array
    {
        $text = "<b>New request</b>\n";
        $text .= "Name: " . $this->name . "\n";
        $text .= "Email: " . $this->email . "\n";
        $text .= "Message: " . $this->message . "\n";

        return [
            'text' => $text,
            'parse_mode' => 'html',
            'disable_web_page_preview' => false,
        ];
    }
}
