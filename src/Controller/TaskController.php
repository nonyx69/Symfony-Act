<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use App\Entity\Task;
use App\Repository\TaskRepository;

final class TaskController extends AbstractController
{

    public function __construct(private TaskRepository $taskRepository){}


    #[Route('/api/task', name: 'app_task', methods: 'POST')]
    public function task(Request $request, EntityManagerInterface $entityManager): Response
    {
    
        $data = json_decode($request->getContent(), true);

        if (!$data)
        {
            return $this->json(["status"=>"error", "message"=>"vide"]);
        }

    $task = new Task();

    $task->setTitle($data["task"]);
    $task->setPriority(1);
    $task->setIsDone(false);

    $entityManager->persist($task);

    $entityManager->flush();

    return $this->json([
        "status"=>"ok",
        "message" => "Création confirme",
        "result" => $task
        ]);
    }
    




    #[Route('/api/tasks', name: 'app_tasks', methods: 'GET')]
    public function tasksall(): Response
    {

    $tasks = $this->taskRepository->findAll();

        if (empty($tasks)) {

            return $this->json([
                "status" => "error",
                "message" => "Aucune task trouvé",
            ]);

        } else {

            return $this->json([
                "status" => "ok",
                "result" => $tasks,
            ]);

        }

    }
}
