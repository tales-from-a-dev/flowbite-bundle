import { defineConfig } from '@playwright/test';

export default defineConfig({
    testMatch: 'theme.spec.js',
    fullyParallel: true,
    forbidOnly: !!process.env.CI,
    reporter: 'list',
    use: { viewport: { width: 1280, height: 720 } },
    projects: [
        { name: 'light', use: { theme: 'light' } },
        { name: 'dark', use: { theme: 'dark' } },
    ],
});
