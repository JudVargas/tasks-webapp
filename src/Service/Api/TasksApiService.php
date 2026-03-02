<?php

namespace App\Service\Api;
use App\Repository\TasksRepository;
use Psr\Log\LoggerInterface;
class TasksApiService {

    private TasksRepository $tasksRepository;
    private LoggerInterface $logger;

    public function __construct(TasksRepository $tasksRepository, LoggerInterface $logger){
        $this->tasksRepository = $tasksRepository;
        $this->logger = $logger;
    }
    
    public function getTasksByUserId(int $userId): array
    {   
        try{
            $this->logger->info("Retrieved tasks for user ID: {$userId}");
            return $this->tasksRepository->findTaskByUserId($userId);
        }
        catch(\Exception $e){
            $this->logger->error("Error retrieving tasks for user ID {$userId}: " . $e->getMessage());
            return [];
        }
        
    }   
    
}