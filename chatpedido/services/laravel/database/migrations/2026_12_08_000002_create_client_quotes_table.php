<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('client_quotes', function (Blueprint $table) {
            $table->id();
            $table->string('quote_number')->unique();
            $table->foreignId('client_survey_id')->constrained('client_surveys')->cascadeOnDelete();
            $table->foreignId('prospect_client_id')->constrained('prospect_clients')->cascadeOnDelete();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('title');
            $table->string('status')->default('draft')->index();
            $table->string('commercial_model')->default('medida');
            $table->decimal('hourly_rate', 8, 2)->default(10.00);
            $table->decimal('discount_pct', 5, 2)->default(0.00);
            $table->decimal('monthly_support_fee', 8, 2)->default(50.00);
            $table->decimal('total_hours', 8, 2)->default(0.00);
            $table->decimal('total_weeks', 5, 1)->default(0.0);
            $table->decimal('subtotal', 10, 2)->default(0.00);
            $table->decimal('discount_amount', 10, 2)->default(0.00);
            $table->decimal('total', 10, 2)->default(0.00);
            $table->json('phases');
            $table->json('external_costs')->nullable();
            $table->json('warnings')->nullable();
            $table->text('payment_terms')->nullable();
            $table->date('valid_until')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('client_quotes');
    }
};
