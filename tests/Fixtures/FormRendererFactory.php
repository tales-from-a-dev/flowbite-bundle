<?php

declare(strict_types=1);

namespace TalesFromADev\FlowbiteBundle\Tests\Fixtures;

use Symfony\Bridge\Twig\Extension\FormExtension;
use Symfony\Bridge\Twig\Extension\TranslationExtension;
use Symfony\Bridge\Twig\Form\TwigRendererEngine;
use Symfony\Component\Form\FormRenderer;
use TalesFromADev\Twig\Extra\Tailwind\TailwindExtension;
use TalesFromADev\Twig\Extra\Tailwind\TailwindRuntime;
use Twig\Environment;
use Twig\Loader\FilesystemLoader;
use Twig\RuntimeLoader\FactoryRuntimeLoader;

final class FormRendererFactory
{
    public static function create(): FormRenderer
    {
        $root = \dirname(__DIR__, 2);

        $twig = new Environment(new FilesystemLoader([
            $root.'/templates/form',
            $root.'/vendor/symfony/twig-bridge/Resources/views/Form',
        ]), ['strict_variables' => true]);
        $twig->addExtension(new FormExtension());
        $twig->addExtension(new TranslationExtension());
        $twig->addExtension(new TailwindExtension());

        $renderer = new FormRenderer(new TwigRendererEngine(['default.html.twig'], $twig));
        $twig->addRuntimeLoader(new FactoryRuntimeLoader([
            FormRenderer::class => static fn (): FormRenderer => $renderer,
            TailwindRuntime::class => TailwindRuntimeFactory::create(...),
        ]));

        return $renderer;
    }
}
