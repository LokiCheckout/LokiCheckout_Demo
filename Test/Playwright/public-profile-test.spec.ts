import {Field} from '@loki-checkout/checkout-objects';
import {expect, test} from '@loki/test';
import merge from '@loki/util/merge';
import config, {themes} from './config/config';
import {setupThemedCheckout} from './helpers/demo-objects';

const profilePath = 'loki_checkout/demo/public_profile_enabled';
const guestConfig = merge(config, {
    profile: false,
    config: {
        'loki_checkout/dev_profiles/enabled': 0,
        'loki_checkout/dev_profiles/enabled_in_developer_mode': 0,
    },
});
const optedInConfig = merge(guestConfig, {config: {[profilePath]: 1}});
const syntheticEmail = 'synthetic-shopper@example.com';

test.describe.configure({mode: 'serial'});

test.describe('LokiCheckout_Demo public profile', () => {
    for (const theme of themes) {
        test(`is hidden without opt-in (${theme.name})`, async ({page, context}) => {
            await setupThemedCheckout(page, context, guestConfig, theme);

            await expect(new Field(page, 'customer.email').getLocator()).toBeVisible();
            await expect(page.locator('[data-demo-public-profile]')).toHaveCount(0);
        });

        test(`is hidden when demo features are disabled (${theme.name})`, async ({page, context}) => {
            const demoOffConfig = merge(optedInConfig, {config: {'loki_checkout/demo/enabled': 0}});
            await setupThemedCheckout(page, context, demoOffConfig, theme);

            await expect(new Field(page, 'customer.email').getLocator()).toBeVisible();
            await expect(page.locator('[data-demo-public-profile]')).toHaveCount(0);
        });

        test(`is hidden for a signed-in shopper (${theme.name})`, async ({page, context}) => {
            const signedInConfig = merge(optedInConfig, {
                customer: {login: true, email: 'signed-in-demo-fixture@example.com'},
            });
            await setupThemedCheckout(page, context, signedInConfig, theme);

            await expect(new Field(page, 'customer.email').getLocator()).toHaveCount(0);
            await expect(page.locator('[data-demo-public-profile]')).toHaveCount(0);
        });

        test(`fills blank guest fields without using developer profiles (${theme.name})`, async ({page, context}) => {
            await setupThemedCheckout(page, context, optedInConfig, theme);
            const email = new Field(page, 'customer.email');
            const firstName = new Field(page, 'shipping.firstname');
            const lastName = new Field(page, 'shipping.lastname');
            const postcode = new Field(page, 'shipping.postcode').getLocator();
            const initialPostcode = await postcode.inputValue();
            const firstNameSaved = page.waitForResponse(response => response.ok()
                && response.request().postData()?.includes('"Keep This"') === true);
            await firstName.getLocator().fill('Keep This');
            await firstName.getLocator().blur();
            await firstNameSaved;

            await expect(page.locator('select[name="profile_switcher"]')).toHaveCount(0);
            await expect(email.getLocator()).toHaveValue('');
            await expect(lastName.getLocator()).toHaveValue('');

            const selector = page.getByRole('combobox', {name: 'Demo profile'});
            const apply = page.getByRole('button', {name: 'Apply demo profile'});
            await expect(selector).toBeVisible();
            await selector.selectOption({label: 'Synthetic shopper'});
            await expect(email.getLocator()).toHaveValue('');
            await Promise.all([
                page.waitForResponse(response => response.ok()
                    && response.request().postData()?.includes(`"${syntheticEmail}"`) === true),
                page.waitForResponse(response => response.ok()
                    && response.request().postData()?.includes('"Shopper"') === true),
                apply.click(),
            ]);

            await expect(email.getLocator()).toHaveValue(syntheticEmail);
            await expect(firstName.getLocator()).toHaveValue('Keep This');
            await expect(lastName.getLocator()).toHaveValue('Shopper');
            await expect(postcode).toHaveValue(initialPostcode);
            await expect(page).toHaveURL(/\/checkout\/?(#.*)?$/);

            await page.reload();
            await expect(email.getLocator()).toHaveValue(syntheticEmail);
            await expect(firstName.getLocator()).toHaveValue('Keep This');
            await expect(lastName.getLocator()).toHaveValue('Shopper');
        });
    }
});
