<?php

namespace App\Controller;

use App\Entity\Category;
use App\Entity\Director;
use App\Entity\Movie;
use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

class MovieController extends AbstractController
{
    #[Route('/movies/{id}', name: 'movie_show', methods: ['GET'])]
    public function show(Movie $movie)
    {
        return $this->json($movie, 200, [], ['groups' => ['movie:read']]);
    }

    #[Route('/movies', name: 'movie_create', methods: ['POST'])]
    public function create(Request $request, EntityManagerInterface $em)
    {
        $data = json_decode($request->getContent(), true);

        $movie = new Movie();
        $movie->setTitleMovie($data['titleMovie']);
        $movie->setSynopsisMovie($data['synopsisMovie']);
        $movie->setCreatedAt(new \DateTimeImmutable($data['createdAt']));

        $director = $em->getRepository(Director::class)->find($data['directorId']);
        $movie->setDirector($director);

        foreach ($data['categoryIds'] as $categoryId) {
            $category = $em->getRepository(Category::class)->find($categoryId);
            $movie->addCategory($category);
        }

        foreach ($data['userIds'] as $userId) {
            $user = $em->getRepository(User::class)->find($userId);
            $movie->addUser($user);
        }

        $em->persist($movie);
        $em->flush();

        return $this->json($movie, 201, [], ['groups' => ['movie:read']]);
    }

    #[Route('/movies/{id}', name: 'movie_update', methods: ['PUT'])]
    public function update(Movie $movie, Request $request, EntityManagerInterface $em)
    {
        $data = json_decode($request->getContent(), true);

        $movie->setTitleMovie($data['titleMovie']);
        $movie->setSynopsisMovie($data['synopsisMovie']);
        $movie->setCreatedAt(new \DateTimeImmutable($data['createdAt']));

        $director = $em->getRepository(Director::class)->find($data['directorId']);
        $movie->setDirector($director);

        foreach ($movie->getCategories() as $cat) {
            $movie->removeCategory($cat);
        }

        foreach ($data['categoryIds'] as $categoryId) {
            $category = $em->getRepository(Category::class)->find($categoryId);
            $movie->addCategory($category);
        }

        foreach ($movie->getUsers() as $user) {
            $movie->removeUser($user);
        }

        foreach ($data['userIds'] as $userId) {
            $user = $em->getRepository(User::class)->find($userId);
            $movie->addUser($user);
        }

        $em->flush();

        return $this->json($movie, 200, [], ['groups' => ['movie:read']]);
    }

    #[Route('/movies/{id}', name: 'movie_delete', methods: ['DELETE'])]
    public function delete(Movie $movie, EntityManagerInterface $em)
    {
        $em->remove($movie);
        $em->flush();

        return $this->json(null, 204);
    }
}
