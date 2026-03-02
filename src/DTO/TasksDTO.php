<?php

namespace App\DTO;

use App\Enum\TaskState;

class TasksDTO
{
    public function __construct(
        public int $id,
        public string $projectName,
        public string $title,
        public string $description,
        public float $value,
        public TaskState $state,
        public int $userId
    ) {}
}