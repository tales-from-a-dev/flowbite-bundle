<?php

declare(strict_types=1);

namespace TalesFromADev\FlowbiteBundle;

use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Loader\Configurator\ContainerConfigurator;
use Symfony\Component\HttpKernel\Bundle\AbstractBundle;

final class TalesFromADevFlowbiteBundle extends AbstractBundle
{
    public function prependExtension(ContainerConfigurator $container, ContainerBuilder $builder): void
    {
        $builder->prependExtensionConfig('tales_from_a_dev_twig_extra_tailwind', [
            'tailwind_merge' => [
                'additional_configuration' => [
                    'theme' => [
                        // Radius names added by Flowbite, unknown to tailwind_merge
                        'radius' => ['0', 'xxs', 'base'],
                    ],
                ],
            ],
        ]);
    }
}
