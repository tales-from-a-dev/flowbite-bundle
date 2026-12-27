<?php

declare(strict_types=1);

namespace TalesFromADev\FlowbiteBundle\Tests\FormLayout;

use Symfony\Component\Form\Extension\Core\Type\DateTimeType;
use Symfony\Component\Form\FormError;
use TalesFromADev\FlowbiteBundle\Tests\AbstractFlowbiteLayoutTestCase;

final class DateTimeLayoutTest extends AbstractFlowbiteLayoutTestCase
{
    public function testDateTime(): void
    {
        $form = $this->factory->createNamed('name', DateTimeType::class, null, ['widget' => 'choice']);

        $this->assertWidgetMatchesXpath($form->createView(), [],
            '/div
                [@id="name"]
                [@class="grid gap-2.5"]
                [
                    ./div
                        [@id="name_date"]
                        [count(./select)=3]
                    /following-sibling::div
                        [@id="name_time"]
                        [count(./select)=2]
                ]
                [not(.//select[contains(@class, "danger")])]
            '
        );
    }

    public function testDateTimeWithDisplayClass(): void
    {
        $form = $this->factory->createNamed('name', DateTimeType::class, null, ['widget' => 'choice', 'attr' => ['class' => 'flex gap-2']]);

        $this->assertWidgetMatchesXpath($form->createView(), [],
            '/div
                [@id="name"]
                [@class="flex gap-2"]
            '
        );
    }

    public function testDateTimeError(): void
    {
        $form = $this->factory->createNamed('name', DateTimeType::class, null, ['widget' => 'choice']);
        $form->submit([]);
        $form->addError(new FormError('[trans]Error message[/trans]'));

        $this->assertWidgetMatchesXpath($form->createView(), [],
            '/div[count(.//select[contains(@class, "border-danger-subtle")])=5]'
        );
    }
}
