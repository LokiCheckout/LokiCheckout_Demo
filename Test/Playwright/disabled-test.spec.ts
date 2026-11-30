import {test, expect} from '@loki/test';
import {disabledConfig, themes} from './config/config';
import {configureTheme, postAddToCart, setupThemedCheckout, Switcher, TourGuide} from './helpers/demo-objects';

test.describe.configure({mode: 'serial'});

test.describe('LokiCheckout_Demo disabled', () => {
    for (const theme of themes) {
        test(`should not show the demo features in the checkout (${theme.name})`, async ({page, context}) => {
            await setupThemedCheckout(page, context, disabledConfig, theme);

            await expect(new Switcher(page, 'skin-switcher').getAllLocator()).toHaveCount(0);
            await expect(new Switcher(page, 'grid-layout-switcher').getAllLocator()).toHaveCount(0);
            await expect(new TourGuide(page).startButton()).toHaveCount(0);
            await expect(page.getByText('Powered by')).toHaveCount(0);
        });

        test(`should not show the demo homepage (${theme.name})`, async ({page}) => {
            await configureTheme(page, disabledConfig, theme);

            await page.goto('/');
            await expect(page.getByRole('button', {name: 'To the demo checkout'})).toHaveCount(0);
        });

        test(`should return a 404 for the add-to-cart route (${theme.name})`, async ({page, context}) => {
            await setupThemedCheckout(page, context, disabledConfig, theme);

            const response = await postAddToCart(page, context, {qty: '1'});
            expect(response.status()).toBe(404);
        });
    }
});
