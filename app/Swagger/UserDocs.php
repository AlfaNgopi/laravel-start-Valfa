<?php

namespace App\Swagger;

use OpenApi\Spec as OA;

class UserDocs
{
    #[OA\Operation\Get(
        path: '/api/users',
        summary: 'Daftar user dengan pagination dan pencarian (Admin only)',
        security: [new OA\Security\Requirement(scheme: 'sanctum')],
        tags: ['Users'],
        parameters: [
            new OA\Parameter\Query(name: 'per_page', required: false, schema: new OA\Schema(type: 'integer', default: 10)),
            new OA\Parameter\Query(name: 'page', required: false, schema: new OA\Schema(type: 'integer', default: 1)),
            new OA\Parameter\Query(name: 'search', required: false, description: 'Cari berdasarkan name atau email', schema: new OA\Schema(type: 'string')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Users retrieved successfully.'),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 403, description: 'Forbidden (Admin only)'),
        ]
    )]
    public function index(): void {}

    #[OA\Operation\Post(
        path: '/api/users',
        summary: 'Membuat user baru (Admin only)',
        security: [new OA\Security\Requirement(scheme: 'sanctum')],
        tags: ['Users'],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\MediaType\Json(
                required: ['name', 'email', 'password', 'password_confirmation'],
                properties: [
                    new OA\Property(property: 'name', schema: new OA\Schema(type: 'string', example: 'John Doe')),
                    new OA\Property(property: 'email', schema: new OA\Schema(type: 'string', format: 'email', example: 'john@example.com')),
                    new OA\Property(property: 'password', schema: new OA\Schema(type: 'string', format: 'password', example: 'secret123')),
                    new OA\Property(property: 'password_confirmation', schema: new OA\Schema(type: 'string', format: 'password', example: 'secret123')),
                    new OA\Property(property: 'theme_preference', schema: new OA\Schema(type: 'string', enum: ['light', 'dark', 'system'], example: 'system')),
                    new OA\Property(property: 'roles', schema: new OA\Schema(type: 'array', items: new OA\Schema(type: 'integer', example: 2))),
                ]
            )
        ),
        responses: [
            new OA\Response(response: 201, description: 'User created successfully.'),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 403, description: 'Forbidden (Admin only)'),
            new OA\Response(response: 422, description: 'Validation error'),
        ]
    )]
    public function store(): void {}

    #[OA\Operation\Get(
        path: '/api/users/{id}',
        summary: 'Detail user berdasarkan ID (Admin only)',
        security: [new OA\Security\Requirement(scheme: 'sanctum')],
        tags: ['Users'],
        parameters: [
            new OA\Parameter\Path(name: 'id', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'User retrieved successfully.'),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 403, description: 'Forbidden (Admin only)'),
            new OA\Response(response: 404, description: 'User not found.'),
        ]
    )]
    public function show(): void {}

    #[OA\Operation\Put(
        path: '/api/users/{id}',
        summary: 'Update user berdasarkan ID (Admin only)',
        security: [new OA\Security\Requirement(scheme: 'sanctum')],
        tags: ['Users'],
        parameters: [
            new OA\Parameter\Path(name: 'id', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\MediaType\Json(
                properties: [
                    new OA\Property(property: 'name', schema: new OA\Schema(type: 'string', example: 'John Doe Updated')),
                    new OA\Property(property: 'email', schema: new OA\Schema(type: 'string', format: 'email', example: 'john.updated@example.com')),
                    new OA\Property(property: 'password', schema: new OA\Schema(type: 'string', format: 'password', example: 'newsecret123')),
                    new OA\Property(property: 'password_confirmation', schema: new OA\Schema(type: 'string', format: 'password', example: 'newsecret123')),
                    new OA\Property(property: 'theme_preference', schema: new OA\Schema(type: 'string', enum: ['light', 'dark', 'system'], example: 'dark')),
                    new OA\Property(property: 'roles', schema: new OA\Schema(type: 'array', items: new OA\Schema(type: 'integer', example: 2))),
                ]
            )
        ),
        responses: [
            new OA\Response(response: 200, description: 'User updated successfully.'),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 403, description: 'Forbidden (Admin only)'),
            new OA\Response(response: 404, description: 'User not found.'),
            new OA\Response(response: 422, description: 'Validation error'),
        ]
    )]
    public function update(): void {}

    #[OA\Operation\Delete(
        path: '/api/users/{id}',
        summary: 'Hapus user berdasarkan ID (Admin only)',
        security: [new OA\Security\Requirement(scheme: 'sanctum')],
        tags: ['Users'],
        parameters: [
            new OA\Parameter\Path(name: 'id', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'User deleted successfully.'),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 403, description: 'Forbidden (Admin only)'),
            new OA\Response(response: 404, description: 'User not found.'),
            new OA\Response(response: 422, description: 'Cannot delete your own account.'),
        ]
    )]
    public function destroy(): void {}
}
