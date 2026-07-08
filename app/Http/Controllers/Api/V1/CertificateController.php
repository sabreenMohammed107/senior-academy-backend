<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\CertificateResource;
use App\Models\Certificate;
use App\Support\GeneralApiData;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

class CertificateController extends Controller
{
    #[OA\Get(
        path: '/api/v1/certificates/verify',
        summary: 'Check whether a certificate code exists and its verification status',
        description: 'Lightweight lookup used by the frontend to validate a certificate code before fetching full details.',
        tags: ['Certificates'],
        parameters: [
            new OA\Parameter(
                name: 'code',
                description: 'The unique alphanumeric certificate code, e.g. DERT-12294',
                in: 'query',
                required: true,
                schema: new OA\Schema(type: 'string', example: 'DERT-12294')
            ),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Certificate code found',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'exists', type: 'boolean', example: true),
                        new OA\Property(property: 'certificate_code', type: 'string', example: 'DERT-12294'),
                        new OA\Property(property: 'status', type: 'string', enum: ['verified', 'pending'], example: 'verified'),
                        new OA\Property(property: 'general', description: 'Site-wide About Us / Contact Us data, present on every API response.', type: 'object'),
                    ]
                )
            ),
            new OA\Response(
                response: 404,
                description: 'Certificate code not found',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'exists', type: 'boolean', example: false),
                        new OA\Property(property: 'message', type: 'string', example: 'Certificate not found.'),
                        new OA\Property(property: 'general', type: 'object'),
                    ]
                )
            ),
            new OA\Response(
                response: 422,
                description: 'The code query parameter is missing',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'message', type: 'string'),
                        new OA\Property(property: 'errors', type: 'object'),
                    ]
                )
            ),
        ]
    )]
    public function verify(Request $request): JsonResponse
    {
        $request->validate([
            'code' => ['required', 'string', 'max:50'],
        ]);

        $certificate = Certificate::query()
            ->where('certificate_code', $request->string('code'))
            ->first(['certificate_code', 'status']);

        if (! $certificate) {
            return response()->json([
                'exists' => false,
                'message' => 'Certificate not found.',
                'general' => GeneralApiData::array(),
            ], 404);
        }

        return response()->json([
            'exists' => true,
            'certificate_code' => $certificate->certificate_code,
            'status' => $certificate->status,
            'general' => GeneralApiData::array(),
        ]);
    }

    #[OA\Get(
        path: '/api/v1/certificates/{id}',
        summary: 'Fetch full certificate details by certificate code',
        description: 'Returns full certificate data (instructor reviews, interview video URL, PDF download URL) only once the certificate has been verified by an administrator. While a certificate is still `pending`, this returns a lightweight status message instead of the full record, so unverified results are never exposed publicly. `{id}` is the unique alphanumeric certificate_code (e.g. DERT-12294), not the numeric database id.',
        tags: ['Certificates'],
        parameters: [
            new OA\Parameter(
                name: 'id',
                description: 'The unique alphanumeric certificate code',
                in: 'path',
                required: true,
                schema: new OA\Schema(type: 'string', example: 'DERT-12294')
            ),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Certificate is verified — full record returned. If the certificate exists but is still pending, a status message is returned instead (same 200 status, no `data` envelope). Every response also carries the site-wide `general` block.',
                content: new OA\JsonContent(
                    oneOf: [
                        new OA\Schema(properties: [
                            new OA\Property(property: 'data', type: 'object'),
                            new OA\Property(property: 'general', type: 'object'),
                        ]),
                        new OA\Schema(properties: [
                            new OA\Property(property: 'certificate_code', type: 'string', example: 'DERT-12294'),
                            new OA\Property(property: 'status', type: 'string', example: 'pending'),
                            new OA\Property(property: 'message', type: 'string', example: 'This certificate is currently pending verification. Please check back later.'),
                            new OA\Property(property: 'general', type: 'object'),
                        ]),
                    ]
                )
            ),
            new OA\Response(
                response: 404,
                description: 'Certificate not found',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'message', type: 'string', example: 'Certificate not found.'),
                        new OA\Property(property: 'general', type: 'object'),
                    ]
                )
            ),
        ]
    )]
    public function show(string $id): CertificateResource|JsonResponse
    {
        $certificate = Certificate::query()
            ->where('certificate_code', $id)
            ->first();

        if (! $certificate) {
            return response()->json([
                'message' => 'Certificate not found.',
                'general' => GeneralApiData::array(),
            ], 404);
        }

        if (! $certificate->isVerified()) {
            return response()->json([
                'certificate_code' => $certificate->certificate_code,
                'status' => $certificate->status,
                'message' => 'This certificate is currently pending verification. Please check back later.',
                'general' => GeneralApiData::array(),
            ]);
        }

        $certificate->load('instructorReviews');

        return (new CertificateResource($certificate))
            ->additional(['general' => GeneralApiData::array()]);
    }
}
