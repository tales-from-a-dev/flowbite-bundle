# Theme customization

## Overriding CSS classes

All CSS classes are contained in [Twig blocks](https://github.com/tales-from-a-dev/flowbite-bundle/blob/main/templates/form/default.html.twig#L278) 
which allows customizing the theme very easily.

Create a theme in your `templates` directory that contains only the blocks you want to replace, with any Tailwind CSS class you want:

```twig
{# templates/form/layout.html.twig #}

{% block class_submit -%}
    text-white bg-success rounded-full px-6 py-3
{%- endblock class_submit %}
```

Then update your `twig` configuration to register it after the theme of the bundle:

```yaml
# config/packages/twig.yaml

twig:
    # ...
    form_themes:
        - '@TalesFromADevFlowbite/form/default.html.twig'
        - 'form/layout.html.twig'
```

To change the classes of a single form, use the `form_theme` tag instead:

```twig
{% form_theme form 'form/layout.html.twig' %}

{{ form(form) }}
```

### Extending the default classes

A block replaces all the classes of the original one. To keep them and add yours, import the theme of the bundle with `use` and output `parent()`. Merge the result so that yours win in case of conflict:

```twig
{# templates/form/layout.html.twig #}

{% use '@TalesFromADevFlowbite/form/default.html.twig' %}

{% block class_submit -%}
    {{ (parent() ~ ' rounded-full')|tailwind_merge }}
{%- endblock class_submit %}
```

## Merging of CSS classes

Classes passed through the `attr` option are merged with those of the theme, and yours win in case of conflict. The bundle registers the radius names added by Flowbite (`rounded-0`, `rounded-xxs` and `rounded-base`) so that they are part of it.

If you define your own `additional_configuration`, it replaces the one of the bundle, so keep these names in it:

```yaml
# config/packages/tales_from_a_dev_twig_extra_tailwind.yaml

tales_from_a_dev_twig_extra_tailwind:
    tailwind_merge:
        additional_configuration:
            theme:
                radius: ['0', 'xxs', 'base']
```

## Class blocks list

Here is a list of all available class blocks:

* Label
  * class_label
  * class_input_radio_label
  * class_input_switch_label
  * class_input_switch_label_container
* Input
  * class_input_text
  * class_input_range
  * class_input_file
  * class_input_color
  * class_input_radio
  * class_input_checkbox
  * class_input_switch
* Select
  * class_select
* Textarea
  * class_textarea
* Button / Submit
  * class_button
  * class_submit
* Card choice
  * class_card_choice_cards
  * class_card_choice_list
  * class_card_choice_horizontal_list
  * class_card_choice_cards_entry
  * class_card_choice_list_entry
  * class_card_choice_input
  * class_card_choice_label
  * class_card_choice_description
* Various
  * class_input_group
  * class_addon
  * class_widget_addon_prepend
  * class_widget_addon_append
  * class_addon_prepend
  * class_addon_append
  * class_time_separator
  * class_week_separator
  * class_help_text
* Error
  * class_label_error
  * class_input_radio_label_error
  * class_input_switch_label_error
  * class_input_error
  * class_card_choice_error
  * class_card_choice_text_error
  * class_text_error
* Disabled
  * class_input_disabled
  * class_input_radio_label_disabled
  * class_input_switch_disabled
  * class_input_switch_label_disabled
  * class_input_switch_label_container_disabled
  * class_button_disabled
  * class_card_choice_entry_disabled
  * class_card_choice_text_disabled
