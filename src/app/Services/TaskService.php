<?php

namespace App\Services;

use App\Enums\TaskStatus;
use App\Models\Task;
use App\Models\Project;
use App\Notifications\TaskAssignedNotification;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class TaskService
{
    /**
     * Создать новую задачу
     *
     * @param array $data
     * @param Project $project
     * @return Task
     * @throws \Exception
     */
    public function createTask(array $data, Project $project): Task
    {
        try {
            DB::beginTransaction();

            // Преобразуем строку статуса в Enum если нужно
            if (isset($data['status']) && is_string($data['status'])) {
                $data['status'] = TaskStatus::from($data['status']);
            }

            $task = new Task($data);
            $task->project()->associate($project);
            $task->save();

            // Если есть файл, добавляем его
            if (isset($data['attachment']) && $data['attachment'] instanceof UploadedFile) {
                $task->addMedia($data['attachment'])->toMediaCollection('attachments');
            }

            // Если назначен исполнитель, отправляем уведомление
            if ($task->assignee_id) {
                $task->assignee->notify(new TaskAssignedNotification($task));
            }

            DB::commit();

            return $task->load('assignee', 'project');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Failed to create task: ' . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Обновить задачу
     *
     * @param Task $task
     * @param array $data
     * @return Task
     * @throws \Exception
     */
    public function updateTask(Task $task, array $data): Task
    {
        try {
            DB::beginTransaction();

            // Проверяем изменение статуса
            if (isset($data['status']) && is_string($data['status'])) {
                $newStatus = TaskStatus::from($data['status']);

                // Валидация перехода статуса (опционально)
                if (!$task->canChangeStatus($newStatus)) {
                    throw new \InvalidArgumentException('Invalid status transition');
                }

                $data['status'] = $newStatus;
            }

            $task->update($data);

            // Если есть новый файл, добавляем его (заменяем старый, если коллекция singleFile)
            if (isset($data['attachment']) && $data['attachment'] instanceof UploadedFile) {
                $task->clearMediaCollection('attachments');
                $task->addMedia($data['attachment'])->toMediaCollection('attachments');
            }

            // Если изменился исполнитель, отправляем уведомление
            if ($task->wasChanged('assignee_id') && $task->assignee_id) {
                $task->assignee->notify(new TaskAssignedNotification($task));
            }

            DB::commit();

            return $task->load('assignee', 'project');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Failed to update task: ' . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Удалить задачу
     *
     * @param Task $task
     * @return void
     * @throws \Exception
     */
    public function deleteTask(Task $task): void
    {
        try {
            DB::beginTransaction();

            $task->delete();

            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Failed to delete task: ' . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Получить задачи по проекту с фильтрами
     *
     * @param Project $project
     * @param array $filters
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getTasksByProject(Project $project, array $filters = [])
    {
        $query = $project->tasks()->with(['assignee', 'project']);

        if (isset($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (isset($filters['assignee_id'])) {
            $query->where('assignee_id', $filters['assignee_id']);
        }

        if (isset($filters['due_date'])) {
            $query->whereDate('due_date', $filters['due_date']);
        }

        return $query->get();
    }
}
