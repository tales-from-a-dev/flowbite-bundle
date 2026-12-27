import { readFileSync } from 'node:fs';
import { fileURLToPath } from 'node:url';
import { test as base, expect } from '@playwright/test';

const pagePath = new URL('./build/index.html', import.meta.url);
const stylesheetPath = fileURLToPath(new URL('./build/theme.css', import.meta.url));

const test = base.extend({
    theme: ['light', { option: true }],
    page: async ({ page, theme }, use) => {
        await page.goto(pagePath.href);
        await page.locator('html').evaluate((html, name) => html.classList.add(name), theme);
        await use(page);
    },
});

const field = (page, name, selector = 'input, select, textarea, button') => page.locator(`[data-case="${name}"]`).locator(selector);
const style = (locator, property) => locator.evaluate((element, name) => getComputedStyle(element)[name], property);
const boxes = (locator) => locator.evaluateAll((elements) => elements.map((element) => element.getBoundingClientRect().toJSON()));

for (const name of ['text', 'textarea', 'select', 'checkbox', 'radio', 'file', 'color']) {
    test(`${name} has a visible border`, async ({ page }) => {
        const control = field(page, name);

        const width = await style(control, 'borderTopWidth');
        const border = await style(control, 'borderTopColor');
        const background = await style(control, 'backgroundColor');

        expect(width).toBe('1px');
        expect(border).not.toBe(background);
    });
}

for (const name of ['text', 'textarea', 'select', 'checkbox', 'radio', 'file', 'color', 'money', 'percent', 'date', 'time', 'datetime', 'interval', 'week', 'cards', 'list', 'horizontal-list']) {
    test(`${name} shows its error state on every control`, async ({ page }) => {
        const normal = await style(field(page, name).first(), 'backgroundColor');

        const backgrounds = await field(page, `${name}-error`).evaluateAll((elements) => elements.map((element) => getComputedStyle(element).backgroundColor));

        expect(backgrounds).not.toHaveLength(0);
        expect(backgrounds).not.toContain(normal);
    });
}

for (const name of ['select', 'file', 'color', 'money', 'percent', 'date', 'time', 'week']) {
    test(`${name} is as high as a text input`, async ({ page }) => {
        const [text] = await boxes(field(page, 'text'));

        const controls = await boxes(field(page, name));

        for (const control of controls) {
            expect(control.height).toBeCloseTo(text.height, 0);
        }
    });
}

for (const [name, count] of Object.entries({ date: 3, 'date-with-class': 3, time: 3, 'time-with-class': 2, 'datetime-with-flex': 5, interval: 3, week: 2, 'horizontal-list': 2 })) {
    test(`${name} is displayed on one row`, async ({ page }) => {
        const controls = await boxes(field(page, name));

        expect(controls).toHaveLength(count);
        expect(new Set(controls.map(({ top }) => top)).size).toBe(1);
    });
}

for (const [name, selector] of Object.entries({ cards: 'div > label', list: '#form_list', 'horizontal-list': '#form_horizontal-list' })) {
    test(`${name} has a visible border, red on error`, async ({ page }) => {
        const card = field(page, name, selector).last();
        const border = await style(card, 'borderTopColor');

        const error = field(page, `${name}-error`, selector.replace(name, `${name}-error`)).last();

        await expect(card).toHaveCSS('border-top-width', '1px');
        await expect(card).not.toHaveCSS('background-color', border);
        await expect(error).not.toHaveCSS('border-top-color', border);
    });
}

test('list separates its choices', async ({ page }) => {
    const [first, second] = await boxes(field(page, 'list', '#form_list > label'));

    const separator = field(page, 'list', '#form_list > label').first();

    expect(second.top).toBeGreaterThanOrEqual(first.bottom);
    await expect(separator).toHaveCSS('border-bottom-width', '1px');
});

test('datetime separates its date and time rows', async ({ page }) => {
    const [date, time] = await boxes(page.locator('#form_datetime > div'));

    expect(time.top - date.bottom).toBeGreaterThanOrEqual(8);
});

test('color shows a usable swatch', async ({ page }) => {
    const height = await field(page, 'color').evaluate((element) => {
        const { paddingTop, paddingBottom } = getComputedStyle(element);

        return element.clientHeight - parseFloat(paddingTop) - parseFloat(paddingBottom);
    });

    expect(height).toBeGreaterThanOrEqual(20);
});

for (const name of ['button', 'submit']) {
    test(`disabled ${name} looks disabled`, async ({ page }) => {
        const color = await style(field(page, name), 'color');

        const disabled = field(page, `${name}-disabled`);

        await expect(disabled).toHaveCSS('cursor', 'not-allowed');
        await expect(disabled).not.toHaveCSS('color', color);
    });
}

for (const [name, label] of Object.entries({ checkbox: 'label', radio: 'label', switch: 'label span' })) {
    test(`disabled ${name} has a disabled label`, async ({ page }) => {
        const color = await style(field(page, name, label), 'color');

        const disabled = field(page, `${name}-disabled`, label);

        await expect(disabled).not.toHaveCSS('color', color);
    });
}

test('switch looks different when it is on', async ({ page }) => {
    const off = await style(field(page, 'switch', 'input + div'), 'backgroundColor');

    const on = field(page, 'switch-on', 'input + div');

    await expect(on).not.toHaveCSS('background-color', off);
});

for (const [className, property] of Object.entries({
    'rounded-0': 'borderTopLeftRadius',
    'rounded-xxs': 'borderTopLeftRadius',
    'rounded-lg': 'borderTopLeftRadius',
    'rounded-2xl': 'borderTopLeftRadius',
    'bg-white': 'backgroundColor',
    'px-8': 'paddingLeft',
    'text-lg': 'fontSize',
})) {
    test(`${className} overrides the theme`, async ({ page }) => {
        const expected = await page.locator('body').evaluate((body, [name, key]) => {
            const reference = document.createElement('div');
            reference.className = name;
            body.append(reference);

            return getComputedStyle(reference)[key];
        }, [className, property]);

        const actual = await style(field(page, `override-${className}`), property);

        expect(actual).toBe(expected);
    });
}

for (const [name, labels] of Object.entries({ date: ['Month', 'Day', 'Year'], time: ['Hour', 'Minute', 'Second'], week: ['Year', 'Week'] })) {
    test(`every control of ${name} has an accessible name`, async ({ page }) => {
        const names = field(page, name);

        await expect(names).toHaveCount(labels.length);
        for (const [index, label] of labels.entries()) {
            await expect(names.nth(index)).toHaveAccessibleName(label);
        }
    });
}

test('every class of the theme exists in the stylesheet', async ({ page }) => {
    const stylesheet = readFileSync(stylesheetPath, 'utf8');
    const markers = ['peer', 'required'];

    const selectors = await page.locator('main').evaluate((main) => [
        ...new Set([...main.querySelectorAll('[class]')].flatMap((element) => [...element.classList])),
    ].map((name) => [name, `.${CSS.escape(name)}`]));
    const missing = selectors.filter(([name, selector]) => !markers.includes(name) && !stylesheet.includes(selector)).map(([name]) => name);

    expect(selectors.length).toBeGreaterThan(50);
    expect(missing).toEqual([]);
});
