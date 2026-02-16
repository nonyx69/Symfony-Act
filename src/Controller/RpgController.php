<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class RpgController extends AbstractController
{
    #[Route('/api/ping', name: 'app_ping', methods:"GET")]
    public function ping(): Response
    {
        return $this->json(["status"=>"ok", "message"=>"server is good"]);
    }


    #[Route('/api/hero', name: 'app_hero', methods:"GET")]
    public function createHero(String $name): Response
    {
        $hero = [

            "name" => $name,
            "class" => "guerrier",
            "niveau" => 1,
            "force" => rand(1, 100),
        ];

        return $this->json($hero);
    }




     #[Route('/api/team', name: 'app_team', methods:"GET")]
    public function team(): Response
    {
        $hero = [
                [
            "name" => Mario,
            "class" => "guerrier",
            "niveau" => 1,
            "force" => rand(1, 100),
            ],

            [
            "name" => Luigi,
            "class" => "guerrier",
            "niveau" => 1,
            "force" => rand(1, 100),
            ],

            [
            "name" => Toad,
            "class" => "guerrier",
            "niveau" => 1,
            "force" => rand(1, 100),
            ],
        ];

        return $this->json($team);
    }
}
