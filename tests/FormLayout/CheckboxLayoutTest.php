<?php

declare(strict_types=1);

namespace TalesFromADev\FlowbiteBundle\Tests\FormLayout;

use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormError;
use TalesFromADev\FlowbiteBundle\Form\Type\SwitchType;
use TalesFromADev\FlowbiteBundle\Tests\AbstractFlowbiteLayoutTestCase;

final class CheckboxLayoutTest extends AbstractFlowbiteLayoutTestCase
{
    public function testCheckbox(): void
    {
        $form = $this->factory->createNamed('name', CheckboxType::class, false);

        $this->assertWidgetMatchesXpath($form->createView(), [],
            '/div
                [@class="flex items-center"]
                [
                    ./input
                        [@type="checkbox"]
                        [@name="name"]
                        [@id="name"]
                        [@class="size-4 border border-default-medium rounded-xs bg-neutral-secondary-medium focus:ring-2 focus:ring-brand-soft"]
                        [@value="1"]
                    /following-sibling::label
                        [@class="select-none ms-2 text-sm font-medium text-heading"]
                        [.="[trans]Name[/trans]"]
                ]
            '
        );
    }

    public function testCheckboxLabelError(): void
    {
        $form = $this->factory->createNamed('name', CheckboxType::class);
        $form->addError(new FormError('[trans]Error message[/trans]'));
        $form->submit([]);

        $this->assertWidgetMatchesXpath($form->createView(), [],
            '/div
                [
                    ./label
                        [@for="name"]
                        [@class="select-none ms-2 text-sm font-medium text-fg-danger-strong"]
                        [.="[trans]Name[/trans]"]
                ]
            '
        );
    }

    public function testCheckboxDisabled(): void
    {
        $form = $this->factory->createNamed('name', CheckboxType::class, false, ['disabled' => true]);

        $this->assertWidgetMatchesXpath($form->createView(), [],
            '/div
                [
                    ./input
                        [@disabled="disabled"]
                    /following-sibling::label
                        [@class="select-none ms-2 text-sm font-medium text-fg-disabled"]
                ]
            '
        );
    }

    public function testCheckboxWithoutLabel(): void
    {
        $form = $this->factory->createNamed('name', CheckboxType::class, false, ['label' => false]);

        $this->assertWidgetMatchesXpath($form->createView(), [], '/div[./input][not(./label)]');
    }

    public function testValidCheckboxInInvalidEmbeddedForm(): void
    {
        $form = $this->factory->createNamedBuilder('name')
            ->add(
                $this->factory->createNamedBuilder('child')
                    ->add('text', TextType::class)
                    ->add('checkbox', CheckboxType::class)
                    ->add('switch', SwitchType::class)
            )
            ->getForm();
        $form->submit(['child' => ['text' => '', 'checkbox' => '1', 'switch' => '1']]);
        $form->get('child')->get('text')->addError(new FormError('[trans]Error message[/trans]'));

        $view = $form->createView()['child'];

        $this->assertFalse($view->vars['valid']);
        $this->assertWidgetMatchesXpath($view['checkbox'], [], '/div[not(.//*[contains(@class, "danger")])]');
        $this->assertWidgetMatchesXpath($view['switch'], [], '/label[not(.//*[contains(@class, "danger")])]');
    }
}
