<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;

class TestApiEndpoints extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'api:test';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Test API endpoints';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $baseUrl = env('BASE_URL', 'http://localhost:8000/api');

        $this->info('Тестирование API endpoints...');

        // Тестирование регистрации нового пользователя
        $this->info('1. Тестирование регистрации...');
        $testEmail = 'test' . rand(1000, 9999) . '@example.com';

        $response = Http::post("$baseUrl/register", [
            'name' => 'Тестовый Пользователь',
            'email' => $testEmail,
            'password' => 'password',
            'password_confirmation' => 'password',
        ]);

        if ($response->successful()) {
            $this->info('✅ Регистрация успешна');
            $token = $response->json('data.token');
        } else {
            $this->error('❌ Ошибка регистрации: ' . $response->body());

            // Попробуем войти с существующим пользователем
            $this->info('Попытка входа с существующим пользователем...');
            $response = Http::post("$baseUrl/login", [
                'email' => env('TEST_EMAIL', 'admin@example.com'),
                'password' => 'password',
            ]);

            if ($response->successful()) {
                $this->info('✅ Вход успешен');
                $token = $response->json('data.token');
            } else {
                $this->error('❌ Вход также не удался: ' . $response->body());
                return;
            }
        }

        $projectId = 1;
        // Тестирование создания задачи
        $this->info('2. Тестирование создания задачи...');
        $response = Http::withToken($token)
            ->post("$baseUrl/projects/{$projectId}/tasks", [
                'title' => 'Тестовая задача из API',
                'description' => 'Это тестовая задача, созданная через API',
                'status' => 'planned',
                'due_date' => now()->addWeek()->toDateString(),
            ]);

        if ($response->successful()) {
            $this->info('✅ Создание задачи успешно');
            $taskId = $response->json('data.id');
        } else {
            $this->error('❌ Ошибка создания задачи: ' . $response->body());
            return;
        }

        // Тестирование получения списка задач
        $this->info('3. Тестирование получения списка задач...');
        $response = Http::withToken($token)
            ->get("$baseUrl/projects/{$projectId}/tasks");

        if ($response->successful()) {
            $tasksCount = count($response->json('data.data') ?? []);
            $this->info("✅ Получение списка задач успешно (найдено {$tasksCount} задач)");
        } else {
            $this->error('❌ Ошибка получения списка задач: ' . $response->body());
        }

        // Тестирование получения одной задачи
        $this->info('4. Тестирование получения одной задачи...');
        $response = Http::withToken($token)
            ->get("$baseUrl/tasks/{$taskId}");

        if ($response->successful()) {
            $this->info('✅ Получение задачи успешно');
        } else {
            $this->error('❌ Ошибка получения задачи: ' . $response->body());
        }

        // Тестирование выхода из системы
        $this->info('5. Тестирование выхода из системы...');
        $response = Http::withToken($token)
            ->post("$baseUrl/logout");

        if ($response->successful()) {
            $this->info('✅ Выход успешен');
        } else {
            $this->error('❌ Ошибка выхода: ' . $response->body());
        }

        $this->info('');
        $this->info('🎉 Тестирование API завершено!');
        $this->info('Теперь вы можете протестировать API вручную с использованием следующих учетных данных:');
        $this->info('Email: ' . env('TEST_EMAIL', 'admin@example.com'));
        $this->info('Пароль: password');
    }
}
