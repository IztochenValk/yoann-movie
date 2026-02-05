<?php

namespace App\Controller;

use App\Entity\Category;
use App\Entity\Director;
use App\Entity\Movie;
use App\Entity\User;
use App\Repository\MovieRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class MovieController extends AbstractController
{
    #[Route('/movies', name: 'movie_index', methods: ['GET'])]
    public function index(MovieRepository $movieRepository): JsonResponse
    {
        $movies = $movieRepository->findAll();

        return $this->json($movies, Response::HTTP_OK, [], ['groups' => ['movie:read']]);
    }

    #[Route('/movies/{id}', name: 'movie_show', methods: ['GET'])]
    public function show(Movie $movie): JsonResponse
    {
        return $this->json($movie, Response::HTTP_OK, [], ['groups' => ['movie:detail']]);
    }

    #[Route('/movies', name: 'movie_create', methods: ['POST'])]
    public function create(Request $request, EntityManagerInterface $em): JsonResponse
    {
        $data = json_decode($request->getContent(), true);

        $movie = new Movie();
        $movie->setTitleMovie($data['titleMovie'] ?? '');
        $movie->setSynopsisMovie($data['synopsisMovie'] ?? '');
        $movie->setCreatedAt(new \DateTimeImmutable($data['createdAt'] ?? 'now'));

        if (isset($data['directorId'])) {
            $director = $em->getRepository(Director::class)->find($data['directorId']);
            $movie->setDirector($director);
        }

        if (!empty($data['categoryIds']) && is_array($data['categoryIds'])) {
            foreach ($data['categoryIds'] as $categoryId) {
                $category = $em->getRepository(Category::class)->find($categoryId);
                if ($category) {
                    $movie->addCategory($category);
                }
            }
        }

        $em->persist($movie);
        $em->flush();

        return $this->json($movie, Response::HTTP_CREATED, [], ['groups' => ['movie:detail']]);
    }

    #[Route('/movies/{id}', name: 'movie_update', methods: ['PUT'])]
    public function update(Movie $movie, Request $request, EntityManagerInterface $em): JsonResponse
    {
        $data = json_decode($request->getContent(), true);

        if (array_key_exists('titleMovie', $data)) {
            $movie->setTitleMovie($data['titleMovie']);
        }

        if (array_key_exists('synopsisMovie', $data)) {
            $movie->setSynopsisMovie($data['synopsisMovie']);
        }

        if (array_key_exists('createdAt', $data)) {
            $movie->setCreatedAt(new \DateTimeImmutable($data['createdAt']));
        }

        if (array_key_exists('directorId', $data)) {
            $director = $em->getRepository(Director::class)->find($data['directorId']);
            $movie->setDirector($director);
        }

        if (array_key_exists('categoryIds', $data) && is_array($data['categoryIds'])) {
            foreach ($movie->getCategories() as $existing) {
                $movie->removeCategory($existing);
            }

            foreach ($data['categoryIds'] as $categoryId) {
                $category = $em->getRepository(Category::class)->find($categoryId);
                if ($category) {
                    $movie->addCategory($category);
                }
            }
        }

        if (array_key_exists('userIds', $data) && is_array($data['userIds'])) {
            foreach ($movie->getUsers() as $existingUser) {
                $movie->removeUser($existingUser);
            }

            foreach ($data['userIds'] as $userId) {
                $user = $em->getRepository(User::class)->find($userId);
                if ($user) {
                    $movie->addUser($user);
                }
            }
        }

        $em->flush();

        return $this->json($movie, Response::HTTP_OK, [], ['groups' => ['movie:detail']]);
    }

    #[Route('/movies/{id}', name: 'movie_delete', methods: ['DELETE'])]
    public function delete(Movie $movie, EntityManagerInterface $em): JsonResponse
    {
        $em->remove($movie);
        $em->flush();

        return $this->json(null, Response::HTTP_NO_CONTENT);
    }
}
