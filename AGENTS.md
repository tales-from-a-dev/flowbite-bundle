# AGENTS.md

This file provides guidance to coding agents when working with code in this repository.

Symfony bundle providing a Twig form theme for Flowbite 4 and 5 / Tailwind CSS 4. The `0.x` branch maintains the pre-v4 Flowbite line, so a fix may be relevant to both `main` and `0.x`.

## Commands

```bash
composer install
composer cs        # php-cs-fixer, dry run
composer cs:fix
composer test -- --no-coverage
composer test -- --no-coverage --filter testSwitchLabelError
composer test -- --no-coverage tests/FormLayout/SwitchLayoutTest.php
```

`phpunit.xml.dist` always enables coverage reports and `failOnWarning`, so a plain `composer test` exits 1 with a "PHPUnit test runner warning" when Xdebug is not in coverage mode, even though every test passes. Use `--no-coverage`, or `XDEBUG_MODE=coverage composer test` to get the report in `.coverage/`.

CI runs `composer cs` on PHP 8.1, and `composer test -- --no-coverage` on PHP 8.1 to 8.6 with Symfony 6.4, 7.4 and 8.2. Code must stay compatible with PHP 8.1 and Symfony 6.4.

The `all tests passed` job of the CI fails unless every other job succeeded: add any new job to its `needs`.

## Architecture

Nearly everything lives in `templates/form/default.html.twig`. The bundle class only prepends the `tailwind_merge` configuration that registers Flowbite's radius names (it has no service or configuration of its own), and there are two custom form types. `SwitchType` is a `CheckboxType` child whose `switch` block prefix maps to the `switch_widget` / `switch_label` blocks. `CardChoiceType` is an always expanded `ChoiceType` child: it adds a `card_choice_entry` block prefix to its children, so `card_choice_entry_widget` renders both the input and its label.

The theme `{% use %}`s Symfony's `form_div_layout.html.twig` and overrides its blocks. Two kinds of blocks coexist:

- **Rendering blocks** (`*_widget`, `*_label`, `form_row`, ...) compute the classes, merge them into `attr`, then usually delegate the markup to `parent()`.
- **`class_*` blocks** hold only Tailwind class strings. They are the public customization API: users `{% use %}` the theme and override them. Never hardcode in a rendering block a class users may want to change, and treat renaming or removing a `class_*` block as a BC break. The full list is documented in `docs/theme_customization.md` and must be kept in sync.

Mechanics to know before editing the theme:

- Classes are combined as `(block('class_x') ~ ' ' ~ attr.class|default(''))|trim|tailwind_merge`. The filter comes from `tales-from-a-dev/twig-tailwind-extra` and resolves conflicts in favour of the last class, so order matters: user-supplied classes go after the defaults.
- Error and disabled classes are not added by each widget but in `widget_attributes`, on top of the already merged classes. It also adds `aria-invalid="true"` to invalid controls. The switch renders its input with the parent block, so `switch_widget` adds the attribute itself. Buttons and the labels and track of checkboxes, radios and switches add their own `class_*_disabled` block. Compound widgets pass their `valid` variable down to their children.
- The controls of split dates, times and weeks have no visible label: `label_as_attr` makes `widget_attributes` print it as `aria-label`.
- `money_widget` and `percent_widget` pass a pre-computed `attr_class` to `form_widget_simple`, which otherwise falls back to `class_input_text`.
- `form_row` renders a `<fieldset>` with a `<legend>` for compound fields and a `<div>` with a `<label>` for the others. `aria-describedby` goes on the fieldset, and `aria-invalid` only on the controls.
- Checkbox, radio and switch render their label from the widget block, by calling `form_label(form, null, { widget: ... })`. The label blocks output nothing when `widget` is undefined, which prevents `form_row` from rendering the label twice. A checkbox or radio takes the validity of its parent only when that parent is an expanded choice: any other invalid parent may just have an invalid sibling.

## Tests

`tests/FormLayout/` has one test class per form type, extending `AbstractFlowbiteLayoutTestCase` (built on twig-bridge's `FormLayoutTestCase`, no kernel). Tests render a form and assert with XPath on the exact `class` attribute after `tailwind_merge`, so changing any `class_*` block means updating the expected strings, including the error and disabled variants, where merging drops the overridden classes.

`BundleTest` boots `TestKernel` to check the bundle wiring, and `ThemeOverrideTest` checks that a theme with a single block is enough to customize the classes.

Translated strings appear as `[trans]...[/trans]` because of `StubTranslator`.

`tests/Browser/` checks what XPath cannot: the computed styles once the theme is compiled with Tailwind and Flowbite (visible borders, one-row layouts, class overrides), in light and dark mode. `render.php` renders the fields to a static page and `theme.spec.js` runs the assertions on it with Playwright. Add a check there when a bug only shows in the browser.

```bash
cd tests/Browser
npm ci && npx playwright install --only-shell chromium
npm test
npm test -- -g "color"
```

`npm run screenshots`, in the same directory, regenerates the images of `docs/screenshots/` from `DemoType`, with the errors listed in `demo.php`. It needs Firefox (`npx playwright install firefox`), the only browser where Flowbite colors the filled part of a range. Run it after a visible change of the theme. CI does not compare the images, but it does build the page.
