import {test, expect} from '@loki/test';
import config, {themes} from './config/config';
import {setupThemedCheckout, Switcher} from './helpers/demo-objects';

test.describe.configure({mode: 'serial'});

test.describe('LokiCheckout_Demo skin switcher', () => {
    for (const theme of themes) {
        test(`should list the skins with the current skin selected (${theme.name})`, async ({page, context}) => {
            await setupThemedCheckout(page, context, config, theme);

            const switcher = new Switcher(page, 'skin-switcher', 'loki-checkout-demo-skin-switcher');
            await expect(switcher.getLocator()).toBeVisible();
            await expect(switcher.getLocator()).toHaveValue('onestep');
            await expect(switcher.getLocator().locator('option[value="onestep_demo"]')).toHaveCount(1);
        });

        test(`should switch the skin and remember it (${theme.name})`, async ({page, context}) => {
            await setupThemedCheckout(page, context, config, theme);

            const switcher = new Switcher(page, 'skin-switcher', 'loki-checkout-demo-skin-switcher');
            await switcher.select('onestep_demo');

            await expect(page.getByText('Switching to onestep_demo skin')).toBeVisible();
            await expect(page.locator('.loki-checkout.skin-onestep_demo')).toHaveCount(1);
            await expect(switcher.getLocator()).toHaveValue('onestep_demo');

            await page.reload();
            await expect(page.locator('.loki-checkout.skin-onestep_demo')).toHaveCount(1);
            await expect(switcher.getLocator()).toHaveValue('onestep_demo');
        });
    }
});
