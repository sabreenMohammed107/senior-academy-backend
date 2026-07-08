<?php

namespace App\Http\Controllers;

use OpenApi\Attributes as OA;

#[OA\Info(
    version: '1.0.0',
    title: 'Senior Academy API',
    description: 'Public REST API for the Senior Academy certificate verification portal, consumed by the Next.js frontend.'
)]
#[OA\Server(url: '/', description: 'Current environment')]
#[OA\Tag(name: 'Certificates', description: 'Certificate verification and lookup endpoints')]
abstract class Controller
{
    //
}
