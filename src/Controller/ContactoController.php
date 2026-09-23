<?php

namespace App\Controller;

use App\Entity\Contacto;
use Doctrine\Persistence\ManagerRegistry;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class ContactoController extends AbstractController
{
    #[Route('/contacto/{codigo}', name: 'contacto', requirements: ['codigo' => '[0-9]+'])]
    public function ficha(ManagerRegistry $doctrine, int $codigo = 1): Response
    {
        $repositorio = $doctrine->getRepository(Contacto::class);
        $contacto = $repositorio->find($codigo);

        return $this->render('ficha.html.twig', [
            'contacto' => $contacto
        ]);
    }

    #[Route('/contacto/modificar/{id}/{nombre}', name: 'modificar')]

    public function modificar(ManagerRegistry $doctrine, 
    int $id, 
    string $nombre): Response
    {
        $contacto = $doctrine->getRepository(Contacto::class)->find($id);
        $contacto->setNombre($nombre);
        $entityManager = $doctrine->getManager();
        $entityManager->persist($contacto);
        $entityManager->flush();
        // Devolvemos como respuesta el html
        return $this->redirectToRoute('contacto', ['codigo' => $contacto->getId()]);
    }

    #[Route('/contacto/nuevo/{nombre}/{telefono}/{email}', name: 'nuevo-con-datos')]
    public function nuevo(
        ManagerRegistry $doctrine,
        string $nombre,
        string $telefono,
        string $email
    ): Response {
        $contacto = new Contacto();

        $contacto->setNombre($nombre);
        $contacto->setTelefono($telefono);
        $contacto->setEmail($email);

        $em = $doctrine->getManager();

        $em->persist($contacto);
        $em->flush();

        return $this->redirectToRoute('contacto', [
            'codigo' => $contacto->getId()
        ]);
    }
}