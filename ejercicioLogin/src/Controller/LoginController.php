<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use App\Form\LoginType; 
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\HttpFoundation\Request;

class LoginController extends AbstractController {
    #[Route('/login', name: 'login')]
    public function login(Request $request): Response{
        $form = $this->createForm(LoginType::class);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()){
            $datos = $form->getData();
            $request->getSession()->set('nombre', $datos['nombre']);
            $this->addFlash('success', 'Sesión inicada correctamente');
            $respuesta = $this->redirectToRoute('bienvenida');
        } else {
            if ($form->isSubmitted()){
                $this->addFlash('error', 'Revisa el nombre');
            }
            $respuesta = $this->render('login.html.twig', ['formulario' => $form]);
        }

        return $respuesta;
    }

    #[Route('/bienvenida', name: 'bienvenida')]
    public function bienvenida(Request $request): Response{
        $sesion = $request->getSession();

        if ($sesion->has('nombre')){
            $nombre = $sesion->get('nombre');
            $respuesta = $this->render('bienvenida.html.twig', ['nombre' => $nombre]);
        } else {
            $respuesta = $this->redirectToRoute('login');
        }
        return $respuesta;
    }

    #[Route('/logout', name: 'logout')]
    public function logout(Request $request): Response{
        $sesion = $request->getSession();

        $sesion->remove('nombre');
        $this->addFlash('info', 'Sesión cerrada correctamente');

        return $this->redirectToRoute('login');
    }

}