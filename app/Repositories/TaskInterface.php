<?php

namespace App\Repositories;

use App\Models\Task;

interface TaskInterface
{
    public function all();

    public function findById(int $id): ?Task;

    public function create(array $data): Task;

    public function update(Task $task, array $data): Task;

    public function delete(Task $task): void;
}



