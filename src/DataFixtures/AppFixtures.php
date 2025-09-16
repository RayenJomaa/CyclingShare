<?php

/*
 * This file is part of the Symfony package.
 *
 * (c) Fabien Potencier <fabien@symfony.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace App\DataFixtures;

use App\Entity\Parking;
use App\Entity\Velo;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class AppFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        $this->loadParkings($manager);
        $this->loadVelos($manager);
        
    }
    
    private function loadParkings(ObjectManager $manager)
    {
        foreach ($this->getParkingsData() as [$title]) {
            $parking = new Parking();
            $parking->setTitle($title);
            $manager->persist($parking);
        }
        $manager->flush();
    }
    
    private function loadVelos(ObjectManager $manager)
    {
        foreach ($this->getVelosData() as [$id]) {
            $velo = new Velo();
            $velo->setId($id);
            $manager->persist($velo);
        }
        $manager->flush();
    }
    
    private function getParkingsData()
    {
        // todo = [title, completed];
        yield ['parking test'];

        
    }
    
    private function getVelosData()
    {
        yield [1];
        
        
    }
    
    
    
    
    
    
    
}