<?php

namespace App\Http\Controllers;

use App\Http\Requests\TaskRequest;
use App\Models\Task;
use App\Services\TaskService;
use Illuminate\Http\Response;

class TaskController extends Controller
{
    public function __construct(private TaskService $taskService)
    {
    }

    public function index()
    {
        return response()->json($this->taskService->listTasks());
    }

    public function show(int $id)
    {
        $task = $this->taskService->getTask($id);
        if (!$task) {
            return response()->json(['message' => 'Task not found'], 404);
        }
        return response()->json($task);
    }

    public function store(TaskRequest $request)
    {
        $task = $this->taskService->createTask($request->validated());
        return response()->json($task, 201);
    }

    public function update(TaskRequest $request, int $id)
    {
        $task = $this->taskService->getTask($id);
        if (!$task) {
            return response()->json(['message' => 'Task not found'], 404);
        }

        $task = $this->taskService->updateTask($task, $request->validated());

        return response()->json($task);
    }

    public function destroy(int $id)
    {
        $task = $this->taskService->getTask($id);
        if (!$task) {
            return response()->json(['message' => 'Task not found'], 404);
        }

        $this->taskService->deleteTask($task);
        return response()->json(null, 204);
    }
}


