<?php

declare(strict_types=1);

namespace TalesFromADev\FlowbiteBundle\Tests\Fixtures;

use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\BirthdayType;
use Symfony\Component\Form\Extension\Core\Type\ButtonType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\ColorType;
use Symfony\Component\Form\Extension\Core\Type\CountryType;
use Symfony\Component\Form\Extension\Core\Type\CurrencyType;
use Symfony\Component\Form\Extension\Core\Type\DateIntervalType;
use Symfony\Component\Form\Extension\Core\Type\DateTimeType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\EnumType;
use Symfony\Component\Form\Extension\Core\Type\FileType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\LanguageType;
use Symfony\Component\Form\Extension\Core\Type\LocaleType;
use Symfony\Component\Form\Extension\Core\Type\MoneyType;
use Symfony\Component\Form\Extension\Core\Type\NumberType;
use Symfony\Component\Form\Extension\Core\Type\PasswordType;
use Symfony\Component\Form\Extension\Core\Type\PercentType;
use Symfony\Component\Form\Extension\Core\Type\RadioType;
use Symfony\Component\Form\Extension\Core\Type\RangeType;
use Symfony\Component\Form\Extension\Core\Type\RepeatedType;
use Symfony\Component\Form\Extension\Core\Type\ResetType;
use Symfony\Component\Form\Extension\Core\Type\SearchType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\Extension\Core\Type\TelType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\TimeType;
use Symfony\Component\Form\Extension\Core\Type\TimezoneType;
use Symfony\Component\Form\Extension\Core\Type\UrlType;
use Symfony\Component\Form\Extension\Core\Type\WeekType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use TalesFromADev\FlowbiteBundle\Form\Type\CardChoiceType;
use TalesFromADev\FlowbiteBundle\Form\Type\SwitchType;

