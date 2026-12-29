<?php

declare(strict_types=1);

namespace TalesFromADev\FlowbiteBundle\Tests\FormLayout;

use Symfony\Component\Form\Extension\Core\Type\DateIntervalType;
use Symfony\Component\Form\FormError;
use TalesFromADev\FlowbiteBundle\Tests\AbstractFlowbiteLayoutTestCase;

final class DateIntervalLayoutTest extends AbstractFlowbiteLayoutTestCase
{
    public function testDateInterval(): void
    {
        $form = $this->factory->createNamed('name', DateIntervalType::class, null, ['with_invert' => true]);

        $this->assertWidgetMatchesXpath($form->createView(), [],
            '/div
                [@id="name"]
                [@class="flex flex-wrap gap-2.5"]
                [count(./div)=4]
                [./div[1][./label[@for="name_years"]][./select[@id="name_years"]]]
                [./div[2][./label[@for="name_months"]][./select[@id="name_months"]]]
                [./div[3][./label[@for="name_days"]][./select[@id="name_days"]]]
                [./div[4][.//input[@id="name_invert"]]]
            '
        );
    }

    public function testDateIntervalError(): void
    {
        $form = $this->factory->createNamed('name', DateIntervalType::class);
        $form->submit([]);
        $form->addError(new FormError('[trans]Error message[/trans]'));

        $html = $this->renderRow($form->createView());

        $this->assertMatchesXpath($html,
            '/fieldset
                [count(.//select[contains(@class, "border-danger-subtle")])=3]
                [count(.//p[@id="name_error_0"])=1]
            '
        );
    }
}
