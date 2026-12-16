<?php

namespace Database\Seeders;

use App\Enums\CategoryType;
use App\Enums\CourseLevel;
use App\Models\AcademyCourse;
use App\Models\Category;
use App\Models\Department;
use App\Models\Post;
use App\Models\Project;
use App\Models\Service;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\Seeder;

/** Contenu de démarrage (modifiable ensuite depuis le back-office). */
class ContentSeeder extends Seeder
{
    public function run(): void
    {
        $dep = fn (string $slug) => Department::where('slug', $slug)->value('id');

        $serviceCats = collect(['Digital', 'Design', 'Conseil'])->mapWithKeys(fn ($n) => [
            $n => Category::updateOrCreate(
                ['type' => CategoryType::Service->value, 'slug' => \Illuminate\Support\Str::slug($n)],
                ['name' => $n]
            )->id,
        ]);

        $services = [
            ['Développement web', 'it-solutions', 'Digital', 'Sites vitrines, e-commerce et applications web sur mesure.', "Sites vitrines et institutionnels\nApplications web métier\nE-commerce\nOptimisation SEO et performance", 'À partir de 150 000 FCFA'],
            ['Développement logiciel', 'it-solutions', 'Digital', 'Logiciels de gestion et applications métier adaptés à vos processus.', "Logiciels de gestion\nApplications mobiles\nAPI et intégrations\nMaintenance évolutive", 'Sur devis'],
            ['Design graphique & UI/UX', 'design-ui-ux', 'Design', 'Identité visuelle, maquettes et interfaces centrées utilisateur.', "Logo et charte graphique\nMaquettes UI/UX\nSupports imprimés\nPrototypes interactifs", 'À partir de 50 000 FCFA'],
            ['Communication digitale', 'communication-marketing', 'Digital', 'Stratégie de contenu et animation de vos réseaux.', "Stratégie éditoriale\nCommunity management\nProduction de contenus\nReporting mensuel", 'À partir de 75 000 FCFA / mois'],
            ['Marketing numérique', 'communication-marketing', 'Digital', 'Campagnes, acquisition et mesure de performance.', "Campagnes publicitaires\nEmailing\nAnalyse et tableaux de bord\nTunnels de conversion", 'Sur devis'],
            ['Solutions informatiques', 'it-solutions', 'Conseil', 'Audit, conseil et accompagnement de votre transformation numérique.', "Audit informatique\nConseil et architecture\nFormation des équipes\nSécurité et sauvegardes", 'Sur devis'],
        ];

        foreach ($services as $i => [$title, $depSlug, $cat, $summary, $features, $price]) {
            Service::updateOrCreate(['slug' => \Illuminate\Support\Str::slug($title)], [
                'title' => $title, 'department_id' => $dep($depSlug), 'category_id' => $serviceCats[$cat],
                'summary' => $summary, 'description' => $summary, 'features' => $features,
                'price_info' => $price, 'is_published' => true, 'sort_order' => $i + 1,
            ]);
        }

        $projCat = Category::updateOrCreate(
            ['type' => CategoryType::Project->value, 'slug' => 'web'], ['name' => 'Web']
        );
        $postCat = Category::updateOrCreate(
            ['type' => CategoryType::Post->value, 'slug' => 'actualites'], ['name' => 'Actualités']
        );

        Project::updateOrCreate(['slug' => 'projet-exemple'], [
            'title' => 'Projet exemple', 'summary' => 'Exemple de réalisation à remplacer depuis le back-office.',
            'technologies' => 'Laravel, Tailwind CSS, PostgreSQL', 'category_id' => $projCat->id,
            'service_id' => Service::where('slug', 'developpement-web')->value('id'),
            'is_featured' => true, 'published_at' => now(),
        ]);

        Post::updateOrCreate(['slug' => 'bienvenue-chez-digitiva'], [
            'title' => 'Bienvenue chez DIGITIVA', 'excerpt' => 'Notre Junior Entreprise ouvre son nouveau site.',
            'body' => 'DIGITIVA accompagne les organisations dans leurs projets numériques.',
            'category_id' => $postCat->id, 'author_id' => User::query()->value('id'),
            'status' => 'published', 'published_at' => now(),
        ]);

        AcademyCourse::updateOrCreate(['slug' => 'initiation-developpement-web'], [
            'title' => 'Initiation au développement web', 'summary' => 'HTML, CSS, JavaScript et bases de Laravel.',
            'description' => 'Une formation pratique pour construire son premier site dynamique.',
            'level' => CourseLevel::Beginner->value, 'duration' => '6 semaines',
            'starts_at' => now()->addMonth()->toDateString(), 'seats' => 20, 'is_open' => true,
        ]);

        foreach ([
            'site_name' => 'DIGITIVA', 'site_tagline' => 'Build your future',
            'contact_email' => 'contact@digitiva.test', 'contact_phone' => '', 'contact_address' => 'Lomé, Togo',
        ] as $key => $value) {
            Setting::firstOrCreate(['key' => $key], ['value' => $value, 'group' => 'general']);
        }
    }
}
