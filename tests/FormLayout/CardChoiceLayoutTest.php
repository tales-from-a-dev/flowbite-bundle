<?php

declare(strict_types=1);

namespace TalesFromADev\FlowbiteBundle\Tests\FormLayout;

use Symfony\Component\Form\ChoiceList\Factory\Cache\ChoiceHelp;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\FormError;
use Symfony\Component\OptionsResolver\Exception\InvalidOptionsException;
use Symfony\Component\Translation\TranslatableMessage;
use TalesFromADev\FlowbiteBundle\Form\Type\CardChoiceType;
use TalesFromADev\FlowbiteBundle\Tests\AbstractFlowbiteLayoutTestCase;

final class CardChoiceLayoutTest extends AbstractFlowbiteLayoutTestCase
{
    private const CHOICES = ['Choice&A' => '&a', 'Choice&B' => '&b'];

    public function testCards(): void
    {
        $form = $this->factory->createNamed('name', CardChoiceType::class, '&a', [
            'choices' => self::CHOICES,
            'choice_description' => ['Choice&A' => 'Description&A'],
        ]);

        $this->assertWidgetMatchesXpath($form->createView(), [],
            '/div
                [@id="name"]
                [@class="grid gap-4"]
                [
                    ./label
                        [@for="name_0"]
                        [@class="flex gap-2.5 p-4 bg-neutral-primary-soft border border-default rounded-base shadow-xs cursor-pointer"]
                        [
                            ./input
                                [@type="radio"]
                                [@name="name"]
                                [@id="name_0"]
                                [@value="&a"]
                                [@checked]
                                [@class="size-4 text-neutral-primary border-default-medium bg-neutral-secondary-medium rounded-full border appearance-none checked:border-brand focus:ring-2 focus:outline-none focus:ring-brand-subtle shrink-0 mt-0.5"]
                            /following-sibling::span
                                [./span[1][@class="block select-none text-sm font-medium text-heading"][.="[trans]Choice&A[/trans]"]]
                                [./span[2][@class="block select-none text-sm text-body"][.="[trans]Description&A[/trans]"]]
                        ]
                    /following-sibling::label
                        [@for="name_1"]
                        [./input[@type="radio"][@id="name_1"][@value="&b"][not(@checked)]]
                        [count(./span/span)=1]
                ]
                [count(./label)=2]
            '
        );
    }

    public function testCardsMultiple(): void
    {
        $form = $this->factory->createNamed('name', CardChoiceType::class, ['&a'], [
            'choices' => self::CHOICES,
            'multiple' => true,
        ]);

        $this->assertWidgetMatchesXpath($form->createView(), [],
            '/div
                [
                    ./label/input
                        [@type="checkbox"]
                        [@name="name[]"]
                        [@checked]
                        [@class="size-4 border border-default-medium rounded-xs bg-neutral-secondary-medium focus:ring-2 focus:ring-brand-soft shrink-0 mt-0.5"]
                ]
                [count(./label/input[@type="checkbox"])=2]
            '
        );
    }

    public function testCardsAttr(): void
    {
        $form = $this->factory->createNamed('name', CardChoiceType::class, null, [
            'choices' => self::CHOICES,
            'attr' => ['class' => 'gap-6 md:grid-cols-2'],
        ]);

        $this->assertWidgetMatchesXpath($form->createView(), [], '/div[@class="grid gap-6 md:grid-cols-2"]');
    }

    public function testList(): void
    {
        $form = $this->factory->createNamed('name', CardChoiceType::class, null, [
            'choices' => self::CHOICES,
            'layout' => 'list',
        ]);

        $this->assertWidgetMatchesXpath($form->createView(), [],
            '/div
                [@class="bg-neutral-primary-soft border border-default rounded-base divide-y divide-default"]
                [count(./label[@class="flex gap-2 w-full p-3 cursor-pointer"])=2]
            '
        );
    }

    public function testHorizontalList(): void
    {
        $form = $this->factory->createNamed('name', CardChoiceType::class, null, [
            'choices' => self::CHOICES,
            'layout' => 'horizontal_list',
        ]);

        $this->assertWidgetMatchesXpath($form->createView(), [],
            '/div
                [@class="bg-neutral-primary-soft border border-default rounded-base divide-y divide-default sm:flex sm:divide-y-0 sm:divide-x"]
                [count(./label[@class="flex gap-2 w-full p-3 cursor-pointer"])=2]
            '
        );
    }

    public function testDescriptionCallable(): void
    {
        $form = $this->factory->createNamed('name', CardChoiceType::class, null, [
            'choices' => ['Group' => self::CHOICES],
            'choice_description' => static fn (string $choice, string $key, string $value): string => implode('|', [$choice, $key, $value]),
        ]);

        $this->assertWidgetMatchesXpath($form->createView(), [],
            '/div
                [./label[1]/span/span[2][.="[trans]&a|Choice&A|&a[/trans]"]]
                [./label[2]/span/span[2][.="[trans]&b|Choice&B|&b[/trans]"]]
            '
        );
    }

