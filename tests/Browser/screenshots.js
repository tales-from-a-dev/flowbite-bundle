import { fileURLToPath } from 'node:url';
import { firefox } from '@playwright/test';

const screenshots = [
    { file: 'default.png', page: 'demo.html', colorScheme: 'light' },
    { file: 'default_error.png', page: 'demo_error.html', colorScheme: 'light' },
    { file: 'dark.png', page: 'demo.html', colorScheme: 'dark' },
    { file: 'dark_error.png', page: 'demo_error.html', colorScheme: 'dark' },
];

const browser = await firefox.launch();
const page = await browser.newPage({ viewport: { width: 638, height: 900 }, locale: 'en-US' });

for (const { file, page: name, colorScheme } of screenshots) {
    await page.goto(new URL(`./build/${name}`, import.meta.url).href);
    await page.locator('html').evaluate(async (html, scheme) => {
        html.classList.add(scheme);
        html.style.colorScheme = scheme;
        await document.fonts.ready;
    }, colorScheme);
    await page.screenshot({
        path: fileURLToPath(new URL(`../../docs/screenshots/${file}`, import.meta.url)),
        fullPage: true,
        animations: 'disabled',
    });
}

await browser.close();
