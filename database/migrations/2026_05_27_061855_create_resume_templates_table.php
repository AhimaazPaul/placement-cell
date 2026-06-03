<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('resume_templates', function (Blueprint $table) {

            $table->id();

            $table->string('name'); // Template name (Modern, Classic, etc.)

            $table->string('preview_image')->nullable(); // optional UI preview

            $table->text('description')->nullable();

            $table->boolean('is_active')->default(true);

            $table->timestamps();

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('resume_templates');
    }
};