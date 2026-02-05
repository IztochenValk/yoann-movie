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
            $user->setNameUser($faker->lastName());
            $user->setFirstNameUser($faker->firstName());
            $user->setEmailUser($faker->unique()->safeEmail());
            $user->setPasswordUser($faker->password(8, 20));
            $user->setCreatedAt(new \DateTimeImmutable());

            $manager->persist($user);
            array_push($users, $user);
        }

        $categories = [];
        for ($i = 0; $i < 15; $i++) {
            $category = new Category();
            $category->setNameCat($faker->unique()->word());

            $manager->persist($category);
            array_push($categories, $category);
        }

        $directors = [];
        for ($i = 0; $i < 10; $i++) {
            $director = new Director();

            $birth = $faker->dateTimeBetween('-70 years', '-30 years');

            $director->setNameDirector($faker->lastName());
            $director->setFirstnameDirector($faker->firstName());
            $director->setDayOfBirth(new \DateTimeImmutable($birth->format('Y-m-d')));
            $director->setCountryDirector($faker->country());

            $manager->persist($director);
            array_push($directors, $director);
        }

        $movies = [];
        for ($i = 0; $i < 20; $i++) {
            $movie = new Movie();
            $movie->setTitleMovie($faker->unique()->sentence(3));
            $movie->setSynopsisMovie($faker->sentence(10));
            $movie->setCreatedAt(new \DateTimeImmutable());

            $movie->setDirector($faker->randomElement($directors));

            foreach ($faker->randomElements($categories, rand(1, 3)) as $cat) {
                $movie->addCategory($cat);
            }

            $manager->persist($movie);
            array_push($movies, $movie);
        }

        foreach ($users as $user) {
            foreach ($faker->randomElements($movies, rand(1, 3)) as $movie) {
                $user->addMovie($movie);
            }
        }

        $manager->flush();
    }
}
