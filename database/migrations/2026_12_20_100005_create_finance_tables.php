<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('invoices', function (Blueprint $table) {
            $table->id();
            $table->string('number', 30)->unique();
            $table->foreignId('client_id')->constrained('clients')->restrictOnDelete();
            $table->foreignId('agency_project_id')->nullable()->constrained('agency_projects')->nullOnDelete();
            $table->string('status', 20)->default('draft');      // InvoiceStatus (« en retard » est calculé)
            $table->date('issued_on');
            $table->date('due_on');
            $table->decimal('amount', 14, 2);                    // FCFA
            $table->text('description')->nullable();
            $table->timestamps();

            $table->index(['status', 'due_on']);
        });

        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('invoice_id')->constrained('invoices')->cascadeOnDelete();
            $table->foreignId('recorded_by')->nullable()->constrained('users')->nullOnDelete();
            $table->decimal('amount', 14, 2);
            $table->date('paid_on');
            $table->string('method', 20)->default('bank_transfer'); // PaymentMethod
            $table->string('reference', 100)->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index('paid_on');
        });

        Schema::create('expenses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('agency_project_id')->nullable()->constrained('agency_projects')->nullOnDelete();
            $table->foreignId('recorded_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('label');
            $table->string('category', 20)->default('other');    // ExpenseCategory
            $table->decimal('amount', 14, 2);
            $table->date('spent_on');
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index('spent_on');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('expenses');
        Schema::dropIfExists('payments');
        Schema::dropIfExists('invoices');
    }
};
