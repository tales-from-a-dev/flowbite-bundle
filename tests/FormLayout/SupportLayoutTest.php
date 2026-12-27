<?php

declare(strict_types=1);

namespace TalesFromADev\FlowbiteBundle\Tests\FormLayout;

use PHPUnit\Framework\Attributes\DataProvider;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\HiddenType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormError;
use TalesFromADev\FlowbiteBundle\Form\Type\CardChoiceType;
use TalesFromADev\FlowbiteBundle\Form\Type\SwitchType;
use TalesFromADev\FlowbiteBundle\Tests\AbstractFlowbiteLayoutTestCase;

final class SupportLayoutTest extends AbstractFlowbiteLayoutTestCase
{
    public function testLabel(): void
    {
        $form = $this->factory->createNamed('name', TextType::class);
        $html = $this->renderLabel($form->createView());

        $this->assertMatchesXpath($html,
            '/label
                [@for="name"]
                [@class="block mb-2.5 text-sm font-medium text-heading required"]
                [.="[trans]Name[/trans]"]
            '
        );
    }

    public function testLabelWithOptionalField(): void
    {
        $form = $this->factory->createNamed('name', TextType::class, null, ['required' => false]);
        $html = $this->renderLabel($form->createView());

        $this->assertMatchesXpath($html,
            '/label
                [@for="name"]
                [@class="block mb-2.5 text-sm font-medium text-heading"]
                [.="[trans]Name[/trans]"]
            '
        );
    }

    public function testLabelWithAttrClass(): void
    {
        $form = $this->factory->createNamed('name', TextType::class, null, [
            'label_attr' => [
                'class' => 'my&class',
            ],
        ]);
        $html = $this->renderLabel($form->createView());

        $this->assertMatchesXpath($html,
            '/label
                [@for="name"]
                [@class="block mb-2.5 text-sm font-medium text-heading my&class required"]
                [.="[trans]Name[/trans]"]
            '
        );
    }

    public function testHelp(): void
    {
        $form = $this->factory->createNamed('name', TextType::class, null, [
            'help' => 'Help text test!',
        ]);
        $html = $this->renderHelp($form->createView());

        $this->assertMatchesXpath($html,
            '/div
                [@id="name_help"]
                [@class="mt-2.5 text-sm text-body"]
                [.="[trans]Help text test![/trans]"]
            '
        );
    }

    public function testHelpWithAttrClass(): void
    {
        $form = $this->factory->createNamed('name', TextType::class, null, [
            'help' => 'Help text test!',
            'help_attr' => [
                'class' => 'my&class',
            ],
        ]);
        $html = $this->renderHelp($form->createView());

        $this->assertMatchesXpath($html,
            '/div
                [@id="name_help"]
                [@class="mt-2.5 text-sm text-body my&class"]
                [.="[trans]Help text test![/trans]"]
            '
        );
    }

    public function testHelpAcceptsBlockHtml(): void
    {
        $form = $this->factory->createNamed('name', TextType::class, null, ['help' => '<ul><li>Help text</li></ul>', 'help_html' => true, 'translation_domain' => false]);

        $html = $this->renderHelp($form->createView());

        $this->assertMatchesXpath($html, '/div[@id="name_help"]/ul/li[.="Help text"]');
    }

    public function testErrorLabel(): void
    {
        $form = $this->factory->createNamed('name', TextType::class);
        $form->addError(new FormError('[trans]Error message[/trans]'));
        $form->submit([]);
        $html = $this->renderLabel($form->createView());

        $this->assertMatchesXpath($html,
            '/label
                [@for="name"]
                [@class="block mb-2.5 text-sm font-medium text-fg-danger-strong required"]
                [.="[trans]Name[/trans]"]
            '
        );
    }

    public function testRowWithHelpAndErrors(): void
    {
        $form = $this->factory->createNamed('name', TextType::class, null, [
            'help' => 'Help text test!',
        ]);
        $form->submit('');
        $form->addError(new FormError('[trans]Error 1[/trans]'));
        $form->addError(new FormError('[trans]Error 2[/trans]'));

        $html = $this->renderRow($form->createView());

        $this->assertMatchesXpath($html,
            '/div
                [
                    ./input
                        [@aria-invalid="true"]
                        [@aria-describedby="name_error_0 name_error_1 name_help"]
                    /following-sibling::p
                        [@id="name_error_0"]
                    /following-sibling::p
                        [@id="name_error_1"]
                    /following-sibling::div
                        [@id="name_help"]
                ]
            '
        );
    }

    public function testRowWithoutHelpAndErrors(): void
    {
        $form = $this->factory->createNamed('name', TextType::class);

        $html = $this->renderRow($form->createView());

        $this->assertMatchesXpath($html, '/div/input[not(@aria-invalid)][not(@aria-describedby)]');
    }

    #[DataProvider('radiusProvider')]
    public function testRadiusOverride(string $class): void
    {
        $form = $this->factory->createNamed('name', TextType::class, null, [
            'attr' => [
                'class' => $class,
            ],
        ]);

        $this->assertWidgetMatchesXpath($form->createView(), [], \sprintf(
            '/input[not(contains(@class, "rounded-base"))][contains(@class, "%s")]',
            $class,
        ));
    }

    public static function radiusProvider(): \Generator
    {
        yield ['rounded-0'];
        yield ['rounded-xxs'];
        yield ['rounded-2xl'];
    }

    /**
     * @param class-string         $type
     * @param array<string, mixed> $options
     */
    #[DataProvider('invalidProvider')]
    public function testInvalidWidgetWithoutItsRow(string $type, array $options, int $controls): void
    {
        $form = $this->factory->createNamed('name', $type, null, $options);
        $form->submit(null);
        $form->addError(new FormError('[trans]Error message[/trans]'));

        $html = $this->renderWidget($form->createView());

        $this->assertSame($controls, substr_count($html, 'aria-invalid="true"'));
    }

    public static function invalidProvider(): \Generator
    {
        $choices = ['choices' => ['Foo' => 'foo', 'Bar' => 'bar']];

        yield 'text' => [TextType::class, [], 1];
        yield 'textarea' => [TextareaType::class, [], 1];
        yield 'select' => [ChoiceType::class, $choices, 1];
        yield 'expanded choice' => [ChoiceType::class, ['expanded' => true] + $choices, 2];
        yield 'card choice' => [CardChoiceType::class, $choices, 2];
        yield 'checkbox' => [CheckboxType::class, [], 1];
        yield 'switch' => [SwitchType::class, [], 1];
        yield 'date' => [DateType::class, ['widget' => 'choice'], 3];
        yield 'hidden' => [HiddenType::class, [], 0];
    }
}
