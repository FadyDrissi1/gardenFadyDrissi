<?php

namespace App\Tests\Controller;

use App\Entity\GardenNomPrenom;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\EntityRepository;
use Symfony\Bundle\FrameworkBundle\KernelBrowser;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

final class GardenNomPrenomControllerTest extends WebTestCase
{
    private KernelBrowser $client;
    private EntityManagerInterface $manager;
    private EntityRepository $gardenNomPrenomRepository;
    private string $path = '/garden/nom/prenom/';

    protected function setUp(): void
    {
        $this->client = static::createClient();
        $this->manager = static::getContainer()->get('doctrine')->getManager();
        $this->gardenNomPrenomRepository = $this->manager->getRepository(GardenNomPrenom::class);

        foreach ($this->gardenNomPrenomRepository->findAll() as $object) {
            $this->manager->remove($object);
        }

        $this->manager->flush();
    }

    public function testIndex(): void
    {
        $this->client->followRedirects();
        $crawler = $this->client->request('GET', $this->path);

        self::assertResponseStatusCodeSame(200);
        self::assertPageTitleContains('GardenNomPrenom index');

        // Use the $crawler to perform additional assertions e.g.
        // self::assertSame('Some text on the page', $crawler->filter('.p')->first()->text());
    }

    public function testNew(): void
    {
        $this->markTestIncomplete();
        $this->client->request('GET', sprintf('%snew', $this->path));

        self::assertResponseStatusCodeSame(200);

        $this->client->submitForm('Save', [
            'garden_nom_prenom[name]' => 'Testing',
            'garden_nom_prenom[location]' => 'Testing',
            'garden_nom_prenom[status]' => 'Testing',
            'garden_nom_prenom[date]' => 'Testing',
        ]);

        self::assertResponseRedirects($this->path);

        self::assertSame(1, $this->gardenNomPrenomRepository->count([]));
    }

    public function testShow(): void
    {
        $this->markTestIncomplete();
        $fixture = new GardenNomPrenom();
        $fixture->setName('My Title');
        $fixture->setLocation('My Title');
        $fixture->setStatus('My Title');
        $fixture->setDate('My Title');

        $this->manager->persist($fixture);
        $this->manager->flush();

        $this->client->request('GET', sprintf('%s%s', $this->path, $fixture->getId()));

        self::assertResponseStatusCodeSame(200);
        self::assertPageTitleContains('GardenNomPrenom');

        // Use assertions to check that the properties are properly displayed.
    }

    public function testEdit(): void
    {
        $this->markTestIncomplete();
        $fixture = new GardenNomPrenom();
        $fixture->setName('Value');
        $fixture->setLocation('Value');
        $fixture->setStatus('Value');
        $fixture->setDate('Value');

        $this->manager->persist($fixture);
        $this->manager->flush();

        $this->client->request('GET', sprintf('%s%s/edit', $this->path, $fixture->getId()));

        $this->client->submitForm('Update', [
            'garden_nom_prenom[name]' => 'Something New',
            'garden_nom_prenom[location]' => 'Something New',
            'garden_nom_prenom[status]' => 'Something New',
            'garden_nom_prenom[date]' => 'Something New',
        ]);

        self::assertResponseRedirects('/garden/nom/prenom/');

        $fixture = $this->gardenNomPrenomRepository->findAll();

        self::assertSame('Something New', $fixture[0]->getName());
        self::assertSame('Something New', $fixture[0]->getLocation());
        self::assertSame('Something New', $fixture[0]->getStatus());
        self::assertSame('Something New', $fixture[0]->getDate());
    }

    public function testRemove(): void
    {
        $this->markTestIncomplete();
        $fixture = new GardenNomPrenom();
        $fixture->setName('Value');
        $fixture->setLocation('Value');
        $fixture->setStatus('Value');
        $fixture->setDate('Value');

        $this->manager->persist($fixture);
        $this->manager->flush();

        $this->client->request('GET', sprintf('%s%s', $this->path, $fixture->getId()));
        $this->client->submitForm('Delete');

        self::assertResponseRedirects('/garden/nom/prenom/');
        self::assertSame(0, $this->gardenNomPrenomRepository->count([]));
    }
}
