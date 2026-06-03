<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('resume_templates', function (Blueprint $table) {

            // ensure slug exists (if missing in some setups)
            if (!Schema::hasColumn('resume_templates', 'slug')) {
                $table->string('slug')->unique()->after('name');
            }

            // ensure preview_image exists (fix your error)
            if (!Schema::hasColumn('resume_templates', 'preview_image')) {
                $table->string('preview_image')->nullable()->after('slug');
            }

            // avoid confusion: keep only ONE active field
            if (!Schema::hasColumn('resume_templates', 'is_active')) {
                $table->boolean('is_active')->default(true)->after('description');
            }

            // if "active" exists, we will NOT remove automatically (safe migration)
        });
    }

    public function down(): void
    {
        // optional rollback
    }
};