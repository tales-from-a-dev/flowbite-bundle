<?php

declare(strict_types=1);

namespace TalesFromADev\FlowbiteBundle\Tests\Fixtures;

use Symfony\Component\Cache\Adapter\ArrayAdapter;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Extension\PrependExtensionInterface;
use Symfony\Component\DependencyInjection\ParameterBag\ParameterBag;
use TalesFromADev\FlowbiteBundle\TalesFromADevFlowbiteBundle;
use TalesFromADev\Twig\Extra\Tailwind\TailwindRuntime;

final class TailwindRuntimeFactory
{
    public static function create(): TailwindRuntime
    {
        $container = new ContainerBuilder(new ParameterBag(['kernel.environment' => 'test', 'kernel.build_dir' => sys_get_temp_dir()]));
        $extension = (new TalesFromADevFlowbiteBundle())->getContainerExtension();
        \assert($extension instanceof PrependExtensionInterface);
        $extension->prepend($container);

        $configuration = $container->getExtensionConfig('tales_from_a_dev_twig_extra_tailwind')[0]['tailwind_merge']['additional_configuration'];

        return new TailwindRuntime($configuration, new ArrayAdapter());
    }
}
