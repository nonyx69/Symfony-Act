<?php

namespace App\Controller;

use App\Entity\Movie;
use App\Repository\MovieRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class MovieController extends AbstractController
{

    public function __construct(private MovieRepository $movieRepository){}

    #[Route('/api/movies', name: 'app_movies', methods: 'GET')]
    public function index(): Response
    {
        $movies = $this->movieRepository->findAll();

        if (empty($movies)) {

            return $this->json([
                "status" => "error",
                "message" => "Aucun film trouvé",
            ]);

        } else {

            return $this->json([
                "status" => "ok",
                "result" => $movies,
            ]);

        }
    }



    #[Route('/api/movie/{id}', name: 'app_movie', methods: 'GET')]
    public function getMovieOne(int $id): Response
    {

        $movie = $this->movieRepository->find($id);

        if (empty($movie)) {

            return $this->json([
                "status" => "error",
                "message" => "Film introuvable"
            ]);

        } else {

            return $this->json([
                "status" => "ok",
                "result" => $movie
            ]);
        }

    }


    #[Route('/api/movie-fast/{id}', name: 'app_movie_fast', methods: 'GET')]
    public function getMovieOneSimple(Movie $movie): Response
    {
        return $this->json([
                "status" => "ok",
                "result" => $movie
            ]);
    }
}
