<?php

use App\Enums\RoleSlug;

/*
 | Permissions du back-office. Stockées en configuration (pas de table
 | supplémentaire : le modèle de données reste celui du schéma de référence).
 | '*' = toutes les permissions.
 */
return [
    'all' => [
        'dashboard.view',
        'users.manage',
        'roles.manage',
        'departments.manage',
        'members.manage',
        'services.manage',
        'categories.manage',
        'posts.manage',
        'projects.manage',
        'courses.manage',
        'enrollments.manage',
        'quotes.manage',
        'media.manage',
        'settings.manage',
        'testimonials.manage',
    ],

    'roles' => [
        RoleSlug::SuperAdmin->value => ['*'],

        RoleSlug::Admin->value => [
            'dashboard.view', 'users.manage', 'departments.manage', 'members.manage',
            'services.manage', 'categories.manage', 'posts.manage', 'projects.manage',
            'courses.manage', 'enrollments.manage', 'quotes.manage', 'media.manage',
            'settings.manage', 'testimonials.manage',
        ],

        // Limité à son département (voir Policies / scope departmentScoped).
        RoleSlug::DepartmentManager->value => [
            'dashboard.view', 'members.manage', 'services.manage', 'projects.manage',
            'quotes.manage', 'enrollments.manage', 'media.manage',
        ],

        RoleSlug::ContentEditor->value => [
            'dashboard.view', 'posts.manage', 'projects.manage', 'categories.manage',
            'media.manage', 'testimonials.manage',
        ],
    ],

    // Rôles dont l'accès aux données est restreint au département de l'utilisateur.
    'department_scoped' => [RoleSlug::DepartmentManager->value],
];
