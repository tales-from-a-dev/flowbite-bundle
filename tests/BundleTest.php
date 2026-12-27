<?php

declare(strict_types=1);

namespace TalesFromADev\FlowbiteBundle\Tests;

use PHPUnit\Framework\Attributes\DataProvider;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\HttpKernel\KernelInterface;
use TalesFromADev\FlowbiteBundle\Tests\Fixtures\TestKernel;

final class BundleTest extends KernelTestCase
{
    private const THEME = '@TalesFromADevFlowbite/form/default.html.twig';

    /**
     * @param list<string> $formThemes
     */
    #[DataProvider('provideFormThemes')]
    public function testRenderWithConfiguredThemes(array $formThemes, string $replacedClass): void
    {
        self::bootKernel(['form_themes' => $formThemes]);
        $container = self::getContainer();
        $form = $container->get('test.form.factory')->createNamed('name', TextType::class, null, ['attr' => ['class' => 'rounded-0']]);

        $html = $container->get('twig')->createTemplate('{{ form_widget(form) }}')->render(['form' => $form->createView()]);

        $this->assertStringContainsString('rounded-0', $html);
        $this->assertStringNotContainsString($replacedClass, $html);
    }

    public static function provideFormThemes(): iterable
    {
        yield 'bundle theme' => [[self::THEME], 'rounded-base'];
        yield 'block overridden for all forms' => [[self::THEME, 'custom.html.twig'], 'rounded-xxs'];
    }

    public function testOverriddenBlockIsUsed(): void
    {
        self::bootKernel(['form_themes' => [self::THEME, 'custom.html.twig']]);
        $container = self::getContainer();
        $form = $container->get('test.form.factory')->createNamed('name', TextType::class);

        $html = $container->get('twig')->createTemplate('{{ form_widget(form) }}')->render(['form' => $form->createView()]);

        $this->assertStringContainsString('class="custom-input rounded-xxs"', $html);
    }

    /**
     * @param array{form_themes?: list<string>} $options
     */
    protected static function createKernel(array $options = []): KernelInterface
    {
        return new TestKernel($options['form_themes'] ?? []);
    }
}