    public function testPlaceholderHasNoDescription(): void
    {
        $form = $this->factory->createNamed('name', CardChoiceType::class, null, [
            'choices' => self::CHOICES,
            'required' => false,
            'choice_description' => static fn (): string => 'Description',
        ]);

        $this->assertWidgetMatchesXpath($form->createView(), [],
            '/div
                [./label[1][@for="name_placeholder"][count(./span/span)=1]]
                [count(./label[count(./span/span)=2])=2]
            '
        );
    }

    public function testChoiceHelp(): void
    {
        $this->requireChoiceHelp();

        $form = $this->factory->createNamed('name', CardChoiceType::class, null, [
            'choices' => self::CHOICES,
            'choice_help' => ['Choice&A' => 'Help <b>A</b>'],
        ]);

        $this->assertWidgetMatchesXpath($form->createView(), [],
            '/div
                [./label[1]/span/span[2][@class="block select-none text-sm text-body"][not(./b)][.="[trans]Help <b>A</b>[/trans]"]]
                [./label[2][count(./span/span)=1]]
            '
        );
    }

    public function testChoiceHelpHtml(): void
    {
        $this->requireChoiceHelp();

        $form = $this->factory->createNamed('name', CardChoiceType::class, null, [
            'choices' => self::CHOICES,
            'choice_help' => static fn (): string => 'Help <b>HTML</b>',
            'choice_description' => ['Choice&A' => 'Description <b>A</b>'],
            'help_html' => true,
        ]);

        $this->assertWidgetMatchesXpath($form->createView(), [],
            '/div
                [./label[1]/span/span[2][not(./b)][.="[trans]Description <b>A</b>[/trans]"]]
                [./label[2]/span/span[2][./b[.="HTML"]]]
            '
        );
    }

    public function testChoiceHelpTranslationParameters(): void
    {
        $this->requireChoiceHelp();

        $form = $this->factory->createNamed('name', CardChoiceType::class, null, [
            'choices' => ['String' => 'a', 'Translatable' => 'b', 'Description' => 'c'],
            'choice_help' => ['String' => 'Before %hour%', 'Translatable' => new TranslatableMessage('At %hour%', ['%hour%' => '12:00'])],
            'choice_description' => ['Description' => 'After %hour%'],
            'help_translation_parameters' => ['%hour%' => '18:00'],
        ]);

        $this->assertWidgetMatchesXpath($form->createView(), [],
            '/div
                [./label[1]/span/span[2][.="[trans]Before 18:00[/trans]"]]
                [./label[2]/span/span[2][.="[trans]At 12:00[/trans]"]]
                [./label[3]/span/span[2][.="[trans]After %hour%[/trans]"]]
            '
        );
    }

    public function testChoiceHelpIsNotRepeatedInTheEntryRow(): void
    {
        $this->requireChoiceHelp();

        $form = $this->factory->createNamed('name', CardChoiceType::class, null, [
            'choices' => self::CHOICES,
            'choice_help' => static fn (): string => 'Help',
        ]);

        $html = $this->renderRow($form->createView()[0]);

        $this->assertMatchesXpath($html, '/div[count(.//*[text()="[trans]Help[/trans]"])=1][not(.//*[@aria-describedby])]');
    }

    public function testCardsError(): void
    {
        $form = $this->factory->createNamed('name', CardChoiceType::class, null, [
            'choices' => self::CHOICES,
            'choice_description' => static fn (): string => 'Description',
        ]);
        $form->submit(null);
        $form->addError(new FormError('[trans]Error message[/trans]'));

        $this->assertWidgetMatchesXpath($form->createView(), [],
            '/div
                [@class="grid gap-4"]
                [count(./label[contains(@class, "border-danger-subtle")])=2]
                [count(./label/input[contains(@class, "border-danger-subtle")])=2]
                [count(./label/span/span[@class="block select-none text-sm font-medium text-fg-danger-strong"])=2]
                [count(./label/span/span[@class="block select-none text-sm text-fg-danger-strong"])=2]
            '
        );
    }

    public function testListError(): void
    {
        $form = $this->factory->createNamed('name', CardChoiceType::class, null, [
            'choices' => self::CHOICES,
            'layout' => 'list',
        ]);
        $form->submit(null);
        $form->addError(new FormError('[trans]Error message[/trans]'));

        $this->assertWidgetMatchesXpath($form->createView(), [],
            '/div
                [@class="bg-neutral-primary-soft border rounded-base divide-y divide-default border-danger-subtle"]
                [count(./label[@class="flex gap-2 w-full p-3 cursor-pointer"])=2]
            '
        );
    }

