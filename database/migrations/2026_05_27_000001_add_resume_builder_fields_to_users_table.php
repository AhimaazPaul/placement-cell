<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {

            $table->text('career_objective')->nullable();

            $table->longText('projects')->nullable();

            $table->longText('achievements')->nullable();

            $table->string('languages')->nullable();

            $table->string('hobbies')->nullable();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {

            $table->dropColumn([

                'career_objective',
                'projects',
                'achievements',
                'languages',
                'hobbies',

            ]);

        });
    }
};