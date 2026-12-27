<?php

declare(strict_types=1);

use Symfony\Bridge\Twig\Extension\FormExtension;
use Symfony\Bridge\Twig\Extension\TranslationExtension;
use Symfony\Bridge\Twig\Form\TwigRendererEngine;
use Symfony\Component\Form\Extension\Core\Type\ButtonType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\ColorType;
use Symfony\Component\Form\Extension\Core\Type\DateIntervalType;
use Symfony\Component\Form\Extension\Core\Type\DateTimeType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\FileType;
use Symfony\Component\Form\Extension\Core\Type\MoneyType;
use Symfony\Component\Form\Extension\Core\Type\PercentType;
use Symfony\Component\Form\Extension\Core\Type\RadioType;
use Symfony\Component\Form\Extension\Core\Type\RangeType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\TimeType;
use Symfony\Component\Form\Extension\Core\Type\WeekType;
use Symfony\Component\Form\FormError;
use Symfony\Component\Form\FormRenderer;
use Symfony\Component\Form\Forms;
use TalesFromADev\FlowbiteBundle\Form\Type\SwitchType;
use TalesFromADev\FlowbiteBundle\Tests\Fixtures\TailwindRuntimeFactory;
use TalesFromADev\Twig\Extra\Tailwind\TailwindExtension;
use TalesFromADev\Twig\Extra\Tailwind\TailwindRuntime;
use Twig\Environment;
use Twig\Loader\FilesystemLoader;
use Twig\RuntimeLoader\FactoryRuntimeLoader;

$root = dirname(__DIR__, 2);

require $root.'/vendor/autoload.php';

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

$fields = [
    'text' => [TextType::class],
    'textarea' => [TextareaType::class],
    'select' => [ChoiceType::class, ['choices' => ['One' => 1, 'Two' => 2]]],
    'checkbox' => [CheckboxType::class],
    'radio' => [RadioType::class],
    'switch' => [SwitchType::class],
    'file' => [FileType::class],
    'color' => [ColorType::class],
    'range' => [RangeType::class],
    'money' => [MoneyType::class],
    'percent' => [PercentType::class],
    'date' => [DateType::class, ['widget' => 'choice']],
    'time' => [TimeType::class, ['widget' => 'choice', 'with_seconds' => true]],
    'datetime' => [DateTimeType::class, ['widget' => 'choice']],
    'interval' => [DateIntervalType::class],
    'week' => [WeekType::class, ['widget' => 'choice']],
    'button' => [ButtonType::class],
    'submit' => [SubmitType::class],
];

$cases = [
    'switch-on' => [SwitchType::class, ['data' => true]],
    'date-with-class' => [DateType::class, ['widget' => 'choice', 'attr' => ['class' => 'mt-1']]],
    'time-with-class' => [TimeType::class, ['widget' => 'choice', 'attr' => ['class' => 'mt-1']]],
    'datetime-with-flex' => [DateTimeType::class, ['widget' => 'choice', 'attr' => ['class' => 'flex gap-2']]],
];
foreach ($fields as $name => $field) {
    [$type, $options] = $field + [1 => []];
    $cases[$name] = [$type, $options];
    $cases[$name.'-disabled'] = [$type, ['disabled' => true] + $options];
    if (!in_array($type, [ButtonType::class, SubmitType::class], true)) {
        $cases[$name.'-error'] = [$type, $options, 'Error message'];
    }
}
foreach (['rounded-0', 'rounded-xxs', 'rounded-lg', 'rounded-2xl', 'bg-white', 'px-8', 'text-lg'] as $class) {
    $cases['override-'.$class] = [TextType::class, ['attr' => ['class' => $class]]];
}

$factory = Forms::createFormFactory();
$html = '';
foreach ($cases as $name => $case) {
    [$type, $options, $error] = $case + [1 => [], 2 => null];
    $form = $factory->createNamedBuilder('form')->add($name, $type, ['label' => $name] + $options)->getForm();
    if (null !== $error) {
        $form->submit([]);
        $form->get($name)->addError(new FormError($error));
    }

    $html .= sprintf('<div data-case="%s">%s</div>', $name, $renderer->searchAndRenderBlock($form->createView()[$name], 'row'));
}

if (!is_dir(__DIR__.'/build')) {
    mkdir(__DIR__.'/build');
}
file_put_contents(__DIR__.'/build/index.html', <<<HTML
    <!DOCTYPE html>
    <html lang="en">
        <head>
            <meta charset="utf-8">
            <title>Flowbite form theme</title>
            <link rel="stylesheet" href="theme.css">
        </head>
        <body class="bg-neutral-primary">
            <main class="grid grid-cols-3 gap-8 p-8">{$html}</main>
        </body>
    </html>

    HTML);
