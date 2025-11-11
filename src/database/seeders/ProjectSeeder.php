<?php

namespace Database\Seeders;

use App\Models\Project;
use Illuminate\Database\Seeder;

class ProjectSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Project::create([
            'name' => 'Редизайн сайта',
            'description' => 'Полный редизайн корпоративного сайта компании',
        ]);

        Project::create([
            'name' => 'Разработка мобильного приложения',
            'description' => 'Разработка нового мобильного приложения',
        ]);

        Project::create([
            'name' => 'Интеграция API',
            'description' => 'Интеграция со сторонними API',
        ]);
    }
}
