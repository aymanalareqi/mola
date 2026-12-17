<?php

use App\Filament\Resources\Admins\AdminResource;
use App\Filament\Resources\Roles\RoleResource;
use App\Models\Admin;

return [
    'auth_provider_model' => Admin::class,
    'shield_resource' => [
        'slug' => 'shield/roles',
        'show_model_path' => true,
        'cluster' => null,
        'tabs' => [
            'pages' => true,
            'widgets' => true,
            'resources' => true,
            'custom_permissions' => true,
        ],
    ],
    'resources' => [
        'subject' => 'model',
        'manage' => [
            RoleResource::class => ['viewAny', 'view', 'create', 'update', 'delete'],
        ],
        'exclude' => [AdminResource::class],
    ],
    'custom_permissions' => [
        Admin::PANEL_ACCESS_PERMISSION => 'Access the admin panel',
    ],
    'localization' => [
        'enabled' => true,
        'key' => 'shield',
    ],
];
