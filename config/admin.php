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
    ],

    'nav' => [
        'Contenu' => [
            ['articles', 'Articles'], ['realisations', 'Réalisations'], ['services', 'Services'],
            ['categories', 'Catégories'], ['temoignages', 'Témoignages'], ['@media', 'Médias'],
        ],
        'Équipe' => [['membres', 'Membres'], ['departements', 'Départements']],
        'Academy' => [['formations', 'Formations'], ['inscriptions', 'Inscriptions']],
        'Relation client' => [['devis', 'Demandes de devis']],
        'Administration' => [['utilisateurs', 'Utilisateurs'], ['roles', 'Rôles'], ['@settings', 'Paramètres']],
    ],
];
