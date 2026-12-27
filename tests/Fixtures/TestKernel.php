<?php

declare(strict_types=1);

namespace TalesFromADev\FlowbiteBundle\Tests\Fixtures;

use Symfony\Bundle\FrameworkBundle\FrameworkBundle;
use Symfony\Bundle\FrameworkBundle\Kernel\MicroKernelTrait;
use Symfony\Bundle\TwigBundle\TwigBundle;
use Symfony\Component\DependencyInjection\Loader\Configurator\ContainerConfigurator;
use Symfony\Component\HttpKernel\Kernel;
use Symfony\Component\Routing\Loader\Configurator\RoutingConfigurator;
use TalesFromADev\FlowbiteBundle\TalesFromADevFlowbiteBundle;
use TalesFromADev\Twig\Extra\Tailwind\Bridge\Symfony\Bundle\TalesFromADevTwigExtraTailwindBundle;

final class TestKernel extends Kernel
{
    use MicroKernelTrait;

    /**
     * @param list<string> $formThemes
     */
    public function __construct(private readonly array $formThemes)
    {
        parent::__construct('test', true);
    }

    public function registerBundles(): iterable
    {
        yield new FrameworkBundle();
        yield new TwigBundle();
        yield new TalesFromADevTwigExtraTailwindBundle();
        yield new TalesFromADevFlowbiteBundle();
    }

    public function getProjectDir(): string
    {
        return __DIR__;
    }

    public function getCacheDir(): string
    {
        return \sprintf('%s/flowbite-bundle/%s/cache', sys_get_temp_dir(), hash('xxh128', serialize([__DIR__, self::VERSION, $this->formThemes])));
    }

    public function getLogDir(): string
    {
        return \sprintf('%s/flowbite-bundle/log', sys_get_temp_dir());
    }

    private function configureContainer(ContainerConfigurator $container): void
    {
        $container->extension('framework', [
            'secret' => 'test',
            'test' => true,
            'http_method_override' => false,
            'form' => ['enabled' => true, 'csrf_protection' => false],
            'property_access' => ['enabled' => true],
        ]);
        $container->extension('twig', [
            'default_path' => '%kernel.project_dir%/templates',
            'form_themes' => $this->formThemes,
            'strict_variables' => true,
        ]);
        $container->services()->alias('test.form.factory', 'form.factory')->public();
    }

    private function configureRoutes(RoutingConfigurator $routes): void
    {
    }
}
