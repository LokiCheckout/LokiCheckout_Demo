import {test, expect} from '@loki/test';
import config, {themes} from './config/config';
import {configureTheme, expectTheme} from './helpers/demo-objects';

test.describe.configure({mode: 'serial'});

test.describe('LokiCheckout_Demo homepage', () => {
    for (const theme of themes) {
        test(`should go from the homepage to the demo checkout (${theme.name})`, async ({page}) => {
            await configureTheme(page, config, theme);

            await page.goto('/');
            await expectTheme(page, theme);

            const button = page.getByRole('button', {name: 'To the demo checkout'});
            await expect(button).toBeVisible();

            await button.click();

            await expect(page).toHaveURL(/\/checkout\/?(#.*)?$/);
            await expect(page).not.toHaveURL(/\/checkout\/cart\/?$/);
            await expect(page).toHaveTitle(/Checkout/);
        });
    }
});
