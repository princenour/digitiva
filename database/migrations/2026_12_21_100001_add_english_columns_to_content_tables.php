<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Version anglaise (« _en ») des textes saisis dans l'administration. Tous les champs sont facultatifs. */
return new class extends Migration
{
    /** table => [colonne => [type, longueur éventuelle]] */
    private const COLUMNS = [
        'services' => ['title' => ['string', 255], 'summary' => ['text'], 'description' => ['longText'], 'features' => ['text'], 'price_info' => ['string', 255]],
        'projects' => ['title' => ['string', 255], 'summary' => ['text'], 'description' => ['longText']],
        'posts' => ['title' => ['string', 255], 'excerpt' => ['text'], 'body' => ['longText']],
        'members' => ['job_title' => ['string', 150], 'bio' => ['text']],
        'testimonials' => ['author_role' => ['string', 150], 'quote' => ['text']],
        'academy_courses' => ['title' => ['string', 255], 'summary' => ['text'], 'description' => ['longText'], 'duration' => ['string', 100], 'price_info' => ['string', 255]],
        'categories' => ['name' => ['string', 120]],
        'departments' => ['name' => ['string', 150], 'description' => ['text']],
    ];

    public function up(): void
    {
        foreach (self::COLUMNS as $table => $columns) {
            Schema::table($table, function (Blueprint $t) use ($columns) {
                foreach ($columns as $name => $def) {
                    match ($def[0]) {
                        'string' => $t->string($name.'_en', $def[1])->nullable(),
                        'longText' => $t->longText($name.'_en')->nullable(),
                        default => $t->text($name.'_en')->nullable(),
                    };
                }
            });
        }
    }

    public function down(): void
    {
        foreach (self::COLUMNS as $table => $columns) {
            Schema::table($table, fn (Blueprint $t) => $t->dropColumn(array_map(fn ($c) => $c.'_en', array_keys($columns))));
        }
    }
};
