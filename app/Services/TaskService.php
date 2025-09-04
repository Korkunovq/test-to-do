<?php

namespace App\Services;

use App\Models\Task;
use App\Repositories\TaskInterface;

class TaskService
{
    public function __construct(private TaskInterface $tasks)
    {
    }

    public function listTasks()
    {
        return $this->tasks->all();
    }

    public function getTask(int $id): ?Task
    {
        return $this->tasks->findById($id);
    }

    public function createTask(array $data): Task
    {
        $data['status'] = $data['status'] ?? 'pending';
        return $this->tasks->create($data);
    }

    public function updateTask(Task $task, array $data): Task
    {
        return $this->tasks->update($task, $data);
    }

    public function deleteTask(Task $task): void
    {
        $this->tasks->delete($task);
    }
}



