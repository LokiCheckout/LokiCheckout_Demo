import {test, expect} from '@loki/test';
import config, {themes} from './config/config';
import {setupThemedCheckout, Switcher} from './helpers/demo-objects';

test.describe.configure({mode: 'serial'});

test.describe('LokiCheckout_Demo grid layout switcher', () => {
    for (const theme of themes) {
        test(`should list the grid layouts with the current layout selected (${theme.name})`, async ({page, context}) => {
            await setupThemedCheckout(page, context, config, theme);

            const switcher = new Switcher(page, 'grid-layout-switcher', 'loki-checkout-demo-grid-layout-switcher');
            await expect(switcher.getLocator()).toBeVisible();
            await expect(switcher.getLocator()).toHaveValue('default_grid');
            await expect(switcher.getLocator().locator('option[value="dutch_demo_grid"]')).toHaveCount(1);
        });

        test(`should switch the grid layout and remember it (${theme.name})`, async ({page, context}) => {
            await setupThemedCheckout(page, context, config, theme);

            const switcher = new Switcher(page, 'grid-layout-switcher', 'loki-checkout-demo-grid-layout-switcher');
            await switcher.select('dutch_demo_grid');

            await expect(page.getByText('Switching to dutch_demo_grid grid layout')).toBeVisible();
            await expect(switcher.getLocator()).toHaveValue('dutch_demo_grid');

            await page.reload();
            await expect(switcher.getLocator()).toHaveValue('dutch_demo_grid');
        });
    }
});
