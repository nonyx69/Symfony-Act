<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use App\Entity\Employee;
use App\Repository\EmployeeRepository;
use Symfony\Component\HttpFoundation\Request;
use Doctrine\ORM\EntityManagerInterface;

final class EmployeeController extends AbstractController
{

    public function __construct(private EmployeeRepository $employeeRepository){}

    #[Route('/api/employee/{id}', name: 'app_employee', methods: 'DELETE')]
    public function employee(int $id, EntityManagerInterface $entityManager): Response

    {
        $employee = $this->employeeRepository->find($id);

        if(!$employee){
            return $this->json(["status"=>"error", "message"=>"employee not found"]);
        }

        $entityManager->remove($employee);

        $entityManager->flush();

        return $this->json(
            ["status"=>"ok", "message"=>"employee deleted"]
        );
    }




#[Route('/api/employees/{id}', name: 'app_employees_put', methods: 'PUT')]
public function updateEmployee(int $id, Request $request, EntityManagerInterface $entityManager): Response
{

    $employee = $this->employeeRepository->find($id);

    if (!$employee){
        return $this->json(["status"=>"error", "message"=>"employee not found"]);
    }

    $data = json_decode($request->getContent(), true);
    if (!$data){
        return $this->json(["status"=>"error", "message"=>"donnee vide"]);
    }

    $employee->setPoste($data["poste"]);
    $employee->setSalary($data["salary"]);

    $entityManager->persist($employee);

    $entityManager->flush();

    return $this->json([
        "status"=>"ok",
        "message" => "employee updated",
        "result" => $employee
    ]);

}
}
