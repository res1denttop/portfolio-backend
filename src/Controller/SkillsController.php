<?php

namespace App\Controller;

use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/skills')]
final class SkillsController
{
    #[Route(
        path: '',
        name: 'app_skills',
        methods: ['GET']
    )]
    public function skillList(Request $request): JsonResponse
    {
        return new JsonResponse([
            [
                'id' => '1',
                'name' => 'PHP',
                'category' => 'Languages',
                'icon' => null,
                'order_index' => 1,
            ],
            [
                'id' => '2',
                'name' => 'GoLang',
                'category' => 'Languages',
                'icon' => null,
                'order_index' => 2,
            ],
            [
                'id' => '3',
                'name' => 'JavaScript',
                'category' => 'Languages',
                'icon' => null,
                'order_index' => 3,
            ],
            [
                'id' => '4',
                'name' => 'Mysql',
                'category' => 'Databases',
                'icon' => null,
                'order_index' => 1,
            ],
            [
                'id' => '5',
                'name' => 'PostgreSQL',
                'category' => 'Databases',
                'icon' => null,
                'order_index' => 1,
            ],
            [
                'id' => '6',
                'name' => 'MongoDB',
                'category' => 'Databases',
                'icon' => null,
                'order_index' => 1,
            ],
            [
                'id' => '7',
                'name' => 'Qdrant',
                'category' => 'Databases',
                'icon' => null,
                'order_index' => 1,
            ],
            [
                'id' => '8',
                'name' => 'Redis',
                'category' => 'Databases',
                'icon' => null,
                'order_index' => 1,
            ],
            [
                'id' => '9',
                'name' => 'Docker',
                'category' => 'Other',
                'icon' => null,
                'order_index' => 1,
            ],
            [
                'id' => '10',
                'name' => 'Nginx',
                'category' => 'Other',
                'icon' => null,
                'order_index' => 1,
            ],
            [
                'id' => '11',
                'name' => 'ELK',
                'category' => 'Other',
                'icon' => null,
                'order_index' => 1,
            ],
            [
                'id' => '12',
                'name' => 'Sphinx',
                'category' => 'Other',
                'icon' => null,
                'order_index' => 1,
            ],
            [
                'id' => '13',
                'name' => 'Centrifugo',
                'category' => 'Other',
                'icon' => null,
                'order_index' => 1,
            ],
            [
                'id' => '14',
                'name' => 'Supervisor',
                'category' => 'Other',
                'icon' => null,
                'order_index' => 1,
            ],
            [
                'id' => '15',
                'name' => 'AI technologies',
                'category' => 'Other',
                'icon' => null,
                'order_index' => 1,
            ],
            [
                'id' => '16',
                'name' => 'Grafana',
                'category' => 'Other',
                'icon' => null,
                'order_index' => 1,
            ],
            [
                'id' => '17',
                'name' => 'REST API',
                'category' => 'Other',
                'icon' => null,
                'order_index' => 1,
            ],
            [
                'id' => '18',
                'name' => 'GRPC',
                'category' => 'Other',
                'icon' => null,
                'order_index' => 1,
            ],
            [
                'id' => '19',
                'name' => 'Curl',
                'category' => 'Other',
                'icon' => null,
                'order_index' => 1,
            ],
            [
                'id' => '20',
                'name' => 'Payment systems',
                'category' => 'Domain expertise',
                'icon' => null,
                'order_index' => 1,
            ],
            [
                'id' => '21',
                'name' => 'GDPR',
                'category' => 'Domain expertise',
                'icon' => null,
                'order_index' => 1,
            ],
            [
                'id' => '22',
                'name' => 'Gambling',
                'category' => 'Domain expertise',
                'icon' => null,
                'order_index' => 1,
            ],
            [
                'id' => '23',
                'name' => 'Booking tickets',
                'category' => 'Domain expertise',
                'icon' => null,
                'order_index' => 1,
            ],
            [
                'id' => '24',
                'name' => 'Logistic',
                'category' => 'Domain expertise',
                'icon' => null,
                'order_index' => 1,
            ],
        ]);
    }
}
