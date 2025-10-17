<?php

namespace App\Controller;

use App\Entity\UsineMariemDjebali;
use App\Form\AddEditUsineType;
use App\Repository\UsineMariemDjebaliRepository;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\Persistence\ManagerRegistry;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class UsineMariemDjebaliController extends AbstractController
{
    #[Route('/usine/mariem/djebali', name: 'app_usine_mariem_djebali')]
    public function index(): Response
    {
        return $this->render('usine_mariem_djebali/index.html.twig', [
            'controller_name' => 'UsineMariemDjebaliController',
        ]);
    }

    #[Route('/usine/mariem/djebali/list', name:'app_usine_mariem_djebali_list')]
    public function usineList(UsineMariemDjebaliRepository $repository): Response{
        return $this->render('usine_mariem_djebali/list.html.twig', [
            'usines' => $repository->findAll()
        ]);
    }

    #[Route('/usine/mariem/djebali/details/{id}', name:'app_usine_mariem_djebali_details')]
    public function usineDetails($id, UsineMariemDjebaliRepository $repository): Response{
        return $this->render('usine_mariem_djebali/details.html.twig', [
            "usine" => $repository->find($id),
            'title' => 'Détails de l’usine'
        ]);
    }

    #[Route("/usine/mariem/djebali/create", name:"app_usine_mariem_djebali_add")]
    public function createUsine(Request $request, EntityManagerInterface $em): Response {
        $usine = new UsineMariemDjebali();
        $form = $this->createForm(AddEditUsineType::class, $usine);
        $form->handleRequest($request);
        if($form->isSubmitted()){
            $em->persist($usine);
            $em->flush();
            return $this->redirectToRoute('app_usine_mariem_djebali_list');
        }
        return $this->render('usine_mariem_djebali/form.html.twig', [
            'title' => 'Créer une Usine',
            'form' => $form
        ]);
    }

    #[Route("/usine/mariem/djebali/update/{id}", name:"app_usine_mariem_djebali_update")]
    public function updateUsine($id, UsineMariemDjebaliRepository $repository, Request $request, EntityManagerInterface $em): Response {
        $usine = $repository->find($id);
        $form = $this->createForm(AddEditUsineType::class, $usine);
        $form->handleRequest($request);
        if($form->isSubmitted()){
            $em->flush();
            return $this->redirectToRoute('app_usine_mariem_djebali_list');
        }
        return $this->render('usine_mariem_djebali/form.html.twig', [
            'title' => 'Modifier l’Usine',
            'form' => $form
        ]);
    }

    #[Route("/usine/mariem/djebali/delete/{id}", name:"app_usine_mariem_djebali_delete")]
    public function deleteUsine($id, ManagerRegistry $doctrine): Response {
        $repository = $doctrine->getRepository(UsineMariemDjebali::class);
        $usine = $repository->find($id);
        $em = $doctrine->getManager();
        $em->remove($usine);
        $em->flush();
        return $this->redirectToRoute('app_usine_mariem_djebali_list');
    }
}
