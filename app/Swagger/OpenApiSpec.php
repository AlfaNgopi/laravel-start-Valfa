<?php

namespace App\Swagger;

use OpenApi\Spec as OA;

#[OA\Info(
    version: '1.0.0',
    title: 'Laravel Starter API Documentation',
    description: 'Dokumentasi API untuk Auth, Users, dan Examples.'
)]
#[OA\Server(
    url: L5_SWAGGER_CONST_HOST,
    description: 'API Server'
)]
#[OA\Security\Scheme\Http(
    component: 'sanctum',
    scheme: 'bearer',
    description: 'Masukkan token Sanctum yang didapat dari endpoint /api/login'
)]
class OpenApiSpec
{
}
