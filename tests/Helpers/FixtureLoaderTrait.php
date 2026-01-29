<?php

namespace App\Tests\Helpers;

use Doctrine\Bundle\FixturesBundle\Loader\SymfonyFixturesLoader;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\Common\DataFixtures\Executor\ORMExecutor;
use Doctrine\Common\DataFixtures\FixtureInterface;
use Doctrine\Common\DataFixtures\Purger\ORMPurger;
use Symfony\Component\HttpKernel\KernelInterface;

trait FixtureLoaderTrait
{
    use DoctrineTrait;

    protected ?SymfonyFixturesLoader $fixtureLoader = null;

    protected ?ORMExecutor $fixtureExecutor = null;

    protected function upFixtureLoader(KernelInterface $kernel): void
    {
        $this->upDoctrine($kernel);
        $this->fixtureLoader = new SymfonyFixturesLoader();
        $this->fixtureExecutor = new ORMExecutor($this->em, new ORMPurger($this->em));
    }

    protected function downFixtureLoader(): void
    {
        $this->downDoctrine();
        $this->fixtureLoader = null;
        $this->fixtureExecutor = null;
    }

    protected function addFixture(string $fixtureClass): void
    {
        $container = static::getContainer();
        /** @var FixtureInterface $fixture */
        $fixture = $container->get($fixtureClass);

        if ($fixture instanceof DependentFixtureInterface) {
            foreach ($fixture->getDependencies() as $dependencyClass) {
                $this->addFixture($dependencyClass);
            }
        }

        $this->fixtureLoader->addFixture($fixture);
    }

    protected function executeFixtures(bool $append = true): void
    {
        $this->fixtureExecutor->execute($this->fixtureLoader->getFixtures(), $append);
    }

    protected function getReference(string $name): object
    {
        return $this->fixtureExecutor->getReferenceRepository()->getReference($name);
    }
}
