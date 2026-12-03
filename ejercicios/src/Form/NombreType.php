<?php

namespace App\Form;

use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\Validator\Constraints\NotBlank;

class NombreType extends AbstractType{ //Hereda de AbstractType 
    public function buildForm(FormBuilderInterface $builder, array $options): void //método void, sin return, simplemente para construir el objeto form luego
    {
        $builder->add('nombre', TextType::class, ['constraints' => new NotBlank(message: 'El nombre es obligatorio')]); //añaded campo nomrbe, además, añade una constricción, que no puede quedar vacío.
        $builder->add('enviar', SubmitType::class); //añadir campo, enviar
    }
}