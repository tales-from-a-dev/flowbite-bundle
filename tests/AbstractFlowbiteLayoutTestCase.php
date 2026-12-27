<?php

declare(strict_types=1);

namespace TalesFromADev\FlowbiteBundle\Tests;

use Symfony\Bridge\Twig\Extension\FormExtension;
use Symfony\Bridge\Twig\Extension\TranslationExtension;
use Symfony\Bridge\Twig\Test\FormLayoutTestCase;
use Symfony\Component\Cache\Adapter\ArrayAdapter;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Extension\PrependExtensionInterface;
use Symfony\Component\DependencyInjection\ParameterBag\ParameterBag;
use Symfony\Component\Form\FormRenderer;
use Symfony\Component\Form\FormView;
use TalesFromADev\FlowbiteBundle\TalesFromADevFlowbiteBundle;
use TalesFromADev\FlowbiteBundle\Tests\Fixtures\StubTranslator;
use TalesFromADev\Twig\Extra\Tailwind\TailwindExtension;
use TalesFromADev\Twig\Extra\Tailwind\TailwindRuntime;
use Twig\Environment;
use Twig\RuntimeLoader\FactoryRuntimeLoader;

abstract class AbstractFlowbiteLayoutTestCase extends FormLayoutTestCase
{
    protected function registerTwigRuntimeLoader(Environment $environment, FormRenderer $renderer): void
    {
        parent::registerTwigRuntimeLoader($environment, $renderer);

        $environment->addRuntimeLoader(new FactoryRuntimeLoader([
            TailwindRuntime::class => fn (): TailwindRuntime => new TailwindRuntime($this->getTailwindMergeConfiguration(), new ArrayAdapter()),
        ]));
    }

    private function getTailwindMergeConfiguration(): array
    {
        $container = new ContainerBuilder(new ParameterBag(['kernel.environment' => 'test', 'kernel.build_dir' => sys_get_temp_dir()]));
        $extension = (new TalesFromADevFlowbiteBundle())->getContainerExtension();
        \assert($extension instanceof PrependExtensionInterface);
        $extension->prepend($container);

        return $container->getExtensionConfig('tales_from_a_dev_twig_extra_tailwind')[0]['tailwind_merge']['additional_configuration'];
    }

    protected function assertWidgetMatchesXpath(FormView $view, array $vars, string $xpath): void
    {
        $this->assertMatchesXpath($this->renderWidget($view, array_merge([], $vars)), $xpath);
    }

    protected function getTemplatePaths(): array
    {
        return [
            __DIR__.'/../vendor/symfony/twig-bridge/Resources/views/Form',
            __DIR__.'/../templates/form',
        ];
    }

    protected function getTwigExtensions(): array
    {
        return [
            new TranslationExtension(new StubTranslator()),
            new FormExtension(),
            new TailwindExtension(),
        ];
    }

    protected function getThemes(): array
    {
        return [
            'default.html.twig',
        ];
    }
}
