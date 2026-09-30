<?php

namespace App\Controller;

use App\Entity\Contacto;
use Doctrine\Persistence\ManagerRegistry;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use App\Form\ContactoFormType;
use Symfony\Component\HttpFoundation\Request;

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
    public function nuevoConDatos(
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

    #[Route('/contacto/nuevo', name: 'nuevo')]
    public function nuevo(ManagerRegistry $doctrine, Request $request): Response
    {
        if (!$this->getUser()) {
            return $this->redirectToRoute('app_login');
        }

        $contacto = new Contacto();

        $formulario = $this->createForm(ContactoFormType::class, $contacto);
        $formulario->handleRequest($request);

        if ($formulario->isSubmitted() && $formulario->isValid()) {
            $entityManager = $doctrine->getManager();
            $entityManager->persist($contacto);
            $entityManager->flush();

            return $this->redirectToRoute('contacto', [
                'codigo' => $contacto->getId()
            ]);
        }

        return $this->render('nuevo.html.twig', [
            'formulario' => $formulario->createView()
        ]);
    }

    #[Route('/contacto/editar/{codigo}', name: 'editar', requirements: ["codigo" => "\d+"])]
    public function editar(
        ManagerRegistry $doctrine,
        Request $request,
        int $codigo
    ): Response {

        $repositorio = $doctrine->getRepository(Contacto::class);
        $contacto = $repositorio->find($codigo);

        if (!$this->getUser()) {
            return $this->redirectToRoute('app_login');
        }

        $formulario = $this->createForm(ContactoFormType::class, $contacto);

        $formulario->handleRequest($request);

        if ($formulario->isSubmitted() && $formulario->isValid()) {

            $entityManager = $doctrine->getManager();

            // Si ha pulsado Borrar
            if ($formulario->get('delete')->isClicked()) {

                $entityManager->remove($contacto);
                $entityManager->flush();

                return $this->redirectToRoute('inicio');
            }

            // Si ha pulsado Guardar
            if ($formulario->get('save')->isClicked()) {

                $entityManager->persist($contacto);
                $entityManager->flush();

                return $this->redirectToRoute('contacto', [
                    'codigo' => $contacto->getId()
                ]);
            }
        }

        return $this->render('editar.html.twig', [
            'formulario' => $formulario->createView()
        ]);
    }

}