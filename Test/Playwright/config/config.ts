import coreConfig from '@loki/config';
import merge from '@loki/util/merge';

export type Theme = {
    name: string;
    theme: string;
};

export const themes: Theme[] = [
    {name: 'Luma', theme: 'Magento/luma'},
    {name: 'Hyvä', theme: 'Hyva/default-csp'},
];

export const withTheme = (config: any, theme: Theme) => merge(config, {theme: theme.theme});

const config = merge(coreConfig, {
    modules: [
        'LokiCheckout_Demo',
    ],
    config: {
        'loki_checkout/demo/enabled': 1,
        'loki_checkout/general/theme': 'onestep',
        'loki_checkout/general/grid_layout': 'default_grid',
    }
});

export const disabledConfig = merge(config, {
    config: {
        'loki_checkout/demo/enabled': 0,
    }
});

export default config;
