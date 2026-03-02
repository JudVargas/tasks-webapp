<?php

namespace App\Controller\Web;

use Psr\Log\LoggerInterface;
use App\Service\Web\TasksService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;

final class TasksController extends AbstractController
{
    private TasksService $tasksService;
    private LoggerInterface $logger;

    public function __construct(TasksService $tasksService, LoggerInterface $logger)
    {
        $this->tasksService = $tasksService;
        $this->logger = $logger;
    }

    public function index(): Response
    {   

        try{
            $tasks = $this->tasksService->getAllTasks();
            return $this->render('tasks/index.html.twig', [
                'tasks' => $tasks,
            ]);

        }
        catch(\Exception $e){
            $this->logger->error("Error retrieving tasks: " . $e->getMessage());
            return new Response("An error occurred while retrieving tasks.", 500);
        }
    }



}
