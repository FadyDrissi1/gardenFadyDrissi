<?php

namespace App\Controller;

use App\Entity\GardenNomPrenom;
use App\Form\GardenNomPrenomType;
use App\Repository\GardenNomPrenomRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/garden/nom/prenom')]
final class GardenNomPrenomController extends AbstractController
{
    #[Route(name: 'app_garden_nom_prenom_index', methods: ['GET'])]
    public function index(GardenNomPrenomRepository $gardenNomPrenomRepository): Response
    {
        return $this->render('garden_nom_prenom/index.html.twig', [
            'garden_nom_prenoms' => $gardenNomPrenomRepository->findAll(),
        ]);
    }

    #[Route('/new', name: 'app_garden_nom_prenom_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $gardenNomPrenom = new GardenNomPrenom();
        $form = $this->createForm(GardenNomPrenomType::class, $gardenNomPrenom);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($gardenNomPrenom);
            $entityManager->flush();

            return $this->redirectToRoute('app_garden_nom_prenom_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('garden_nom_prenom/new.html.twig', [
            'garden_nom_prenom' => $gardenNomPrenom,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_garden_nom_prenom_show', methods: ['GET'])]
    public function show(GardenNomPrenom $gardenNomPrenom): Response
    {
        return $this->render('garden_nom_prenom/show.html.twig', [
            'garden_nom_prenom' => $gardenNomPrenom,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_garden_nom_prenom_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, GardenNomPrenom $gardenNomPrenom, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(GardenNomPrenomType::class, $gardenNomPrenom);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            return $this->redirectToRoute('app_garden_nom_prenom_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('garden_nom_prenom/edit.html.twig', [
            'garden_nom_prenom' => $gardenNomPrenom,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_garden_nom_prenom_delete', methods: ['POST'])]
    public function delete(Request $request, GardenNomPrenom $gardenNomPrenom, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete'.$gardenNomPrenom->getId(), $request->getPayload()->getString('_token'))) {
            $entityManager->remove($gardenNomPrenom);
            $entityManager->flush();
        }

        return $this->redirectToRoute('app_garden_nom_prenom_index', [], Response::HTTP_SEE_OTHER);
    }
}
