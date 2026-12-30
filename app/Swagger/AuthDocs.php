<?php

namespace App\Swagger;

use OpenApi\Spec as OA;

class AuthDocs
{
    #[OA\Operation\Post(
        path: '/api/login',
        summary: 'Login user dan mendapatkan token Sanctum',
        tags: ['Auth'],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\MediaType\Json(
                required: ['email', 'password'],
                properties: [
                    new OA\Property(property: 'email', schema: new OA\Schema(type: 'string', format: 'email', example: 'admin@example.com')),
                    new OA\Property(property: 'password', schema: new OA\Schema(type: 'string', format: 'password', example: 'password')),
                ]
            )
        ),
        responses: [
            new OA\Response(
                response: 200,
                description: 'Login berhasil',
                content: new OA\MediaType\Json(
                    properties: [
                        new OA\Property(property: 'token', schema: new OA\Schema(type: 'string', example: '1|abcdef123456...')),
                        new OA\Property(property: 'user', schema: new OA\Schema(type: 'object')),
                    ]
                )
            ),
            new OA\Response(response: 422, description: 'Kredensial tidak valid'),
        ]
    )]
    public function login(): void {}

    #[OA\Operation\Post(
        path: '/api/logout',
        summary: 'Logout user dan menghapus token aktif',
        security: [new OA\Security\Requirement(scheme: 'sanctum')],
        tags: ['Auth'],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Logout berhasil',
                content: new OA\MediaType\Json(
                    properties: [
                        new OA\Property(property: 'message', schema: new OA\Schema(type: 'string', example: 'Logged out successfully')),
                    ]
                )
            ),
            new OA\Response(response: 401, description: 'Unauthenticated'),
        ]
    )]
    public function logout(): void {}

    #[OA\Operation\Get(
        path: '/api/me',
        summary: 'Mengambil profil user yang sedang login',
        security: [new OA\Security\Requirement(scheme: 'sanctum')],
        tags: ['Auth'],
        responses: [
            new OA\Response(response: 200, description: 'User retrieved successfully.'),
            new OA\Response(response: 401, description: 'Unauthenticated'),
        ]
    )]
    public function me(): void {}
}
