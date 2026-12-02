<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class TareaController extends AbstractController
{


    private array $tareas = [
        "Pedro" => ["Empezar tarea", "Organizar equipo"],
        "Laura" => ["Continuar tarea", "Revisar tareas"],
        "Sofia" => ["Terminar tarea", "Realizar informe"]
    ];

    #[Route('/', name: 'inicio')]
    public function inicio(): Response
    {
        $mensaje = "<h1>Bienvenidos a la página de asignación de tareas</h1>";
        return new Response($mensaje);
    }


    #[Route('/tareas/{nombre}', name: 'tareas')]
    public function tareas(string $nombre): Response
    {

        if (array_key_exists($nombre, $this->tareas)) {
            $html = "<h1>Tareas de $nombre</h1><ul>";
            foreach ($this->tareas[$nombre] as $tarea) {
                $html = $html . "<li>$tarea</li>";
            }
            $html = $html . "</ul>";
            $respuesta = new Response($html);
        } else {
            $html = "<h1>Acceso denegado</h1>";
            $respuesta = new Response($html, 403);
        }
        return $respuesta;
    }
}
