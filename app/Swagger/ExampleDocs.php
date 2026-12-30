<?php

namespace App\Swagger;

use OpenApi\Spec as OA;

class ExampleDocs
{
    #[OA\Operation\Get(
        path: '/api/examples',
        summary: 'Daftar example dengan pagination dan pencarian',
        security: [new OA\Security\Requirement(scheme: 'sanctum')],
        tags: ['Examples'],
        parameters: [
            new OA\Parameter\Query(name: 'per_page', required: false, schema: new OA\Schema(type: 'integer', default: 10)),
            new OA\Parameter\Query(name: 'page', required: false, schema: new OA\Schema(type: 'integer', default: 1)),
            new OA\Parameter\Query(name: 'search', required: false, description: 'Cari berdasarkan name atau description', schema: new OA\Schema(type: 'string')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Examples retrieved successfully.'),
            new OA\Response(response: 401, description: 'Unauthenticated'),
        ]
    )]
    public function index(): void {}

    #[OA\Operation\Post(
        path: '/api/examples',
        summary: 'Membuat example baru',
        security: [new OA\Security\Requirement(scheme: 'sanctum')],
        tags: ['Examples'],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\MediaType\Json(
                required: ['name', 'description', 'date', 'number', 'foreign_id'],
                properties: [
                    new OA\Property(property: 'name', schema: new OA\Schema(type: 'string', example: 'Sample Name')),
                    new OA\Property(property: 'description', schema: new OA\Schema(type: 'string', example: 'Sample description')),
                    new OA\Property(property: 'date', schema: new OA\Schema(type: 'string', format: 'date', example: '2026-12-30')),
                    new OA\Property(property: 'number', schema: new OA\Schema(type: 'integer', example: 10)),
                    new OA\Property(property: 'enum', schema: new OA\Schema(type: 'string', enum: ['option1', 'option2', 'option3'], example: 'option1')),
                    new OA\Property(property: 'checkbox', schema: new OA\Schema(type: 'boolean', example: true)),
                    new OA\Property(property: 'foreign_id', schema: new OA\Schema(type: 'integer', example: 1)),
                    new OA\Property(property: 'hasmany', schema: new OA\Schema(type: 'array', items: new OA\Schema(type: 'integer', example: 1))),
                ]
            )
        ),
        responses: [
            new OA\Response(response: 201, description: 'Example created successfully.'),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 422, description: 'Validation error'),
        ]
    )]
    public function store(): void {}

    #[OA\Operation\Get(
        path: '/api/examples/{id}',
        summary: 'Detail example berdasarkan ID',
        security: [new OA\Security\Requirement(scheme: 'sanctum')],
        tags: ['Examples'],
        parameters: [
            new OA\Parameter\Path(name: 'id', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Example retrieved successfully.'),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 404, description: 'Example not found.'),
        ]
    )]
    public function show(): void {}

    #[OA\Operation\Put(
        path: '/api/examples/{id}',
        summary: 'Update example berdasarkan ID',
        security: [new OA\Security\Requirement(scheme: 'sanctum')],
        tags: ['Examples'],
        parameters: [
            new OA\Parameter\Path(name: 'id', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\MediaType\Json(
                required: ['name', 'description', 'date', 'number', 'foreign_id'],
                properties: [
                    new OA\Property(property: 'name', schema: new OA\Schema(type: 'string', example: 'Updated Name')),
                    new OA\Property(property: 'description', schema: new OA\Schema(type: 'string', example: 'Updated description')),
                    new OA\Property(property: 'date', schema: new OA\Schema(type: 'string', format: 'date', example: '2026-12-30')),
                    new OA\Property(property: 'number', schema: new OA\Schema(type: 'integer', example: 20)),
                    new OA\Property(property: 'enum', schema: new OA\Schema(type: 'string', enum: ['option1', 'option2', 'option3'], example: 'option2')),
                    new OA\Property(property: 'checkbox', schema: new OA\Schema(type: 'boolean', example: false)),
                    new OA\Property(property: 'foreign_id', schema: new OA\Schema(type: 'integer', example: 1)),
                    new OA\Property(property: 'hasmany', schema: new OA\Schema(type: 'array', items: new OA\Schema(type: 'integer', example: 1))),
                ]
            )
        ),
        responses: [
            new OA\Response(response: 200, description: 'Example updated successfully.'),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 404, description: 'Example not found.'),
            new OA\Response(response: 422, description: 'Validation error'),
        ]
    )]
    public function update(): void {}

    #[OA\Operation\Delete(
        path: '/api/examples/{id}',
        summary: 'Hapus example berdasarkan ID',
        security: [new OA\Security\Requirement(scheme: 'sanctum')],
        tags: ['Examples'],
        parameters: [
            new OA\Parameter\Path(name: 'id', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Example deleted successfully.'),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 404, description: 'Example not found.'),
        ]
    )]
    public function destroy(): void {}
}
