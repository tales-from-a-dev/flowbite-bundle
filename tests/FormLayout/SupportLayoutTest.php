<?php

declare(strict_types=1);

namespace TalesFromADev\FlowbiteBundle\Tests\FormLayout;

use PHPUnit\Framework\Attributes\DataProvider;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\DateTimeType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\HiddenType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\TimeType;
use Symfony\Component\Form\Extension\Core\Type\WeekType;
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

    /**
     * @param class-string         $type
     * @param array<string, mixed> $options
     */
    #[DataProvider('describedProvider')]
    public function testRowKeepsTheDescriptionOfTheUser(string $type, array $options): void
    {
        $form = $this->factory->createNamed('name', $type, null, $options + ['help' => 'Help text test!', 'attr' => ['aria-describedby' => 'custom']]);
        $form->submit(null);
        $form->addError(new FormError('[trans]Error message[/trans]'));

        $html = $this->renderRow($form->createView());

        $this->assertMatchesXpath($html, '//*[@aria-describedby="custom name_error_0 name_help"]');
        $this->assertSame(1, substr_count($html, 'aria-describedby='));
    }

    public static function describedProvider(): \Generator
    {
        yield 'text' => [TextType::class, []];
        yield 'checkbox' => [CheckboxType::class, []];
        yield 'date' => [DateType::class, ['widget' => 'choice']];
    }

    public function testRowWithoutHelpAndErrors(): void
    {
        $form = $this->factory->createNamed('name', TextType::class);

        $html = $this->renderRow($form->createView());

        $this->assertMatchesXpath($html, '/div/input[not(@aria-invalid)][not(@aria-describedby)]');
    }

    /**
     * @param class-string $type
     * @param list<string> $labels
     */
    #[DataProvider('controlLabelsProvider')]
    public function testControlsHaveAnAccessibleName(string $type, string $widget, array $labels): void
    {
        $form = $this->factory->createNamed('name', $type, null, ['widget' => $widget]);

        $html = $this->renderWidget($form->createView());

        foreach ($labels as $label) {
            $this->assertMatchesXpath($html, \sprintf('//*[self::select or self::input][@aria-label="[trans]%s[/trans]"]', $label));
        }
        $this->assertSame(\count($labels), substr_count($html, 'aria-label='));
    }

    public static function controlLabelsProvider(): \Generator
    {
        foreach (['choice', 'text'] as $widget) {
            yield 'date '.$widget => [DateType::class, $widget, ['Year', 'Month', 'Day']];
            yield 'time '.$widget => [TimeType::class, $widget, ['Hour', 'Minute']];
            yield 'week '.$widget => [WeekType::class, $widget, ['Year', 'Week']];
        }
        yield 'datetime' => [DateTimeType::class, 'choice', ['Year', 'Month', 'Day', 'Hour', 'Minute']];
    }

    public function testAccessibleNameIsEscapedOnce(): void
    {
        $view = $this->factory->createNamed('name', DateType::class, null, ['widget' => 'choice'])->createView();
        $view['month']->vars['label'] = 'Month & "more"';

        $html = $this->renderWidget($view);

        $this->assertStringContainsString('aria-label="[trans]Month &amp; &quot;more&quot;[/trans]"', $html);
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

    /**
     * @param class-string         $type
     * @param array<string, mixed> $options
     */
    #[DataProvider('compoundProvider')]
    public function testCompoundRowIsAFieldset(string $type, array $options, int $controls): void
    {
        $form = $this->factory->createNamed('name', $type, null, $options + ['help' => 'Help text test!']);
        $form->submit(null);
        $form->addError(new FormError('[trans]Error message[/trans]'));

        $html = $this->renderRow($form->createView());

        $this->assertMatchesXpath($html, \sprintf(
            '/fieldset
                [@class="min-w-0 mb-3"]
                [@aria-describedby="name_error_0 name_help"]
                [not(@aria-invalid)]
                [./legend[1][not(@for)][contains(@class, "text-fg-danger-strong")]]
                [./div[@id="name"][not(@aria-invalid)][not(@aria-describedby)]]
                [count(.//*[@aria-invalid="true"])=%d]
            ', $controls));
    }

    public static function compoundProvider(): \Generator
    {
        $choices = ['choices' => ['Foo' => 'foo', 'Bar' => 'bar']];

        yield 'expanded choice' => [ChoiceType::class, ['expanded' => true] + $choices, 2];
        yield 'card choice' => [CardChoiceType::class, $choices, 2];
        yield 'date' => [DateType::class, ['widget' => 'choice'], 3];
    }

    public function testCompoundRowWithoutLabel(): void
    {
        $form = $this->factory->createNamed('name', DateType::class, null, ['widget' => 'choice', 'label' => false, 'row_attr' => ['class' => 'mb-6']]);

        $html = $this->renderRow($form->createView());

        $this->assertMatchesXpath($html, '/fieldset[@class="min-w-0 mb-6"][not(./legend)][not(@aria-describedby)]');
    }
}
