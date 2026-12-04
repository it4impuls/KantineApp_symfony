<?php

namespace DataFixtures;

use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Shared\Entity\Costumer;
use Symfony\Component\DependencyInjection\Attribute\When;


class CostumerFixture extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        for ($i=0; $i < 100; $i++) { 
            $costumer = new Costumer()
                ->setDepartment(array_rand(Costumer::DEPARTMENTS));
            $costumer->active = true;
            $costumer->firstname = 'F'.$i;
            $costumer->lastname = 'L'.$i;
            $costumer->setMeasure(array_rand(Costumer::MEASURE));
            $manager->persist($costumer);
        }

        $manager->flush();
    }
}