    public function testDisabled(): void
    {
        $form = $this->factory->createNamed('name', CardChoiceType::class, null, [
            'choices' => self::CHOICES,
            'choice_description' => static fn (): string => 'Description',
            'disabled' => true,
        ]);

        $this->assertWidgetMatchesXpath($form->createView(), [],
            '/div
                [count(./label[@class="flex gap-2.5 p-4 bg-neutral-primary-soft border border-default rounded-base shadow-xs cursor-not-allowed"])=2]
                [count(./label/input[@disabled])=2]
                [count(./label/span/span[contains(@class, "text-fg-disabled")])=4]
            '
        );
    }

    public function testLayoutPassedToTheWidget(): void
    {
        $form = $this->factory->createNamed('name', CardChoiceType::class, null, ['choices' => self::CHOICES]);

        $this->assertWidgetMatchesXpath($form->createView(), ['layout' => 'list'],
            '/div
                [@class="bg-neutral-primary-soft border border-default rounded-base divide-y divide-default"]
                [count(./label[@class="flex gap-2 w-full p-3 cursor-pointer"])=2]
            '
        );
    }

    public function testEntryError(): void
    {
        $form = $this->factory->createNamed('name', CardChoiceType::class, null, ['choices' => self::CHOICES]);
        $form->submit(null);
        $form->addError(new FormError('[trans]Error message[/trans]'));

        $this->assertWidgetMatchesXpath($form->createView()[0], [],
            '/label
                [contains(@class, "border-danger-subtle")]
                [./input[contains(@class, "border-danger-subtle")]]
                [./span/span[contains(@class, "text-fg-danger-strong")]]
            '
        );
    }

    public function testEntryDisabled(): void
    {
        $form = $this->factory->createNamed('name', CardChoiceType::class, null, [
            'choices' => self::CHOICES,
            'choice_attr' => ['Choice&A' => ['disabled' => true]],
        ]);

        $this->assertWidgetMatchesXpath($form->createView(), [],
            '/div
                [./label[1][contains(@class, "cursor-not-allowed")][./input[@disabled="disabled"][contains(@class, "disabled:cursor-not-allowed")]][./span/span[contains(@class, "text-fg-disabled")]]]
                [./label[2][contains(@class, "cursor-pointer")][./input[not(@disabled)]][./span/span[contains(@class, "text-heading")]]]
            '
        );
    }

    public function testSameNameAsChoiceType(): void
    {
        $choice = $this->factory->createNamed('name', ChoiceType::class, null, ['choices' => self::CHOICES, 'expanded' => true]);
        $cardChoice = $this->factory->createNamed('name', CardChoiceType::class, null, ['choices' => self::CHOICES]);

        $this->renderWidget($choice->createView());

        $this->assertWidgetMatchesXpath($cardChoice->createView(), [], '/div[@class="grid gap-4"][count(./label/input)=2]');
    }

    public function testCannotBeCollapsed(): void
    {
        $this->expectException(InvalidOptionsException::class);

        $this->factory->createNamed('name', CardChoiceType::class, null, ['expanded' => false]);
    }

    public function testChoiceDescriptionIsDeprecated(): void
    {
        $this->requireChoiceHelp();

        $deprecations = $this->collectDeprecations(['choice_description' => ['Choice&A' => 'Description']]);

        $this->assertSame(['Since tales-from-a-dev/flowbite-bundle 1.3: The "choice_description" option is deprecated, use "choice_help" instead.'], $deprecations);
    }

    public function testChoiceHelpIsNotDeprecated(): void
    {
        $this->requireChoiceHelp();

        $deprecations = $this->collectDeprecations(['choice_help' => ['Choice&A' => 'Help']]);

        $this->assertSame([], $deprecations);
    }

    public function testChoiceDescriptionIsNotDeprecatedWithoutChoiceHelp(): void
    {
        if (class_exists(ChoiceHelp::class)) {
            $this->markTestSkipped('The "choice_help" option exists since symfony/form 8.2.');
        }

        $deprecations = $this->collectDeprecations(['choice_description' => ['Choice&A' => 'Description']]);

        $this->assertSame([], $deprecations);
    }

    /**
     * @param array<string, mixed> $options
     *
     * @return list<string>
     */
    private function collectDeprecations(array $options): array
    {
        $deprecations = [];
        set_error_handler(static function (int $type, string $message) use (&$deprecations): bool {
            $deprecations[] = $message;

            return true;
        }, \E_USER_DEPRECATED);

        try {
            $this->factory->createNamed('name', CardChoiceType::class, null, ['choices' => self::CHOICES] + $options)->createView();
        } finally {
            restore_error_handler();
        }

        return $deprecations;
    }

    private function requireChoiceHelp(): void
    {
        if (!class_exists(ChoiceHelp::class)) {
            $this->markTestSkipped('The "choice_help" option requires symfony/form 8.2 or higher.');
        }
    }
}
