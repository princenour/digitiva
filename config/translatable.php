<?php

use App\Models\AcademyCourse;
use App\Models\Category;
use App\Models\Department;
use App\Models\Member;
use App\Models\Post;
use App\Models\Project;
use App\Models\Service;
use App\Models\Testimonial;

/*
| Contenu bilingue : champs saisis dans l'administration qui possèdent une version traduite.
| Chaque champ « x » a une colonne « x_en ». Vide => le site affiche le texte d'origine (français).
| Pour ajouter une langue : colonne « x_xx » + code dans « locales ». Pour traduire un nouveau champ :
| colonne « x_en » (migration) + nom du champ dans la liste de son modèle.
*/
return [
    'source' => 'fr',
    'locales' => ['en'],

    'fields' => [
        Service::class => ['title', 'summary', 'description', 'features', 'price_info'],
        Project::class => ['title', 'summary', 'description'],
        Post::class => ['title', 'excerpt', 'body'],
        Member::class => ['job_title', 'bio'],
        Testimonial::class => ['author_role', 'quote'],
        AcademyCourse::class => ['title', 'summary', 'description', 'duration', 'price_info'],
        Category::class => ['name'],
        Department::class => ['name', 'description'],
    ],
];
