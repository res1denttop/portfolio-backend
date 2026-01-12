<?php

namespace App\Controller;

use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/experience')]
final class ExperienceController
{
    #[Route(
        path: '',
        name: 'app_experience',
        methods: ['GET']
    )]
    public function experienceList(Request $request): JsonResponse
    {
        //id: string;
        //    company: string;
        //    position: string;
        //    description: string;
        //    start_date: string;
        //    end_date?: string;
        //    location?: string;
        //    company_url?: string;
        //    order_index: number;

        return new JsonResponse(
            [
                [
                    'id' => '1',
                    'company' => 'KRIT',
                    'position' => 'PHP Developer',
                    'description' => '•Developed a full-featured e-commerce platform for selling fencing and metallic hardware products.
                    •Built a customer-facing application with a product catalog, checkout flow, and online payment integration.
                    •Designed and implemented a customer account area and loyalty/bonus system.
                    •Developed a CMS for content and product management, order processing, and system administration.
                    •Integrated the platform with an ERP system to synchronize products, orders, and business processes.',
                    'start_date' => '2014-04',
                    'end_date' => '2018-01',
                    'location' => 'Chelyabinsk, Russia',
                    'company_url' => null,
                    'order_index' => 6,
                ],
                [
                    'id' => '2',
                    'company' => 'Shkulev holding',
                    'position' => 'PHP Developer',
                    'description' => '•Developed and delivered new features for a high-load news portal.
                    •Refactored a social network codebase to improve performance, scalability, and maintainability.
                    •Led the migration of data from MySQL to MongoDB, including data model redesign and business logic adaptation.',
                    'start_date' => '2018-01',
                    'end_date' => '2019-01',
                    'location' => 'Chelyabinsk, Russia',
                    'company_url' => null,
                    'order_index' => 5,
                ],
                [
                    'id' => '3',
                    'company' => 'Casexe',
                    'position' => 'PHP Developer',
                    'description' => '•Contributed to the development and evolution of a gambling platform.
                    •Refactored existing functionality to improve system stability, performance, and maintainability.',
                    'start_date' => '2019-01',
                    'end_date' => '2020-06',
                    'location' => 'Prague, Czech Republic',
                    'company_url' => null,
                    'order_index' => 4,
                ],
                [
                    'id' => '4',
                    'company' => 'NDA',
                    'position' => 'PHP Developer',
                    'description' => '•Participated in the design and development of a new betting and gambling platform from scratch.
                    •Contributed to architectural decisions and the definition of the project’s technical stack.
                    •Acted as a team lead for a small team, handling task planning, code reviews, technical mentoring, and development quality control.',
                    'start_date' => '2020-06',
                    'end_date' => '2022-10',
                    'location' => 'Prague, Czech Republic',
                    'company_url' => null,
                    'order_index' => 3,
                ],
                [
                    'id' => '5',
                    'company' => 'Docler holding',
                    'position' => 'Software engineer',
                    'description' => '•Developed and maintained a payment service, including integrations with external payment providers.
                    •Designed and implemented new features while introducing modern architectural solutions.
                    •Built and supported discount, bonus, and promotional campaign systems.
                    •Contributed to the architectural evolution of the platform, improving modularity, scalability, and reliability.
                    •Refactored legacy code to enhance system stability, readability, and maintainability.
                    •Investigated and resolved complex bugs and edge cases in business-critical functionality.',
                    'start_date' => '2022-10',
                    'end_date' => '2024-05',
                    'location' => 'Luxembourg',
                    'company_url' => null,
                    'order_index' => 2,
                ],
                [
                    'id' => '5',
                    'company' => 'Uplatform',
                    'position' => 'Software engineer',
                    'description' => '•Developed, maintained, and evolved a gambling and betting platform.
                    •Designed, built, and supported core platform services, including:
                        - user account management service,
                        - identity verification (KYC) service,
                        - payment service,
                        - social media integration service.
                    •Refactored existing services and contributed to the evolution and redesign of the platform architecture.
                    •Acted as a team lead for a small team, handling task planning, technical leadership, code reviews, and mentoring.
                    •Produced technical documentation and defined architectural solutions aligned with business requirements and product goals.',
                    'start_date' => '2022-10',
                    'end_date' => null,
                    'location' => 'Remote',
                    'company_url' => null,
                    'order_index' => 1,
                ],
            ],
        );
    }
}
