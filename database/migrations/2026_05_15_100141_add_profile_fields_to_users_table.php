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

        $table->string('phone')->nullable();
        $table->date('dob')->nullable();
        $table->text('address')->nullable();

        $table->string('college')->nullable();
        $table->string('department')->nullable();
        $table->string('year')->nullable();
        $table->string('cgpa')->nullable();

        $table->text('skills')->nullable();
        $table->text('soft_skills')->nullable();

        $table->string('github')->nullable();
        $table->string('linkedin')->nullable();
        $table->string('portfolio')->nullable();

        $table->string('resume')->nullable();

    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            //
        });
    }
};
