<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ResumeTemplate;
use Illuminate\Support\Str;

class ResumeTemplateSeeder extends Seeder
{
    public function run(): void
    {
        ResumeTemplate::insert([
            [
                'name' => 'Modern',
                'slug' => Str::slug('Modern'),
                'description' => 'Clean and professional modern layout',
                'is_active' => 1,
                'active' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Classic',
                'slug' => Str::slug('Classic'),
                'description' => 'Traditional ATS-friendly format',
                'is_active' => 1,
                'active' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Creative',
                'slug' => Str::slug('Creative'),
                'description' => 'Stylish design for creative roles',
                'is_active' => 1,
                'active' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}