(() => {
    'use strict';

    const emailId = 'loki-checkout-customer-customer-email-field';
    const profile = {
        [emailId]: 'synthetic-shopper@example.com',
        'loki-checkout-shipping-address-firstname-field': 'Synthetic',
        'loki-checkout-shipping-address-lastname-field': 'Shopper',
    };

    function isVisibleField(field) {
        return field instanceof HTMLInputElement
            && field.getClientRects().length > 0
            && getComputedStyle(field).visibility === 'visible';
    }

    document.addEventListener('click', (event) => {
        if (!(event.target instanceof Element)) {
            return;
        }

        const button = event.target.closest('[data-apply-demo-profile]');
        const controls = button?.closest('[data-demo-public-profile]');
        if (controls?.querySelector('select')?.value !== 'synthetic-shopper') {
            return;
        }

        const status = controls.querySelector('[data-demo-profile-status]');
        let filled = false;
        if (isVisibleField(document.getElementById(emailId))) {
            for (const [id, value] of Object.entries(profile)) {
                const field = document.getElementById(id);
                if (!isVisibleField(field) || field.matches(':disabled') || field.readOnly || field.value.trim()) {
                    continue;
                }

                field.value = value;
                field.dispatchEvent(new Event('input', {bubbles: true}));
                field.dispatchEvent(new Event('change', {bubbles: true}));
                filled = true;
            }
        }
        status.textContent = filled ? status.dataset.filledMessage : status.dataset.unchangedMessage;
    });
})();
