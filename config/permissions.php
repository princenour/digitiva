<?php

use App\Enums\RoleSlug;

/*
 | Permissions du back-office (configuration : pas de table dédiée).
 |
 | Vocabulaire, pour chaque module :
 |   <module>.view         consulter
 |   <module>.manage       créer et modifier (inclut .view)
 |   <module>.delete       supprimer
 |   <module>.update_own   modifier uniquement ses propres éléments (tâche assignée, article dont on est l'auteur…)
 | Actions spéciales : posts.publish, quotes.convert, documents.download.
 | '*' = toutes les permissions.
 */

// Modules CRUD : chacun a .view, .manage et .delete.
$modules = [
    'users', 'departments', 'members', 'services', 'categories', 'posts', 'projects', 'courses', 'enrollments',
    'quotes', 'media', 'testimonials', 'clients', 'agency_projects', 'tasks', 'documents', 'invoices', 'payments', 'expenses',
];

/** Droits complets (consulter, créer/modifier, supprimer) sur ces modules. */
$full = fn (string ...$m) => array_merge(...array_map(fn ($x) => ["$x.view", "$x.manage", "$x.delete"], $m));
/** Consultation seule. */
$read = fn (string ...$m) => array_map(fn ($x) => "$x.view", $m);

return [
    'all' => array_merge(
        ['dashboard.view', 'roles.manage', 'settings.manage', 'site.manage'],
        $full(...$modules),
        ['finance.view', 'reports.view', 'analytics.view', 'activity.view',
         'posts.publish', 'quotes.convert', 'documents.download',
         'tasks.update_own', 'posts.update_own', 'documents.update_own'],
    ),

    'roles' => [
        RoleSlug::SuperAdmin->value => ['*'],

        RoleSlug::Admin->value => array_merge(
            ['dashboard.view', 'settings.manage', 'site.manage', 'finance.view', 'reports.view', 'analytics.view', 'activity.view',
             'posts.publish', 'quotes.convert', 'documents.download'],
            $full(...$modules),
        ),

        // Limité à son département (voir 'department_scoped').
        RoleSlug::DepartmentManager->value => array_merge(
            ['dashboard.view', 'quotes.convert'],
            $full('members', 'services', 'projects', 'quotes', 'enrollments', 'media', 'agency_projects', 'tasks'),
        ),

        RoleSlug::ContentEditor->value => array_merge(
            ['dashboard.view'],
            $full('posts', 'projects', 'categories', 'media', 'testimonials'),
        ),

        // Comme l'éditeur, avec publication et contenu du site.
        RoleSlug::CommunicationManager->value => array_merge(
            ['dashboard.view', 'posts.publish', 'site.manage'],
            $full('posts', 'projects', 'categories', 'media', 'testimonials'),
            $read('services'),
        ),

        // Membre actif : voit ses projets et tâches, modifie les siennes, propose des brouillons d'articles.
        RoleSlug::Member->value => array_merge(
            ['dashboard.view', 'tasks.update_own', 'documents.download', 'posts.manage'],
            $read('tasks', 'agency_projects', 'documents', 'members', 'courses'),
        ),

        RoleSlug::Treasurer->value => array_merge(
            ['dashboard.view', 'finance.view', 'reports.view'],
            $full('invoices', 'payments', 'expenses'),
            $read('clients'),
        ),

        RoleSlug::Trainer->value => array_merge(
            ['dashboard.view', 'media.view', 'media.manage'],
            $full('courses', 'enrollments'),
        ),

        // Lecture seule sur tout, sauf utilisateurs, rôles, paramètres et journal d'activité.
        RoleSlug::Observer->value => array_merge(
            ['dashboard.view', 'finance.view', 'reports.view', 'analytics.view', 'documents.download'],
            $read('posts', 'projects', 'services', 'categories', 'testimonials', 'media', 'courses', 'enrollments', 'departments',
                'members', 'clients', 'quotes', 'agency_projects', 'tasks', 'documents', 'invoices', 'payments', 'expenses'),
        ),
    ],

    // Rôles dont l'accès aux données est restreint au département de l'utilisateur.
    'department_scoped' => [RoleSlug::DepartmentManager->value],

    // Rôles limités à « leurs éléments » : projets dont ils font partie, tâches assignées, leurs articles et documents.
    'own_scoped' => [RoleSlug::Member->value],
];
