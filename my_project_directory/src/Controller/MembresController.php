<?php

namespace App\Controller;

use Symfony\Component\HttpFoundation\Request;
use App\Form\MembreType;
use App\Form\MembreEditType;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\Persistence\ManagerRegistry;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use App\Entity\Membres;

final class MembresController extends AbstractController
{
    #[Route('/membres', name: 'app_membres')]
    public function index(ManagerRegistry $doctrine): Response
    {
        $repository = $doctrine->getManager()->getRepository(Membres::class);
        $membres = $repository->findAll();

        return $this->render('membres/index.html.twig', [
            'controller_name' => 'MembresController',
            'membres' => $membres
        ]);
    }

    #[Route('/membres/ajouter', name: 'admin_membres_add')]
    public function addMembre(Request $request, EntityManagerInterface $repository): Response
    {
        $membre = new Membres();
        $form = $this->createForm(MembreType::class, $membre);

        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $repository->persist($membre);
            $repository->flush();

            return $this->redirectToRoute('app_membres');
        }
        return $this->render('membres/add.html.twig', [
            'form' => $form,
        ]);
    }

    #[Route('/membres/{id}/modifier', name: 'admin_membres_edit')]
    public function editMembre(int $id, Request $request, EntityManagerInterface $em): Response
    {
        $repository = $em->getRepository(Membres::class);
        $membre = $repository->find($id);
        $form = $this->createForm(MembreEditType::class, $membre);

        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $em->flush();
            
            return $this->redirectToRoute('app_membres');
        }
        return $this->render('membres/edit.html.twig', [
        'form' => $form,
        'membre' => $membre,
    ]);
    }

    #[Route('/membres/{id}/supprimer', name: 'admin_membres_delete')]
    public function deleteMembre(int $id, Request $request, EntityManagerInterface $em): Response
    {
        $repository = $em->getRepository(Membres::class);
        $membre = $repository->find($id);
        $em->remove($membre);
            $em->flush();
            
            return $this->redirectToRoute('app_membres');
    }
}
