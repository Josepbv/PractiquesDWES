<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\HttpFoundation\Request;

class EjercicioController extends AbstractController
{

    #[Route('/hola', name: 'hola')] //Respuesta Response con un html "Hola mundo"
    public function hola(): Response
    {
        return new Response("Hola mundo");
    }

    #[Route('/saludo/{nombre}', name: 'saludo')] //Ruta con respuesta Response con un html al que se le pasa una variable
    public function saludo(string $nombre): Response
    {
        return new Response("Hola " . $nombre);
    }

    #[Route('/bienvenida', name: 'bienvenida')] //Ruta que renderiza una plantilla twig (es un Response también)
    public function bienvenida(): Response
    {
        return $this->render('bienvenida.html.twig');
    }

    #[Route('/perfil/{nombre}', name: 'perfil')] //Ruta que renderiza una plantilla twig en el que le envias una variable (, segundo argumento)
    public function perfil(string $nombre): Response
    {
        return $this->render('perfil.html.twig', ['nombre' => $nombre]); //Se le pasa la variable a twig con un array asociativo siempre ['clave' => $variable]
    }

    #[Route('/edad/{edad}', name: 'edad')]
    public function edad(int $edad): Response
    {
        return $this->render('edad.html.twig', ['edad' => $edad]);
    }

    #[Route('/modulos', name: 'modulos')]
    public function modulos(): Response
    {
        $modulos = [
            'DWES' => 'Desarrollo Web en entorno servidor',
            'DIW' => 'Desarrollo de interficies web',
            'DAW' => 'Despliegue aplicaciones Web',
            'Nube' => 'Introducción a la nube pública'
        ];
        return $this->render('modulos.html.twig', ['modulos' => $modulos]);
    }

    /* Formulario simple, sin procesamiento de datos (request)
    #[Route('/formulario', name: 'formulario')]
    public function formulario(): Response{ //De momento sin request, no procesa datos, solo va a mostrar el formulario
        $constructor = $this->createFormBuilder(); //método de AbstractController para crear un formulario (mostrarlo al menos)
        $constructor->add('nombre', TextType::class); //add campos del formulario que queramos con su tipo (se crearan esos uses)
        $constructor->add('enviar', SubmitType::class); //Lo de constructor para verlo mejor así, construyes el objeto, vas añadiendo
        $form = $constructor->getForm(); //Monta el formulario completo con getForm()

        return $this->render('formulario.html.twig', ['formulario' => $form]); //renderizamos la plantilla pasandole el argumento del formulario creado
    } */

        //Formulario con request

        #[Route('/formulario', name: 'formulario')]
        public function formulario(Request $request): Response{
            $constructor = $this->createFormBuilder();
            $constructor->add('nombre', TextType::class);
            $constructor->add('enviar', SubmitType::class);
            $form = $constructor->getForm();

            $form->handleRequest($request);

            $nombre = null;
            if($form->isSubmitted() && $form->isValid()){
                $datos = $form->getData();
                $nombre = $datos['nombre'];
                $respuesta = $this->redirectToRoute('perfil', ['nombre' => $nombre]);
            } else {
                $respuesta = $this->render('formulario.html.twig', ['formulario' => $form]);
            }


            return $respuesta;
        }
}
