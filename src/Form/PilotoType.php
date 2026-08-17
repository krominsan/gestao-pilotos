<?php

namespace App\Form;

use App\Entity\Piloto;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\FileType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\File;

class PilotoType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('nome', TextType::class, [
                'label' => 'Nome',
            ])
            ->add('nacionalidade', TextType::class, [
                'label' => 'Nacionalidade',
            ])
            ->add('idade', IntegerType::class, [
                'label' => 'Idade',
                'required' => false, // Opcional, o enunciado não especifica que é obrigatória!
            ])
            ->add('numeroCarro', IntegerType::class, [
                'label' => 'Número do Carro',
            ])
            ->add('categoria', TextType::class, [
                'label' => 'Categoria',
            ])
            ->add('equipa', TextType::class, [
                'label' => 'Equipa',
            ])
            ->add('pontos', IntegerType::class, [
                'label' => 'Pontos',
            ])
            ->add('ativo', CheckboxType::class, [
                'label' => 'Ativo na equipa',
                'required' => false, // Checkbox!
            ])
            ->add('foto', FileType::class, [
                'label' => 'Foto do Piloto',
                'mapped' => false, // Evita mapear, ou seja injetar o UploadedFile para a Entity
                'required' => false, // O enunciado diz que é Opcional
                'constraints' => [
                    new File(
                        maxSize: '2048k',
                        mimeTypes: [
                            'image/jpeg',
                            'image/jpg',
                            'image/png',
                        ],
                        mimeTypesMessage: 'Apenas são permitidas imagens JPG, JPEG ou PNG.',
                        maxSizeMessage: 'A imagem não pode ultrapassar os 2 MB.',
                    )
                ],
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Piloto::class,
        ]);
    }
}
