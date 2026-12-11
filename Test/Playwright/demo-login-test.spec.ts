import {test, expect} from '@loki/test';
import config, {noDemoLoginConfig, themes} from './config/config';
import {configureTheme, expectTheme} from './helpers/demo-objects';

test.describe.configure({mode: 'serial'});

test.describe('LokiCheckout_Demo demo login notice', () => {
    for (const theme of themes) {
        test(`should show the demo customer credentials on the login page (${theme.name})`, async ({page}) => {
            test.skip(!theme.theme.startsWith('Hyva/'), 'The demo login notice is only added for Hyvä');

            await configureTheme(page, config, theme);

            await page.goto('/customer/account/login/');
            await expectTheme(page, theme);

            const notice = page.locator('#demo_notice');
            await expect(notice).toBeVisible();
            await expect(notice).toContainText('Try Demo Customer Access');
            await expect(notice).toContainText('roni_cost@example.com');
        });

        test(`should hide the demo login notice without credentials (${theme.name})`, async ({page}) => {
            test.skip(!theme.theme.startsWith('Hyva/'), 'The demo login notice is only added for Hyvä');

            await configureTheme(page, noDemoLoginConfig, theme);

            await page.goto('/customer/account/login/');
            await expectTheme(page, theme);

            await expect(page.locator('#demo_notice')).toHaveCount(0);
        });
    }
});
