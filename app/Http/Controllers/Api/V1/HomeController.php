<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\CourseResource;
use App\Models\Course;
use App\Support\GeneralApiData;
use Illuminate\Http\JsonResponse;
use OpenApi\Attributes as OA;

class HomeController extends Controller
{
    #[OA\Get(
        path: '/api/v1/home',
        summary: 'Fetch bundled homepage content: recommended courses, plus the general About Us / Contact Us data every endpoint carries',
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
                                new OA\Property(property: 'courses', type: 'array', items: new OA\Items(type: 'object')),
                            ],
                            type: 'object'
                        ),
                        new OA\Property(
                            property: 'general',
                            description: 'Site-wide About Us / Contact Us data, present on every API response.',
                            properties: [
                                new OA\Property(property: 'about', properties: [
                                    new OA\Property(property: 'heading', type: 'string', nullable: true),
                                    new OA\Property(property: 'subLogo', type: 'string', nullable: true),
                                    new OA\Property(property: 'body', type: 'string', nullable: true),
                                    new OA\Property(property: 'mission', type: 'string', nullable: true),
                                ], type: 'object'),
                                new OA\Property(property: 'contact', properties: [
                                    new OA\Property(property: 'subTitle', type: 'string', nullable: true),
                                    new OA\Property(property: 'email', type: 'string', nullable: true),
                                    new OA\Property(property: 'phone', type: 'string', nullable: true),
                                    new OA\Property(property: 'address', type: 'string', nullable: true),
                                    new OA\Property(property: 'social', properties: [
                                        new OA\Property(property: 'facebook', type: 'string', nullable: true),
                                        new OA\Property(property: 'twitter', type: 'string', nullable: true),
                                        new OA\Property(property: 'linkedin', type: 'string', nullable: true),
                                    ], type: 'object'),
                                ], type: 'object'),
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
                'courses' => CourseResource::collection(Course::query()->latest()->get()),
            ],
            'general' => GeneralApiData::array(),
        ]);
    }
}
