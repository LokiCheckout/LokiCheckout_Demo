import {test, expect} from '@loki/test';
import config, {themes} from './config/config';
import {setupThemedCheckout, Switcher, TourGuide} from './helpers/demo-objects';

test.describe.configure({mode: 'serial'});
test.use({viewport: {width: 390, height: 844}});

test.describe('LokiCheckout_Demo on mobile', () => {
    for (const theme of themes) {
        test(`should show the mobile switchers and hide the tour (${theme.name})`, async ({page, context}) => {
            await setupThemedCheckout(page, context, config, theme);

            await expect(new Switcher(page, 'skin-switcher').getLocator()).toHaveCount(1);
            await expect(new Switcher(page, 'grid-layout-switcher').getLocator()).toHaveCount(1);
            await expect(new TourGuide(page).startButton()).toBeHidden();
        });

        test(`should switch the skin with the mobile switcher (${theme.name})`, async ({page, context}) => {
            await setupThemedCheckout(page, context, config, theme);

            const switcher = new Switcher(page, 'skin-switcher');
            await switcher.select('onestep_demo');

            await expect(page.locator('.loki-checkout.skin-onestep_demo')).toHaveCount(1);
            await expect(switcher.getLocator()).toHaveValue('onestep_demo');
        });
    }
});
