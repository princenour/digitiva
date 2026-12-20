<?php

use App\Admin\Resources;

/*
 | Registre des modules CRUD du back-office. Clé = segment d'URL (/admin/{clé}).
 | Les médias et les paramètres ont leurs propres contrôleurs.
 */
return [
    'resources' => [
        'articles' => Resources\PostResource::class,
        'realisations' => Resources\ProjectResource::class,
        'services' => Resources\ServiceResource::class,
        'categories' => Resources\CategoryResource::class,
        'membres' => Resources\MemberResource::class,
        'departements' => Resources\DepartmentResource::class,
        'formations' => Resources\CourseResource::class,
        'inscriptions' => Resources\EnrollmentResource::class,
        'devis' => Resources\QuoteResource::class,
        'utilisateurs' => Resources\UserResource::class,
        'roles' => Resources\RoleResource::class,
        'temoignages' => Resources\TestimonialResource::class,
        'clients' => Resources\ClientResource::class,
        'projets' => Resources\AgencyProjectResource::class,
        'taches' => Resources\TaskResource::class,
        'documents' => Resources\DocumentResource::class,
        'factures' => Resources\InvoiceResource::class,
        'paiements' => Resources\PaymentResource::class,
        'depenses' => Resources\ExpenseResource::class,
        'journal' => Resources\ActivityLogResource::class,
    ],

    /*
     | Pages hors moteur CRUD : clé => [route, permission, motif de route actif].
     | Aucune page n'apparaît dans le menu sans la permission correspondante.
     */
    'pages' => [
        '@media' => ['admin.media.index', 'media.manage', 'admin.media.*'],
        '@settings' => ['admin.settings.edit', 'settings.manage', 'admin.settings.*'],
        '@board' => ['admin.tasks.board', 'tasks.manage', 'admin.tasks.board'],
        '@calendar' => ['admin.calendar', 'dashboard.view', 'admin.calendar'],
        '@finance' => ['admin.finance', 'finance.view', 'admin.finance'],
        '@analytics' => ['admin.analytics', 'analytics.view', 'admin.analytics'],
        '@reports' => ['admin.reports', 'reports.view', 'admin.reports*'],
        '@notifications' => ['admin.notifications', 'dashboard.view', 'admin.notifications'],
        '@site' => ['admin.site', 'site.manage', 'admin.site'],
        '@sitecontent' => ['admin.site.content', 'site.manage', 'admin.site.content*'],
    ],

    // [clé, libellé, icône]. Aperçu / Espace de travail / Relations / Organisation / Site web / Academy / Finance / Analyse / Système.
    'nav' => [
        'Espace de travail' => [
            ['projets', 'Projets internes', 'folder'], ['taches', 'Tâches', 'check-square'], ['@board', 'Tableau des tâches', 'kanban'], ['@calendar', 'Calendrier', 'calendar'],
        ],
        'Relations' => [['clients', 'Clients', 'briefcase'], ['devis', 'Demandes de devis', 'inbox']],
        'Organisation' => [
            ['departements', 'Départements', 'building'], ['membres', 'Membres', 'users'], ['utilisateurs', 'Utilisateurs', 'user'],
            ['roles', 'Rôles', 'shield'], ['documents', 'Documents', 'file'],
        ],
        'Site web' => [
            ['@site', 'Vue d\'ensemble', 'globe'], ['@sitecontent', 'Contenu du site', 'edit'], ['services', 'Services', 'briefcase'],
            ['realisations', 'Réalisations', 'layout'], ['articles', 'Blog', 'file'], ['categories', 'Catégories', 'tag'],
            ['temoignages', 'Témoignages', 'quote'], ['@media', 'Médiathèque', 'image'],
        ],
        'Academy' => [['formations', 'Formations', 'graduation'], ['inscriptions', 'Inscriptions', 'clipboard']],
        'Finance' => [['@finance', 'Vue d\'ensemble', 'wallet'], ['factures', 'Factures', 'receipt'], ['paiements', 'Paiements', 'coins'], ['depenses', 'Dépenses', 'trending-down']],
        'Analyse' => [['@analytics', 'Statistiques', 'chart'], ['@reports', 'Rapports', 'table']],
        'Système' => [['@notifications', 'Notifications', 'bell'], ['journal', 'Journal d\'activité', 'history'], ['@settings', 'Paramètres', 'settings']],
    ],
];
