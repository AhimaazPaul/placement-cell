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
        Schema::create('interview_feedback', function (Blueprint $table) {

            $table->id();

            $table->foreignId('interview_id')->constrained()->onDelete('cascade');

            $table->foreignId('user_id')->constrained()->onDelete('cascade');

            $table->text('technical_feedback')->nullable();

            $table->text('communication_feedback')->nullable();

            $table->text('overall_feedback')->nullable();

            $table->integer('rating')->default(0);

            $table->string('result')->default('pending');
            // selected / rejected / hold

            $table->timestamps();
        });
    }

    /**
     * Reverse migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('interview_feedback');
    }
};