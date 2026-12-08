<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('client_surveys', function (Blueprint $table) {
            $table->string('public_token', 64)->nullable()->unique()->after('id');
            $table->boolean('public_enabled')->default(true)->after('public_token');
            $table->timestamp('submitted_at')->nullable()->after('completed_at');
        });

        DB::table('client_surveys')
            ->whereNull('public_token')
            ->orderBy('id')
            ->chunkById(100, function ($surveys): void {
                foreach ($surveys as $survey) {
                    DB::table('client_surveys')
                        ->where('id', $survey->id)
                        ->update(['public_token' => Str::random(40)]);
                }
            });
    }

    public function down(): void
    {
        Schema::table('client_surveys', function (Blueprint $table) {
            $table->dropUnique(['public_token']);
            $table->dropColumn(['public_token', 'public_enabled', 'submitted_at']);
        });
    }
};
