<?php

declare(strict_types=1);

namespace TalesFromADev\FlowbiteBundle\Tests\FormLayout;

use Symfony\Component\Form\Extension\Core\Type\ButtonType;
use TalesFromADev\FlowbiteBundle\Tests\AbstractFlowbiteLayoutTestCase;

final class ButtonLayoutTest extends AbstractFlowbiteLayoutTestCase
{
    public function testButton(): void
    {
        $form = $this->factory->createNamed('name', ButtonType::class);

        $this->assertWidgetMatchesXpath($form->createView(), [],
            '/button
            [@type="button"]
            [@id="name"]
            [@name="name"]
            [@class="text-body bg-neutral-secondary-medium box-border border border-default-medium shadow-xs font-medium text-sm leading-5 rounded-base px-4 py-2.5 hover:bg-neutral-tertiary-medium hover:text-heading focus:ring-4 focus:ring-neutral-tertiary focus:outline-none"]
            [
                .="[trans]Name[/trans]"
            ]'
        );
    }

    public function testButtonDisabled(): void
    {
        $form = $this->factory->createNamed('name', ButtonType::class, null, ['disabled' => true]);

        $this->assertWidgetMatchesXpath($form->createView(), [],
            '/button
            [@disabled="disabled"]
            [@class="box-border border shadow-xs font-medium text-sm leading-5 rounded-base px-4 py-2.5 focus:ring-4 focus:ring-neutral-tertiary focus:outline-none text-fg-disabled bg-disabled border-default-medium cursor-not-allowed hover:text-fg-disabled hover:bg-disabled"]
            '
        );
    }
}
