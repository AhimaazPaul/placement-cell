<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('skill_analytics', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')->constrained()->onDelete('cascade');

            $table->integer('aptitude_score')->default(0);
            $table->integer('verbal_score')->default(0);
            $table->integer('logical_score')->default(0);
            $table->integer('technical_score')->default(0);

            $table->integer('total_tests')->default(0);
            $table->float('overall_percentage')->default(0);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('skill_analytics');
    }
};