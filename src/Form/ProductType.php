<?php

namespace App\Form;

use App\Entity\Product;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\NumberType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\UrlType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class ProductType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('title', TextType::class, [
                'label' => 'Títol',
                'attr' => ['placeholder' => 'Ex: iPhone 13 128GB impecable'],
            ])
            ->add('description', TextareaType::class, [
                'label' => 'Descripció',
                'attr' => [
                    'rows' => 5,
                    'placeholder' => 'Explica l\'estat del producte, característiques i detalls importants.',
                ],
            ])
            ->add('price', NumberType::class, [
                'label' => 'Preu (€)',
                'scale' => 2,
                'input' => 'string',
                'html5' => true,
                'attr' => [
                    'min' => 0.01,
                    'step' => 0.01,
                    'placeholder' => '99.99',
                ],
            ])
            ->add('image', UrlType::class, [
                'label' => 'URL de la imatge',
                'required' => false,
                'default_protocol' => 'https',
                'attr' => ['placeholder' => 'https://...'],
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Product::class,
        ]);
    }
}
