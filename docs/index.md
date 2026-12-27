# Getting started

## Prerequisites

This bundle requires **PHP 8.1+**, **Symfony 6.4+** and **Flowbite 4 or 5**.

## Installation

First, you need to [install Flowbite](https://flowbite.com/docs/getting-started/symfony/) in your Symfony project.

Then, add [tales-from-a-dev/flowbite-bundle](https://packagist.org/packages/tales-from-a-dev/flowbite-bundle) 
to your ``composer.json`` file:

```bash
composer require tales-from-a-dev/flowbite-bundle
```

## Register and configure the bundle

Symfony Flex asks whether to execute the contrib recipes of this bundle and of `tales-from-a-dev/twig-tailwind-extra`. If you accept them, it does the next three steps for you and you only have to [compile your assets](#compiling-assets). If you refuse them, install with `--no-interaction` or do not use Flex, follow all the steps.

### Register the bundles

Add the following lines to `config/bundles.php`:

```php
// config/bundles.php
    
return [
    // ...
    TalesFromADev\Twig\Extra\Tailwind\Bridge\Symfony\Bundle\TalesFromADevTwigExtraTailwindBundle::class => ['all' => true],
    TalesFromADev\FlowbiteBundle\TalesFromADevFlowbiteBundle::class => ['all' => true],
];
```

The `Unknown "tailwind_merge" filter` error means that `TalesFromADevTwigExtraTailwindBundle` is not registered.

### Configuring Tailwind CSS

Update your Tailwind configuration to include the `templates` folder of the bundle:

```css
/* assets/styles/app.css */

@source "../../vendor/tales-from-a-dev/flowbite-bundle/templates/**/*.html.twig";
```

If your project has no `assets/styles/app.css` file, Symfony Flex displays this line instead of adding it. Copy it to your own CSS file and adapt the path.

#### Legacy Tailwind CSS configuration

If you are using the legacy Tailwind CSS configuration, add the following line to your `tailwind.config.js` file:

```js
// tailwind.config.js

module.exports = {
    content: [
        //...
        "./vendor/tales-from-a-dev/flowbite-bundle/templates/**/*.html.twig"
    ],
}
```

### Configuring Twig

Update your Twig configuration located in `config/packages/twig.yaml` to use the form theme:

```yaml
# config/packages/twig.yaml

twig:
    # ...
    form_themes: 
        - '@TalesFromADevFlowbite/form/default.html.twig'
```

### Compiling assets

Finally, run one of the following commands to build your front-end assets:

#### With [Tailwind bundle](https://symfony.com/bundles/TailwindBundle/current/index.html)

```bash
php bin/console tailwind:build 
```

#### With Webpack Encore

```bash
# With npm
npm run watch

# With yarn
yarn watch
```
