<?php

namespace App\Controller;

use App\Repository\MovieRepository;
use App\Entity\Movie;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class MoviesController extends AbstractController
{

    // #[Route('/movies/{name}', name: 'movies', defaults:['name' => null], methods:['GET','HEAD'])]
    // public function index($name): JsonResponse
    // {
    //     return $this->json([
    //         'message' => $name,
    //         'path' => 'src/Controller/MoviesController.php',
    //     ]);
    // }

    // #[Route('/movies', name: 'movies')]
    // public function index(): Response
    // {
    //     $movies = ["Avengers", "Batman", "Spiderman"];


    //     return $this->render('index.html.twig',array('movies'=>$movies));
    // }

    private $em;
    public function __construct(EntityManagerInterface $em)
    {
        $this->em = $em;
    }
    
    #[Route('/movies', name: 'movies')]
    public function index(): Response
    {
        //findAll()
        // $repository = $this->em->getRepository(Movie::class);
        // $movies = $repository->findAll();

        //find()
        // $repository = $this->em->getRepository(Movie::class);
        // $movies = $repository->find(3);

         //findBy()
        // $repository = $this->em->getRepository(Movie::class);
        // $movies = $repository->findBy([], ['id'=>'DESC']);

        //findOneBy()
        // $repository = $this->em->getRepository(Movie::class);
        // $movies = $repository->findBy(['id'=>3, 'title'=>'The Dark Knight'],['id'=>'DESC']);

         //count()
        // $repository = $this->em->getRepository(Movie::class);
        // $movies = $repository->count(['id'=>3]);

        //count()
        // $repository = $this->em->getRepository(Movie::class);
        // $movies = $repository->getClassName();

        // dd($movies);

        return $this->render('index.html.twig');
    }
        
    /**
     * oldMethod
     *
     * @Route("/old", name="old")
     */
    public function oldMethod(): Response{
          return $this->json([
            'message' => 'Old Method!',
            'path' => 'src/Controller/MoviesController.php',
        ]);
    }
}