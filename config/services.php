<?php

declare(strict_types=1);

namespace Symfony\Component\DependencyInjection\Loader\Configurator;

return static function (ContainerConfigurator $configurator): void {
    $services = $configurator->services();
    $services->defaults()
        ->autowire()
        ->autoconfigure()
        ->bind('$telegramBotToken', env(name: 'TELEGRAM_BOT_TOKEN'))
        ->bind('$telegramChatId', env(name: 'TELEGRAM_CHAT_ID'));

    $services->load(
        namespace: 'App\\',
        resource: '../src/*',
    )->exclude(
        excludes: [
            '../src/{DependencyInjection,Tests,Kernel.php}',
        ]);

    $services->load(
        namespace: 'App\Controller\\',
        resource: '../src/Controller',
    )->tag(name: "controller.service_arguments");
};
