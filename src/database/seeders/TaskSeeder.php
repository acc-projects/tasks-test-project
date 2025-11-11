<?php

namespace Database\Seeders;

use App\Models\Task;
use App\Models\Project;
use App\Models\User;
use App\Enums\TaskStatus;
use Illuminate\Database\Seeder;

class TaskSeeder extends Seeder
{
    public function run(): void
    {
        $projects = Project::all();
        $users = User::all();

        if ($projects->isEmpty() || $users->isEmpty()) {
            return;
        }

        $tasks = [
            [
                'title' => 'Дизайн главной страницы',
                'description' => 'Создать новый дизайн для главной страницы',
                'status' => TaskStatus::PLANNED,
            ],
            [
                'title' => 'Реализация аутентификации пользователей',
                'description' => 'Настроить систему входа и регистрации',
                'status' => TaskStatus::IN_PROGRESS,
                'assignee_id' => $users->where('email', env('TEST_EMAIL', 'admin@example.com'))->first()->id,
            ],
            [
                'title' => 'Написание документации API',
                'description' => 'Документировать все конечные точки API',
                'status' => TaskStatus::DONE,
                'assignee_id' => $users->where('email', env('TEST_EMAIL', 'admin@example.com'))->first()->id,
            ],
            [
                'title' => 'Оптимизация базы данных',
                'description' => 'Оптимизировать запросы и индексы базы данных',
                'status' => TaskStatus::PLANNED,
                'assignee_id' => $users->where('email', env('TEST_EMAIL', 'admin@example.com'))->first()->id,
            ],
        ];

        foreach ($tasks as $taskData) {
            Task::create(array_merge($taskData, [
                'project_id' => $projects->random()->id,
                'due_date' => now()->addDays(rand(1, 30)),
            ]));
        }

        $this->command->info('Created ' . count($tasks) . ' tasks with real user assignments.');
    }
}
