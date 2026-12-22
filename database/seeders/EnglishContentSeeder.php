<?php

namespace Database\Seeders;

use App\Enums\CategoryType;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

/**
 * Version anglaise du contenu de démonstration (ContentSeeder / DepartmentSeeder).
 * Ne remplit que les champs anglais encore vides : relançable sans écraser ce qui a été saisi dans l'administration.
 * Commande : php artisan db:seed --class=EnglishContentSeeder
 */
class EnglishContentSeeder extends Seeder
{
    public function run(): void
    {
        $departments = [
            'it-solutions' => ['name' => 'IT & Solutions', 'description' => 'Web and software development, IT solutions.'],
            'design-ui-ux' => ['name' => 'Design & UI/UX', 'description' => 'Graphic design, visual identity and interfaces.'],
            'communication-marketing' => ['name' => 'Communication & Marketing', 'description' => 'Digital communication and online marketing.'],
            'academie' => ['name' => 'Academy', 'description' => 'Training and support for learners.'],
            'direction' => ['name' => 'Management & Administration', 'description' => 'Steering, finance and partner relations.'],
        ];
        foreach ($departments as $slug => $values) {
            $this->fill('departments', ['slug' => $slug], $values);
        }

        $categories = [
            [CategoryType::Service, 'digital', 'Digital'], [CategoryType::Service, 'design', 'Design'],
            [CategoryType::Service, 'conseil', 'Consulting'], [CategoryType::Project, 'web', 'Web'],
            [CategoryType::Post, 'actualites', 'News'],
        ];
        foreach ($categories as [$type, $slug, $name]) {
            $this->fill('categories', ['type' => $type->value, 'slug' => $slug], ['name' => $name]);
        }

        $services = [
            'developpement-web' => ['Web development', 'Custom websites, e-commerce and web applications.', "Showcase and corporate websites\nCustom business web applications\nE-commerce\nSEO and performance optimization", 'From 150,000 FCFA'],
            'developpement-logiciel' => ['Software development', 'Management software and business applications tailored to your processes.', "Management software\nMobile applications\nAPIs and integrations\nOngoing maintenance and evolution", 'On quote'],
            'design-graphique-uiux' => ['Graphic design & UI/UX', 'Visual identity, mockups and user-centred interfaces.', "Logo and brand guidelines\nUI/UX mockups\nPrinted materials\nInteractive prototypes", 'From 50,000 FCFA'],
            'communication-digitale' => ['Digital communication', 'Content strategy and social media management.', "Editorial strategy\nCommunity management\nContent production\nMonthly reporting", 'From 75,000 FCFA / month'],
            'marketing-numerique' => ['Digital marketing', 'Campaigns, acquisition and performance measurement.', "Advertising campaigns\nEmailing\nAnalytics and dashboards\nConversion funnels", 'On quote'],
            'solutions-informatiques' => ['IT solutions', 'Audit, consulting and support for your digital transformation.', "IT audit\nConsulting and architecture\nTeam training\nSecurity and backups", 'On quote'],
        ];
        foreach ($services as $slug => [$title, $summary, $features, $price]) {
            $this->fill('services', ['slug' => $slug], [
                'title' => $title, 'summary' => $summary, 'description' => $summary, 'features' => $features, 'price_info' => $price,
            ]);
        }

        $this->fill('projects', ['slug' => 'projet-exemple'], [
            'title' => 'Sample project', 'summary' => 'Example project, to be replaced from the back-office.',
        ]);
        $this->fill('posts', ['slug' => 'bienvenue-chez-digitiva'], [
            'title' => 'Welcome to DIGITIVA', 'excerpt' => 'Our Junior Enterprise launches its new website.',
            'body' => 'DIGITIVA supports organizations in their digital projects.',
        ]);
        $this->fill('academy_courses', ['slug' => 'initiation-developpement-web'], [
            'title' => 'Introduction to web development', 'summary' => 'HTML, CSS, JavaScript and Laravel basics.',
            'description' => 'A hands-on course to build your first dynamic website.', 'duration' => '6 weeks',
        ]);

        Cache::flush(); // les pages publiques mises en cache sont reconstruites avec l'anglais
    }

    /** Remplit « {colonne}_en » seulement si elle est vide. */
    private function fill(string $table, array $where, array $values): void
    {
        $row = DB::table($table)->where($where)->first();
        if (! $row) {
            return;
        }
        $update = [];
        foreach ($values as $column => $text) {
            if (blank($row->{$column.'_en'} ?? null)) {
                $update[$column.'_en'] = $text;
            }
        }
        if ($update) {
            DB::table($table)->where($where)->update($update);
        }
    }
}
