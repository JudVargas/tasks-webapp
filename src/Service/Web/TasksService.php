<?php

namespace App\Service\Web;
use App\Repository\TasksRepository;
use Psr\Log\LoggerInterface;
class TasksService {

    private TasksRepository $tasksRepository;
    private LoggerInterface $logger;

    public function __construct(TasksRepository $tasksRepository, LoggerInterface $logger){
        $this->tasksRepository = $tasksRepository;
        $this->logger = $logger;
    }
    
    public function getAllTasks(): array
    {
        try{
            $this->logger->info("Retrieved all tasks.");
            return $this->tasksRepository->findAll();
        }
        catch(\Exception $e){
            $this->logger->error("Error retrieving tasks: " . $e->getMessage());
            return [];
        }
        
    }
    
    
}