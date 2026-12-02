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
        $autorizado = array_key_exists($nombre, $this->tareas);   // (1)
    $tareasUsuario = [];                                       // (2)

    if ($autorizado) {
        $tareasUsuario = $this->tareas[$nombre];              // (3)
    }

    $respuesta = $this->render('tareas.html.twig', [           // (4)
        'nombre'     => $nombre,
        'autorizado' => $autorizado,
        'tareas'     => $tareasUsuario,
    ]);

    if (!$autorizado) {                                        // (5)
        $respuesta->setStatusCode(Response::HTTP_FORBIDDEN);
    }

    return $respuesta; 
    }
}
