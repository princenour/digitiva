<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Projets INTERNES de l'agence (≠ table « projects » = portfolio public).
        Schema::create('agency_projects', function (Blueprint $table) {
            $table->id();
            $table->foreignId('client_id')->nullable()->constrained('clients')->nullOnDelete();
            $table->foreignId('service_id')->nullable()->constrained('services')->nullOnDelete();
            $table->foreignId('department_id')->nullable()->constrained('departments')->nullOnDelete();
            $table->foreignId('manager_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('title');
            $table->text('description')->nullable();
            $table->string('status', 20)->default('planned');    // ProjectStatus
            $table->string('priority', 20)->default('medium');   // Priority
            $table->date('starts_on')->nullable();
            $table->date('deadline_on')->nullable();
            $table->decimal('budget', 14, 2)->nullable();        // FCFA
            $table->timestamps();

            $table->index(['status', 'deadline_on']);
        });

        Schema::create('agency_project_user', function (Blueprint $table) {
            $table->foreignId('agency_project_id')->constrained('agency_projects')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->primary(['agency_project_id', 'user_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('agency_project_user');
        Schema::dropIfExists('agency_projects');
    }
};
