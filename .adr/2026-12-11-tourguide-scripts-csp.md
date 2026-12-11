# Render the tourguide scripts as CSP-trusted script templates

- Date: 2026-12-11
- Status: Accepted

## Context
The tourguide added three inline scripts to the checkout: one in `tourguide-start.phtml` (the click listener of the start button) and one each in `hyva/tourguide-js.phtml` and `luma/tourguide-js.phtml` (initializing the tour). `LokiCheckout\Core\Plugin\AddCspInlineScriptsPlugin` only adds a CSP nonce or hash to blocks whose name starts with `loki` and whose template lives in `<Module>::script/`. None of these scripts qualified, so a strict Content Security Policy either blocked the tour or forced the shop to allow `unsafe-inline` on the checkout page.

## Decision
The initialization scripts moved to `view/frontend/templates/script/tourguide-hyva.phtml` and `view/frontend/templates/script/tourguide-luma.phtml`, rendered by the existing block `loki-checkout-demo.tourguide-js`, so the Core plugin adds a nonce or hash. The click listener of the start button is now bound by these scripts, and `tourguide-start.phtml` no longer contains a script. The tour client is always stored in `window.tg`.

## Consequences
- Backward compatibility: theme overrides of the removed templates are no longer used.
- Templates and layout:
  - `view/frontend/templates/hyva/tourguide-js.phtml` moved to `view/frontend/templates/script/tourguide-hyva.phtml`
  - `view/frontend/templates/luma/tourguide-js.phtml` moved to `view/frontend/templates/script/tourguide-luma.phtml`
  - `view/frontend/templates/tourguide-start.phtml` no longer contains an inline script; its button got `type="button"`
  - `hyva_loki_checkout.xml` and `luma_loki_checkout.xml` reference the new templates
- Behavior: the tourguide works under a strict CSP without `unsafe-inline`.

## Upgrade notes
Move theme overrides of `LokiCheckout_Demo::hyva/tourguide-js.phtml` and `LokiCheckout_Demo::luma/tourguide-js.phtml` to the new `script/` paths. Overrides of `tourguide-start.phtml` must not add an inline script anymore; the button with ID `tourguide-start` is bound automatically.
