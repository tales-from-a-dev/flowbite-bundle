# Custom Form Types

This bundle provides the following custom form types:

* [CardChoiceType](#cardchoicetype)
* [SwitchType](#switchtype)

## CardChoiceType

The `CardChoiceType` type has the same behavior as an expanded `ChoiceType` and displays each choice in a [bordered card](https://flowbite.com/docs/forms/radio/#bordered). It renders radio buttons, or checkboxes when the `multiple` option is `true`:

```php
namespace App\Form;

use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use TalesFromADev\FlowbiteBundle\Form\Type\CardChoiceType;

class OrderType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('delivery', CardChoiceType::class, [
                'choices' => [
                    'Standard' => 'standard',
                    'Express' => 'express',
                ],
                // Symfony 8.2 or higher, use "choice_description" with older versions
                'choice_help' => [
                    'Standard' => 'Delivered in 3 to 5 days',
                    'Express' => 'Delivered tomorrow',
                ],
            ])
        ;
    }
}
```

It accepts the options of `ChoiceType`, except that `expanded` is always `true`, and the following ones:

### `layout`

**type**: `string` **default**: `cards`

* `cards`: one card per choice
* `list`: a single card with one choice per row
* `horizontal_list`: a single card with the choices side by side, or one per row on small screens

Use the `attr` option to change the layout, for example to display the cards in two columns:

```php
$builder->add('delivery', CardChoiceType::class, [
    // ...
    'attr' => ['class' => 'md:grid-cols-2'],
]);
```

### `choice_help`

**type**: `array`, `callable`, `string` or `null` **default**: `null`

The text displayed under the label of each choice. This is the native option of `ChoiceType`, available with Symfony 8.2 or higher. Use an array with the same keys as `choices`, a property path, or a callable that returns the text, or `null` for none:

```php
$builder->add('plan', CardChoiceType::class, [
    'choices' => $plans,
    'choice_label' => 'name',
    'choice_help' => 'description',
]);
```

It is translated like the label, with the `help_translation_parameters` of the field, and rendered as HTML when the `help_html` option is `true`.

### `choice_description`

**type**: `array`, `callable` or `null` **default**: `null`

> [!WARNING]
> With Symfony 8.2 or higher, this option is deprecated since version 1.3 of the bundle and will be removed in 2.0. Use `choice_help` instead.

The equivalent of `choice_help` for older versions of Symfony. It accepts an array or a callable, but no property path:

```php
$builder->add('plan', CardChoiceType::class, [
    'choices' => $plans,
    'choice_label' => 'name',
    'choice_description' => fn (Plan $plan, int|string $key, string $value): ?string => $plan->getDescription(),
]);
```

It is always escaped, whatever the value of `help_html`, and is displayed instead of `choice_help` when a choice has both.

## SwitchType

The `SwitchType` type has the same behavior as the `CheckboxType` type and allows to display a checkbox as a [toggle switch](https://flowbite.com/docs/forms/toggle/):

```php
namespace App\Form;

use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use TalesFromADev\FlowbiteBundle\Form\Type\SwitchType;

class TemplateType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('switch', SwitchType::class)
        ;
    }
}
```

It accepts the options of `CheckboxType` and the following one:

### `label_container_attr`

**type**: `array` **default**: `[]`

The HTML attributes of the `<label>` element that contains the switch and its text:

```php
$builder->add('switch', SwitchType::class, [
    'label_container_attr' => ['class' => 'w-full justify-between'],
]);
```
