<?php

namespace App\DataFixtures;

use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use App\Entity\User;
use App\Entity\Category;
use App\Entity\Movie;
use App\Entity\Director;
use Faker\Factory;

class AppFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        $faker = Factory::create('fr_FR');

        $users = [];
        for ($i = 0; $i < 20; $i++) {
            $user = new User();
            $user->setNameUser($faker->lastName())
                ->setFirstNameUser($faker->firstName())
                ->setEmailUser($faker->unique()->safeEmail())
                ->setPasswordUser($faker->password(8, 20))
                ->setCreatedAt(new \DateTimeImmutable());

            $manager->persist($user);
            $users[] = $user;
        }

        $categories = [];
        for ($i = 0; $i < 15; $i++) {
            $category = new Category();
            $category->setNameCat($faker->unique()->word());
            $manager->persist($category);
            $categories[] = $category;
        }

        $directors = [];
        for ($i = 0; $i < 10; $i++) {
            $director = new Director();
            $director->setNameDirector($faker->lastName())
                ->setFirstnameDirector($faker->firstName())
                ->setDayOfBirth(\DateTimeImmutable::createFromMutable($faker->dateTimeBetween('-70 years', '-30 years')))
                ->setCountryDirector($faker->country());

            $manager->persist($director);
            $directors[] = $director;
        }

        $movies = [];
        for ($i = 0; $i < 20; $i++) {
            $movie = new Movie();
            $movie->setTitleMovie($faker->unique()->sentence(3)) // évite doublons
                ->setSynopsisMovie($faker->sentence(10))
                ->setCreatedAt(new \DateTimeImmutable());

            $movie->setDirector($faker->randomElement($directors));

            foreach ($faker->randomElements($categories, rand(0, 3)) as $cat) {
                $movie->addCategory($cat);
            }

            $manager->persist($movie);
            $movies[] = $movie;
        }

        foreach ($users as $user) {
            $user->addMovies($faker->randomElements($movies, rand(0, 3)));
        }

        $manager->flush();
    }
}
