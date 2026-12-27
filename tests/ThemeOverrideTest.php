<?php

declare(strict_types=1);

namespace TalesFromADev\FlowbiteBundle\Tests;

use Symfony\Component\Form\Extension\Core\Type\FormType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormView;

final class ThemeOverrideTest extends AbstractFlowbiteLayoutTestCase
{
    public function testOverrideForOneForm(): void
    {
        $customView = $this->createView('custom');
        $otherView = $this->createView('other');
        $this->setTheme($customView, ['custom.html.twig']);

        $customHtml = $this->renderWidget($customView);
        $otherHtml = $this->renderWidget($otherView);

        $this->assertMatchesXpath($customHtml, '//input[@class="custom-input rounded-xxs"]');
        $this->assertMatchesXpath($customHtml, '//label[contains(@class, "font-medium")]');
        $this->assertMatchesXpath($otherHtml, '//input[contains(@class, "rounded-base")][not(contains(@class, "custom-input"))]');
    }

    public function testAttrWinsOverAnOverriddenBlock(): void
    {
        $view = $this->createView('custom', ['class' => 'rounded-0']);
        $this->setTheme($view, ['custom.html.twig']);

        $html = $this->renderWidget($view);

        $this->assertMatchesXpath($html, '//input[@class="custom-input rounded-0"]');
    }

    /**
     * @param array<string, string> $attr
     */
    private function createView(string $name, array $attr = []): FormView
    {
        return $this->factory->createNamedBuilder($name, FormType::class)
            ->add('text', TextType::class, ['attr' => $attr])
            ->getForm()
            ->createView();
    }
}
