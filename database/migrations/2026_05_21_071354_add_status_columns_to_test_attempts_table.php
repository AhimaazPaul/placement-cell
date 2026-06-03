<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('test_attempts', function (Blueprint $table) {

            $table->boolean('is_completed')
                ->default(false);

            $table->timestamp('started_at')
                ->nullable();

            $table->timestamp('completed_at')
                ->nullable();

        });
    }

    public function down(): void
    {
        Schema::table('test_attempts', function (Blueprint $table) {

            $table->dropColumn([
                'is_completed',
                'started_at',
                'completed_at'
            ]);

        });
    }
};