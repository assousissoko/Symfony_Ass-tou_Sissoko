<?php

namespace App\DataFixtures;

use App\Entity\Categorie;
use App\Entity\Produit;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class AppFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        $cat1 = new Categorie();
        $cat1->setNom("Informatique");

        $cat2 = new Categorie();
        $cat2->setNom("Alimentaire");

        $manager->persist($cat1);
        $manager->persist($cat2);

        $p1 = new Produit();
        $p1->setNom("Ordinateur");
        $p1->setPrix(500000);
        $p1->setCategorie($cat1);

        $p2 = new Produit();
        $p2->setNom("Riz");
        $p2->setPrix(15000);
        $p2->setCategorie($cat2);

        $manager->persist($p1);
        $manager->persist($p2);

        $manager->flush();
    }
}