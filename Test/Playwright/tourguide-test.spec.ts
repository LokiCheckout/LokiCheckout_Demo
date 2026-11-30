import {test, expect} from '@loki/test';
import config, {themes} from './config/config';
import {setupThemedCheckout, TourGuide} from './helpers/demo-objects';

test.describe.configure({mode: 'serial'});

test.describe('LokiCheckout_Demo tourguide', () => {
    for (const theme of themes) {
        test(`should start the tour (${theme.name})`, async ({page, context}) => {
            await setupThemedCheckout(page, context, config, theme);

            const tourGuide = new TourGuide(page);
            await expect(tourGuide.startButton()).toBeVisible();
            await expect(tourGuide.dialog()).toBeHidden();

            await tourGuide.startButton().click();

            await expect(tourGuide.dialog()).toBeVisible();
            await expect(tourGuide.dialog()).toContainText('loki-checkout.steps');
        });
    }
});
