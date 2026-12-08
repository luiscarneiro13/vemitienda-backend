<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('client_survey_templates', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('industry')->index();
            $table->text('description')->nullable();
            $table->json('schema');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('prospect_clients', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('contact_name')->nullable();
            $table->string('phone')->nullable();
            $table->string('email')->nullable();
            $table->string('city')->nullable();
            $table->string('country', 10)->nullable()->default('VE');
            $table->string('industry')->nullable()->index();
            $table->text('notes')->nullable();
            $table->foreignId('created_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('client_surveys', function (Blueprint $table) {
            $table->id();
            $table->foreignId('template_id')
                ->constrained('client_survey_templates')
                ->cascadeOnDelete();
            $table->foreignId('prospect_client_id')
                ->constrained('prospect_clients')
                ->cascadeOnDelete();
            $table->foreignId('created_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();
            $table->string('title');
            $table->string('status')->default('in_progress')->index();
            $table->string('complexity_level')->nullable();
            $table->json('answers')->nullable();
            $table->text('internal_notes')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('client_surveys');
        Schema::dropIfExists('prospect_clients');
        Schema::dropIfExists('client_survey_templates');
    }
};
