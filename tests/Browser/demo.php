<?php

declare(strict_types=1);

use Symfony\Component\Form\FormError;
use Symfony\Component\Form\Forms;
use TalesFromADev\FlowbiteBundle\Tests\Fixtures\DemoType;
use TalesFromADev\FlowbiteBundle\Tests\Fixtures\FormRendererFactory;

require dirname(__DIR__, 2).'/vendor/autoload.php';

$errors = [
    'This value should not be blank.' => [
        'text', 'textarea', 'email', 'integer', 'money', 'number', 'password', 'percent', 'percent_without_symbol', 'search', 'url', 'tel',
        'date_time_html5', 'time_text', 'time_single_text', 'time_html5', 'birthday_text', 'birthday_single_text', 'file',
    ],
    'This value should be equal to "#ffffff".' => ['color'],
    'This value should be equal to "baz".' => ['choice', 'enum_checkbox', 'card_choice', 'card_choice_list', 'card_choice_horizontal_list'],
    'This value should be equal to "FR".' => ['country_with_flag'],
    'This value should be equal to "fr".' => ['language', 'locale'],
    'This value should be equal to "EUR".' => ['currency'],
    'This value should be greater than today.' => ['date_choice', 'birthday_choice'],
    'This value should be true.' => ['checkbox', 'radio', 'switch'],
    'Please enter a valid date and time.' => ['date_time_split'],
];

$factory = Forms::createFormFactory();
$form = $factory->createNamed('default', DemoType::class);

$formWithErrors = $factory->createNamed('default', DemoType::class);
$formWithErrors->submit([]);
foreach ($errors as $message => $fields) {
    foreach ($fields as $field) {
        $formWithErrors->get($field)->addError(new FormError($message));
    }
}
$formWithErrors->get('repeated')->get('first')->addError(new FormError('This value should not be blank.'));

if (!is_dir(__DIR__.'/build')) {
    mkdir(__DIR__.'/build');
}
foreach (['demo' => $form, 'demo_error' => $formWithErrors] as $name => $demo) {
    $html = FormRendererFactory::create()->searchAndRenderBlock($demo->createView(), 'row', ['attr' => ['class' => 'grid gap-6']]);

    file_put_contents(sprintf('%s/build/%s.html', __DIR__, $name), <<<HTML
        <!DOCTYPE html>
        <html lang="en">
            <head>
                <meta charset="utf-8">
                <title>Flowbite form theme</title>
                <link rel="stylesheet" href="../node_modules/inter-ui/inter.css">
                <link rel="stylesheet" href="theme.css">
            </head>
            <body class="bg-neutral-primary">
                <main class="w-full max-w-xl mx-auto py-8">{$html}</main>
            </body>
        </html>

        HTML);
}
