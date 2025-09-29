<?php

namespace App\DataFixtures;

use App\Entity\Movie;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;

class MovieFixtures extends Fixture implements DependentFixtureInterface
{
    public function load(ObjectManager $manager): void
    {
        $movie = new Movie();
        $movie->setTitle('The Dark Knight');
        $movie->setReleaseYear(2008);
        $movie->setDescription('When the menace known as the Joker wreaks havoc and chaos on the people of Gotham, Batman must accept');
        $movie->setImagePath('https://images.pexels.com/photos/2304123/pexels-photo-2304123.jpeg');

        $movie->addActor($this->getReference('actor_1'));
        $movie->addActor($this->getReference('actor_2'));

        $manager->persist($movie);

        $movie2 = new Movie();
        $movie2->setTitle('Avengers: Endgame');
        $movie2->setReleaseYear(2019);
        $movie2->setDescription('After the devastating events of Avengers: Infinity War, the universe is in ruins.');
        $movie2->setImagePath('https://images.pexels.com/photos/28252334/pexels-photo-28252334.jpeg');

        $movie2->addActor($this->getReference('actor_3'));
        $movie2->addActor($this->getReference('actor_4'));

        $manager->persist($movie2);

        $manager->flush();
    }

    public function getDependencies(): array
    {
        return [
            ActorFixtures::class,
        ];
    }
}