<?php

declare(strict_types=1);

namespace TalesFromADev\FlowbiteBundle\Form\Type;

use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\ChoiceList\ChoiceListInterface;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\FormInterface;
use Symfony\Component\Form\FormView;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Contracts\Translation\TranslatableInterface;

final class CardChoiceType extends AbstractType
{
    public function buildView(FormView $view, FormInterface $form, array $options): void
    {
        $view->vars = array_replace($view->vars, [
            'layout' => $options['layout'],
        ]);
    }

    public function finishView(FormView $view, FormInterface $form, array $options): void
    {
        /** @var ChoiceListInterface $choiceList */
        $choiceList = $form->getConfig()->getAttribute('choice_list');
        $choices = $choiceList->getChoices();
        $keys = $choiceList->getOriginalKeys();
        $description = $options['choice_description'];

        foreach ($view as $entryView) {
            $value = $entryView->vars['value'];
            $entryDescription = null;

            // The placeholder is an entry without a matching choice
            if (\array_key_exists($value, $choices)) {
                $entryDescription = \is_callable($description)
                    ? $description($choices[$value], $keys[$value], $value)
                    : $description[$keys[$value]] ?? null;
            }

            $help = $entryView->vars['help'];
            $entryView->vars['description'] = $entryDescription ?? $help;
            $entryView->vars['description_html'] = null === $entryDescription && $entryView->vars['help_html'];
            // The trans filter rejects parameters for translatable objects
            $entryView->vars['description_translation_parameters'] = null === $entryDescription && !$help instanceof TranslatableInterface ? $entryView->vars['help_translation_parameters'] : [];
            // Already displayed as the description, form_row() would print it twice
            $entryView->vars['help'] = null;
            array_splice($entryView->vars['block_prefixes'], -1, 0, 'card_choice_entry');
            $entryView->vars['cache_key'] .= '_card_choice_entry';
        }
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'expanded' => true,
            'layout' => 'cards',
            'choice_description' => null,
        ]);

        $resolver->setAllowedValues('expanded', true);
        $resolver->setAllowedValues('layout', ['cards', 'list', 'horizontal_list']);
        $resolver->setAllowedTypes('choice_description', ['null', 'array', 'callable']);

        // Symfony 8.2 or higher
        if ($resolver->isDefined('choice_help')) {
            $resolver->setDeprecated('choice_description', 'tales-from-a-dev/flowbite-bundle', '1.3', 'The "%name%" option is deprecated, use "choice_help" instead.');
        }
    }

    public function getParent(): ?string
    {
        return ChoiceType::class;
    }

    public function getBlockPrefix(): string
    {
        return 'card_choice';
    }
}
