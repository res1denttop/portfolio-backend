<?php

declare(strict_types=1);

namespace App\Command;

use App\Service\TelegramService;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Contracts\HttpClient\Exception\ClientExceptionInterface;
use Symfony\Contracts\HttpClient\Exception\RedirectionExceptionInterface;
use Symfony\Contracts\HttpClient\Exception\ServerExceptionInterface;

#[AsCommand(name: 'app:telegram:updates')]
class TelegramGetUpdatesCommand extends Command
{
    public function __construct(
        private readonly TelegramService $telegramService,
    ) {
        parent::__construct();
    }

    protected function configure(): void
    {
        $this->addArgument('offset', InputArgument::OPTIONAL, 'offset');
    }

    /**
     * @throws RedirectionExceptionInterface
     * @throws ClientExceptionInterface
     * @throws ServerExceptionInterface
     */
    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $offset = $input->getArgument('offset') ?? 0;

        $updates = $this->telegramService->getUpdates($offset);

        var_dump(file_put_contents('/var/www/var/dd.txt', json_encode($updates, JSON_THROW_ON_ERROR)));

        return Command::SUCCESS;
    }
}
