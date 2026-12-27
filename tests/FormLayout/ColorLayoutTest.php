<?php

declare(strict_types=1);

namespace TalesFromADev\FlowbiteBundle\Tests\FormLayout;

use Symfony\Component\Form\Extension\Core\Type\ColorType;
use Symfony\Component\Form\FormError;
use TalesFromADev\FlowbiteBundle\Tests\AbstractFlowbiteLayoutTestCase;

final class ColorLayoutTest extends AbstractFlowbiteLayoutTestCase
{
    public function testColor(): void
    {
        $form = $this->factory->createNamed('name', ColorType::class, '#ffffff');

        $this->assertWidgetMatchesXpath($form->createView(), [],
            '/input
                [@type="color"]
                [@name="name"]
                [@id="name"]
                [@class="bg-neutral-secondary-medium border border-default-medium rounded-base block w-full h-10.5 p-1.5 shadow-xs cursor-pointer focus:ring-brand focus:border-brand"]
                [@value="#ffffff"]
            '
        );
    }

    public function testColorError(): void
    {
        $form = $this->factory->createNamed('name', ColorType::class);
        $form->submit('');
        $form->addError(new FormError('[trans]Error message[/trans]'));

        $this->assertWidgetMatchesXpath($form->createView(), [],
            '/input
                [@type="color"]
                [@class="border rounded-base block w-full h-10.5 p-1.5 shadow-xs cursor-pointer bg-danger-soft border-danger-subtle text-fg-danger-strong focus:ring-danger focus:border-danger placeholder:text-fg-danger-strong"]
            '
        );
    }
}