final class DemoType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('text', TextType::class, [
                'help' => 'Text help',
            ])
            ->add('textarea', TextareaType::class, [
                'attr' => [
                    'rows' => 3,
                ],
                'help' => 'Textarea help',
            ])
            ->add('email', EmailType::class, [
                'help' => 'Email help',
            ])
            ->add('integer', IntegerType::class, [
                'help' => 'Integer help',
            ])
            ->add('money', MoneyType::class, [
                'help' => 'Money help',
            ])
            ->add('number', NumberType::class, [
                'html5' => true,
                'help' => 'Number help',
            ])
            ->add('password', PasswordType::class, [
                'help' => 'Password help',
            ])
            ->add('percent', PercentType::class, [
                'type' => 'integer',
                'help' => 'Percent help',
            ])
            ->add('percent_without_symbol', PercentType::class, [
                'symbol' => false,
                'type' => 'integer',
                'help' => 'Percent without symbol help',
            ])
            ->add('search', SearchType::class, [
                'help' => 'Search help',
            ])
            ->add('url', UrlType::class, [
                'help' => 'Url help',
                'default_protocol' => 'https',
            ])
            ->add('range', RangeType::class, [
                'attr' => [
                    'min' => 1,
                    'max' => 50,
                ],
                'help' => 'Range help',
            ])
            ->add('tel', TelType::class, [
                'help' => 'Tel help',
            ])
            ->add('color', ColorType::class, [
                'help' => 'Color help',
            ])
            ->add('choice', ChoiceType::class, [
                'choices' => [
                    'Foo' => 'foo',
                    'Bar' => 'bar',
                    'Baz' => 'baz',
                ],
                'help' => 'Choice help',
            ])
            ->add('choice_checkbox', ChoiceType::class, [
                'choices' => [
                    'Foo' => 'foo',
                    'Bar' => 'bar',
                    'Baz' => 'baz',
                ],
                'expanded' => true,
                'multiple' => true,
                'help' => 'Checkbox help',
            ])
            ->add('choice_checkbox_inline', ChoiceType::class, [
                'choices' => [
                    'Foo' => 'foo',
                    'Bar' => 'bar',
                    'Baz' => 'baz',
                ],
                'expanded' => true,
                'multiple' => true,
                'attr' => [
                    'class' => 'flex gap-4',
                ],
                'help' => 'Checkbox inline help',
            ])
            ->add('choice_radio', ChoiceType::class, [
                'choices' => [
                    'Foo' => 'foo',
                    'Bar' => 'bar',
                    'Baz' => 'baz',
                ],
                'expanded' => true,
                'help' => 'Choice help',
            ])
            ->add('choice_radio_inline', ChoiceType::class, [
                'choices' => [
                    'Foo' => 'foo',
                    'Bar' => 'bar',
                    'Baz' => 'baz',
                ],
                'expanded' => true,
                'attr' => [
                    'class' => 'flex gap-4',
                ],
                'help' => 'Choice inline help',
            ])
            ->add('enum_radio', EnumType::class, [
                'class' => DummyEnum::class,
                'expanded' => true,
                'help' => 'Choice inline help',
            ])
            ->add('enum_checkbox', EnumType::class, [
                'class' => DummyEnum::class,
                'expanded' => true,
                'multiple' => true,
                'help' => 'Choice inline help',
            ])
            ->add('card_choice', CardChoiceType::class, [
                'choices' => [
                    'Foo' => 'foo',
                    'Bar' => 'bar',
                ],
                'choice_description' => [
                    'Foo' => 'Foo description',
                    'Bar' => 'Bar description',
                ],
                'attr' => [
                    'class' => 'sm:grid-cols-2',
                ],
                'help' => 'Card choice help',
            ])
            ->add('card_choice_list', CardChoiceType::class, [
                'choices' => [
                    'Foo' => 'foo',
                    'Bar' => 'bar',
                    'Baz' => 'baz',
                ],
                'multiple' => true,
                'layout' => 'list',
                'help' => 'Card choice list help',
            ])
            ->add('card_choice_horizontal_list', CardChoiceType::class, [
                'choices' => [
                    'Foo' => 'foo',
                    'Bar' => 'bar',
                    'Baz' => 'baz',
                ],
                'layout' => 'horizontal_list',
                'help' => 'Card choice horizontal list help',
            ])
            ->add('country_with_flag', CountryType::class, [
                'help' => 'Country help',
            ])
            ->add('language', LanguageType::class, [
                'help' => 'Language help',
            ])
            ->add('locale', LocaleType::class, [
                'help' => 'Locale help',
            ])
            ->add('timezone', TimezoneType::class, [
                'help' => 'Timezone help',
            ])
            ->add('currency', CurrencyType::class, [
                'help' => 'Currency help',
            ])
            ->add('date_choice', DateType::class, [
                'widget' => 'choice',
                'attr' => [
                    'class' => 'flex',
                ],
                'help' => 'Date choice help',
            ])
            ->add('date_html5', DateType::class, [
                'widget' => 'single_text',
                'help' => 'Date html5 help',
            ])
            ->add('date_interval', DateIntervalType::class, [
                'help' => 'Date interval help',
            ])
            ->add('date_time', DateTimeType::class, [
                'help' => 'Datetime help',
            ])
            ->add('date_time_html5', DateTimeType::class, [
                'widget' => 'single_text',
                'help' => 'Datetime html5 help',
            ])
            ->add('date_time_split', DateTimeType::class, [
                'date_widget' => 'single_text',
                'help' => 'Datetime html5 help',
                'attr' => [
                    'class' => 'flex gap-2 *:last:min-w-[150px]',
                ],
            ])
            ->add('time', TimeType::class, [
                'help' => 'Time help',
            ])
            ->add('time_with_only_hour', TimeType::class, [
                'with_minutes' => false,
                'with_seconds' => false,
                'help' => 'Time help',
            ])
            ->add('time_choice', TimeType::class, [
                'with_minutes' => true,
                'with_seconds' => true,
                'help' => 'Time choice help',
            ])
            ->add('time_text', TimeType::class, [
                'with_minutes' => true,
                'with_seconds' => true,
                'widget' => 'text',
                'help' => 'Time text help',
            ])
            ->add('time_single_text', TimeType::class, [
                'with_minutes' => true,
                'with_seconds' => true,
                'widget' => 'single_text',
                'help' => 'Time help',
            ])
            ->add('time_html5', TimeType::class, [
                'widget' => 'single_text',
                'help' => 'Time html5 help',
            ])
            ->add('birthday_choice', BirthdayType::class, [
                'widget' => 'choice',
                'help' => 'Birthday help',
            ])
            ->add('birthday_text', BirthdayType::class, [
                'widget' => 'text',
                'help' => 'Birthday text help',
            ])
            ->add('birthday_single_text', BirthdayType::class, [
                'widget' => 'single_text',
                'help' => 'Birthday text help',
            ])
            ->add('week', WeekType::class, [
                'help' => 'Week help',
            ])
            ->add('week_no_html5', WeekType::class, [
                'html5' => false,
                'help' => 'Week help',
            ])
            ->add('week_choice', WeekType::class, [
                'input' => 'array',
                'widget' => 'choice',
                'help' => 'Week help',
            ])
            ->add('week_text', WeekType::class, [
                'input' => 'string',
                'widget' => 'text',
                'help' => 'Week help',
            ])
            ->add('file', FileType::class, [
                'help' => 'File help',
            ])
            ->add('checkbox', CheckboxType::class, [
                'help' => 'Checkbox help',
            ])
            ->add('radio', RadioType::class, [
                'help' => 'Radio help',
            ])
            ->add('switch', SwitchType::class, [
                'help' => 'Switch help',
            ])
            ->add('repeated', RepeatedType::class, [
                'first_options' => [
                    'help' => 'First option help',
                ],
                'second_options' => [
                    'help' => 'Second option help',
                ],
            ])
            ->add('button', ButtonType::class)
            ->add('reset', ResetType::class)
            ->add('submit', SubmitType::class)
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'required' => false,
        ]);
    }
}
