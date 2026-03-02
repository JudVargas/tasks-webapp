<?php

namespace App\Controller\Api;

use App\Service\Api\TasksApiService;
use Psr\Log\LoggerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;

final class TasksApiController extends AbstractController
{
    private TasksApiService $tasksApiService;
    private LoggerInterface $logger;

    public function __construct(TasksApiService $tasksApiService, LoggerInterface $logger){
        $this->tasksApiService = $tasksApiService;
        $this->logger = $logger;
    }

    public function getTasksByUser(int $id): JsonResponse
    {

        $tasks = $this->tasksApiService->getTasksByUserId($id);
        try{
            $this->logger->info("Retrieved tasks for user ID: {$id}");
            return $this->json($tasks);

        }
        catch(\Exception $e){
            $this->logger->error("Error retrieving tasks for user ID: {$id}. Error: " . $e->getMessage());
            return $this->json(['error' => 'Failed to retrieve tasks'], 500);
        }

    }
}
