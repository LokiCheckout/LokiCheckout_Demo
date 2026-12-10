import {setupCheckout} from '@loki/setup-checkout';
import {expect, test} from '@loki/test';
import type {BrowserContext, Locator, Page} from '@playwright/test';
import {Theme, withTheme} from '../config/config';

const themeErrors: Record<string, string[]> = {};

async function configure(page: Page, config: any): Promise<any> {
    const token = encodeURIComponent(process.env.TEST_TOKEN ?? '');
    const response = await page.request.post('/loki_functional_tests/index/configure?token=' + token, {
        form: {config: JSON.stringify(config)},
    });

    return response.json();
}

async function getThemeErrors(page: Page, config: any, theme: Theme): Promise<string[]> {
    if (themeErrors[theme.theme] !== undefined) {
        return themeErrors[theme.theme];
    }

    const data = await configure(page, withTheme(config, theme));
    themeErrors[theme.theme] = data.result?.theme?.errors ?? [];

    return themeErrors[theme.theme];
}

async function skipMissingTheme(page: Page, config: any, theme: Theme) {
    const errors = await getThemeErrors(page, config, theme);
    test.skip(errors.includes(`Theme "${theme.theme}" not found`), `Theme "${theme.theme}" is not installed`);
    expect(errors, `Errors while switching to theme "${theme.theme}"`).toEqual([]);
}

export async function expectTheme(page: Page, theme: Theme) {
    const isHyva = await page.evaluate(() => typeof (window as any).hyva !== 'undefined');
    expect(isHyva, `Theme "${theme.theme}" should be active`).toBe(theme.theme.startsWith('Hyva/'));
}

export async function setupThemedCheckout(page: Page, context: BrowserContext, config: any, theme: Theme) {
    await skipMissingTheme(page, config, theme);
    await setupCheckout(page as any, context, withTheme(config, theme));
    await expectTheme(page, theme);
}

export async function configureTheme(page: Page, config: any, theme: Theme) {
    await skipMissingTheme(page, config, theme);
    const data = await configure(page, withTheme(config, theme));
    expect(data.error ?? null, 'Configure error').toBeNull();
}

export async function postAddToCart(page: Page, context: BrowserContext, params: Record<string, string> = {}) {
    const cookies = await context.cookies();
    const formKey = cookies.find(cookie => cookie.name === 'form_key')?.value ?? '';

    return page.request.post('/loki_checkout_demo/index/addtocart', {
        form: {...params, form_key: formKey},
        maxRedirects: 0,
    });
}

export class Switcher {
    page: Page;
    name: string;
    testId?: string;

    constructor(page: Page, name: 'skin-switcher' | 'grid-layout-switcher', testId?: string) {
        this.page = page;
        this.name = name;
        this.testId = testId;
    }

    getLocator(): Locator {
        if (this.testId) {
            return this.page.getByTestId(this.testId).locator(`select[name="${this.name}"]`);
        }

        return this.page.locator(`select[name="${this.name}"]`).filter({visible: true});
    }

    getAllLocator(): Locator {
        return this.page.locator(`select[name="${this.name}"]`);
    }

    async select(value: string) {
        await expect(this.getLocator()).toBeVisible();
        await Promise.all([
            this.page.waitForEvent('load'),
            this.getLocator().selectOption(value),
        ]);
        await expect(this.page).toHaveURL(/\/checkout\/?(#.*)?$/);
    }
}

export class TourGuide {
    page: Page;

    constructor(page: Page) {
        this.page = page;
    }

    startButton(): Locator {
        return this.page.locator('#tourguide-start');
    }

    dialog(): Locator {
        return this.page.locator('.tg-dialog');
    }
}
