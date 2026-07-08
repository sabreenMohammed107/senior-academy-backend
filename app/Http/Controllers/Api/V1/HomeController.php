<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\CourseResource;
use App\Models\Course;
use App\Models\SiteContent;
use Illuminate\Http\JsonResponse;
use OpenApi\Attributes as OA;

class HomeController extends Controller
{
    #[OA\Get(
        path: '/api/v1/home',
        summary: 'Fetch bundled homepage content: About Us, Contact Us, and recommended courses',
        description: 'Single call for the Next.js landing page — everything needed before the visitor searches for a certificate.',
        tags: ['Home'],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Homepage content',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(
                            property: 'data',
                            properties: [
                                new OA\Property(property: 'about', properties: [
                                    new OA\Property(property: 'heading', type: 'string', nullable: true),
                                     new OA\Property(property: 'subLogo', type: 'string', nullable: true),
                                    new OA\Property(property: 'body', type: 'string', nullable: true),
                                    new OA\Property(property: 'mission', type: 'string', nullable: true),
                                ], type: 'object'),
                                new OA\Property(property: 'contact', properties: [
                                    new OA\Property(property: 'email', type: 'string', nullable: true),
                                    new OA\Property(property: 'phone', type: 'string', nullable: true),
                                    new OA\Property(property: 'address', type: 'string', nullable: true),
                                    new OA\Property(property: 'social', properties: [
                                        new OA\Property(property: 'facebook', type: 'string', nullable: true),
                                        new OA\Property(property: 'twitter', type: 'string', nullable: true),
                                        new OA\Property(property: 'linkedin', type: 'string', nullable: true),
                                    ], type: 'object'),
                                ], type: 'object'),
                                new OA\Property(property: 'courses', type: 'array', items: new OA\Items(type: 'object')),
                            ],
                            type: 'object'
                        ),
                    ]
                )
            ),
        ]
    )]
    public function index(): JsonResponse
    {
        return response()->json([
            'data' => [
                'about' => [
                    'heading' => SiteContent::getValue('about_heading'),
                     'subLogo' => SiteContent::getValue('about_sub_logo'),
                    'body' => SiteContent::getValue('about_body'),
                    'mission' => SiteContent::getValue('about_mission'),
                ],
                'contact' => [
                    'email' => SiteContent::getValue('contact_email'),
                    'phone' => SiteContent::getValue('contact_phone'),
                    'address' => SiteContent::getValue('contact_address'),
                    'social' => [
                        'facebook' => SiteContent::getValue('social_facebook'),
                        'twitter' => SiteContent::getValue('social_twitter'),
                        'linkedin' => SiteContent::getValue('social_linkedin'),
                    ],
                ],
                'courses' => CourseResource::collection(Course::query()->latest()->get()),
            ],
        ]);
    }
}
