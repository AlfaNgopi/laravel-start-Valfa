<?php

return [
    [
        'title' => 'Dashboard',
        'icon' => 'fas-house',
        'route' => 'dashboard',
        'active' => 'dashboard*',
        'permission' => null, // Bebas diakses semua user terautentikasi
    ],
    [
        'title' => 'User Management',
        'icon' => 'fas-users',
        'active' => ['users*', 'roles*', 'permissions*'],
        'permission' => ['view-users', 'view-roles', 'view-permissions'], // Parent muncul jika punya salah satu
        'children' => [
            [
                'title' => 'Users',
                'icon' => 'fas-user',
                'route' => 'users.index',
                'active' => 'users*',
                'permission' => 'view-users',
            ],
            [
                'title' => 'Roles',
                'icon' => 'fas-shield',
                'route' => 'roles.index',
                'active' => 'roles*',
                'permission' => 'view-roles',
            ],
            [
                'title' => 'Permissions',
                'icon' => 'fas-key',
                'route' => 'permissions.index',
                'active' => 'permissions*',
                'permission' => 'view-permissions',
            ],
        ],
    ],
    [
        'title' => 'Example',
        'icon' => 'fas-list',
        // 'route' => 'examples.index',
        'active' => ['example_models*', 'many*'],
        'permission' => ['view-example_models', 'view-manys'],
        'children' => [
            [
                'title' => 'Examples',
                'icon' => 'fas-list',
                'route' => 'example_models.index',
                'active' => 'example_models*',
                'permission' => 'view-example_models',
            ],
            [
                'title' => 'Example Many',
                'icon' => 'fas-list',
                'route' => 'manys.index',
                'active' => 'manys*',
                'permission' => 'view-manys',
            ],
        ],

    ],
    
];