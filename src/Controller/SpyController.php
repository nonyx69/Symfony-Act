<?php

namespace App\Controller;

use App\Entity\Agent;
use App\Repository\AgentRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class SpyController extends AbstractController
{

    public function __construct(private AgentRepository $agentRepository){}
    
    #[Route('/api/agency/recruit', name: 'app_spy', methods: 'POST')]
    public function Spy(Request $request, EntityManagerInterface $entityManager): Response
    {
        
        $data = json_decode($request->getContent(), true);

        if (!$data){
            return $this->json(["status"=>"error", "message"=>"c'est vide"]);
        }

        $newAgent = new Agent();

        $newAgent->setcodeName($data["name"]);
        $newAgent->setaccesCode(md5($data["secret"]));
    
        $badgeID = md5(uniqid());
        $newAgent->setbadgeID($badgeID);

        $entityManager->persist($newAgent);
        $entityManager->flush();

        return $this->json(["status"=>"ok",
            "message"=>"agent created",
            "result"=> [
                "id"=>$newAgent->getID(),
                "name"=>$newAgent->getcodeName(),
                "badgeID"=>$badgeID,
            ]
        ]);
    }


    #[Route('/api/agency/check-in/{codeName}', name: 'app_spy_check', methods: 'POST')]
    public function Spy_check(Request $request, EntityManagerInterface $entityManager): Response
    {

        $newAgent = $this->AgentRepository->findOneBy(["codeName"=>$data["codeName"]]);

        if (empty($newAgent)) {

            return $this->json([
                "status" => "error",
                "message" => "agent introuvable"
            ]);

        } else {

            return $this->json([
                "status" => "ok",
                "result" => [
                    "id"=>$newAgent->getID(),
                    "name"=>$newAgent->getcodeName(),
                    "badgeID"=>$badgeID,
                    ]
            ]);
        }
    }

    #[Route('/api/classifiel/files', name: 'app_file', methods: 'GET')]
    public function file(Request $request, EntityManagerInterface $entityManager): Response
    {

        $badgeID = $request->headers->get('Authorization');

        if(!$badgeID){
            return $this->json(["status"=>"error", "message"=>"Badge not found"]);
        }

        $badgeID = substr($token, 7);

        $newAgent = $this->newAgentRepository->findOneBy(["badgeID"=>$badgeID]);

        if(!$newAgent){
            return $this->json(["status"=>"error", "message"=>"Alerte Intrusion"]);
        }

        return $this->json(["status"=>"ok", "message"=>"Accès autorisé à l'agent {newAgent}", "result"=>[
                    "id"=>$newAgent->getID(),
                    "name"=>$newAgent->getcodeName(),
                    "badgeID"=>$badgeID,
                    ]]);
    }
}
