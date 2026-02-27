<?php

namespace App\DataFixtures;

use App\Entity\Product;
use App\Entity\User;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Faker\Factory;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class AppFixtures extends Fixture
{
    public function __construct(private UserPasswordHasherInterface $passwordHasher)
    {
    }

    public function load(ObjectManager $manager): void
    {
        $faker = Factory::create('es_ES');
        $users = [];

        $demoUser = (new User())
            ->setName('Usuari Demo')
            ->setEmail('demo@symfopop.local')
            ->setRoles(['ROLE_USER']);
        $demoUser->setPassword($this->passwordHasher->hashPassword($demoUser, 'password123'));
        $manager->persist($demoUser);
        $users[] = $demoUser;

        for ($i = 0; $i < 4; ++$i) {
            $user = (new User())
                ->setName($faker->name())
                ->setEmail($faker->unique()->safeEmail())
                ->setRoles(['ROLE_USER']);
            $user->setPassword($this->passwordHasher->hashPassword($user, 'password123'));
            $manager->persist($user);
            $users[] = $user;
        }

        for ($i = 0; $i < 20; ++$i) {
            $price = number_format($faker->randomFloat(2, 5, 3000), 2, '.', '');
            $seed = $faker->unique()->uuid();

            $product = (new Product())
                ->setTitle(ucfirst($faker->words(mt_rand(2, 5), true)))
                ->setDescription($faker->paragraph(mt_rand(2, 4)))
                ->setPrice($price)
                ->setImage(sprintf('https://picsum.photos/seed/%s/900/600', $seed))
                ->setCreatedAt(\DateTimeImmutable::createFromMutable($faker->dateTimeBetween('-2 years', 'now')))
                ->setOwner($faker->randomElement($users));

            $manager->persist($product);
        }

        $manager->flush();
    }
}
