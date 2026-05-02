<?php
namespace App\Form;

use App\Entity\Contrat;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\DateTimeType;
use Symfony\Component\Form\Extension\Core\Type\NumberType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class ContratType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('typeContrat', ChoiceType::class, [
                'label'   => 'Type de contrat',
                'choices' => [
                    'CDI'   => Contrat::TYPE_CDI,
                    'CDD'   => Contrat::TYPE_CDD,
                    'Stage' => Contrat::TYPE_STAGE,
                ],
            ])
            ->add('dateDebut', DateTimeType::class, [
                'label'  => 'Date de debut',
                'widget' => 'single_text',
            ])
            ->add('dateFin', DateTimeType::class, [
                'label'    => 'Date de fin',
                'widget'   => 'single_text',
                'required' => false,
            ])
            ->add('salaireBase', NumberType::class, ['label' => 'Salaire de base'])
            ->add('periodeEssai', CheckboxType::class, [
                'label'    => 'Periode d\'essai',
                'required' => false,
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults(['data_class' => Contrat::class]);
    }
}
