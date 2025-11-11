<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\StoreTaskRequest;
use App\Http\Requests\Api\V1\UpdateTaskRequest;
use App\Http\Requests\Api\V1\TaskFilterRequest;
use App\Http\Resources\Api\V1\TaskResource;
use App\Http\Resources\Api\V1\TaskCollection;
use App\Models\Project;
use App\Models\Task;
use App\Services\TaskService;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;

class TaskController extends Controller
{
    public function __construct(private TaskService $taskService)
    {}

    /**
     * Создает JSON ответ с поддержкой Unicode
     */
    private function jsonResponse($data, int $status = 200): JsonResponse
    {
        return response()->json($data, $status)->setEncodingOptions(JSON_UNESCAPED_UNICODE);
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Project $project, TaskFilterRequest $request): JsonResponse
    {
        try {
            $tasks = $this->taskService->getTasksByProject($project, $request->validated());

            return $this->jsonResponse([
                'success' => true,
                'data' => new TaskCollection($tasks),
            ]);
        } catch (\Exception $e) {
            return $this->jsonResponse([
                'success' => false,
                'message' => 'Не удалось получить список задач.',
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Project $project, StoreTaskRequest $request): JsonResponse
    {
        try {
            $task = $this->taskService->createTask($request->validated(), $project);

            return $this->jsonResponse([
                'success' => true,
                'data' => new TaskResource($task),
                'message' => 'Задача создана успешно!',
            ], Response::HTTP_CREATED);
        } catch (\Exception $e) {
            return $this->jsonResponse([
                'success' => false,
                'message' => 'Не удалось создать задачу.',
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Task $task): JsonResponse
    {
        try {
            $task->load('assignee', 'project');

            return $this->jsonResponse([
                'success' => true,
                'data' => new TaskResource($task),
            ]);
        } catch (\Exception $e) {
            return $this->jsonResponse([
                'success' => false,
                'message' => 'Не удалось получить информацию о задаче.',
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateTaskRequest $request, Task $task): JsonResponse
    {
        try {
            $task = $this->taskService->updateTask($task, $request->validated());

            return $this->jsonResponse([
                'success' => true,
                'data' => new TaskResource($task),
                'message' => 'Изменения сохранены.',
            ]);
        } catch (\Exception $e) {
            return $this->jsonResponse([
                'success' => false,
                'message' => 'Не удалось обновить задачу.',
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Task $task): JsonResponse
    {
        try {
            $this->taskService->deleteTask($task);

            return $this->jsonResponse([
                'success' => true,
                'message' => 'Задача удалена.',
            ]);
        } catch (\Exception $e) {
            return $this->jsonResponse([
                'success' => false,
                'message' => 'Не удалось удалить задачу.',
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }
}
