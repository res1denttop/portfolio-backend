<?php

declare(strict_types=1);

namespace App\DTO\Telegram;

abstract class TelegramMessage
{
    abstract public function asArray(): array;
}
