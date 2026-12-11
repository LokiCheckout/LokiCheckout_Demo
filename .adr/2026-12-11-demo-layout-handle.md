# Apply demo checkout layout changes only when the demo is enabled

- Date: 2026-12-11
- Status: Accepted

## Context
`view/frontend/layout/loki_checkout.xml` contained changes without an `ifconfig` guard: a `robots` meta tag with `INDEX,FOLLOW`, demo keywords and description meta tags, the page title "Loki Checkout", the `data-tg-tour` attributes of the tourguide and descriptions and icons of shipping methods. Installing the module altered the checkout of every shop, even with `loki_checkout/demo/enabled` disabled, and made the checkout page indexable by search engines. Head elements, actions and block arguments cannot be guarded by `ifconfig`.

## Decision
The `robots` meta tag is removed. All other ungated changes moved to the new layout handle `loki_checkout_demo` (`view/frontend/layout/loki_checkout_demo.xml`). The new class `LokiCheckout\Demo\Layout\LayoutHandler` is registered in `Loki\Components\Layout\LayoutHandlerComposite` (`etc/frontend/di.xml`) and adds this handle only when the `loki_checkout` handle is present and `loki_checkout/demo/enabled` is set. The handle is stripped in all other cases, so it can not be requested from outside.

## Consequences
- Backward compatibility: shops with the demo disabled lose the demo page title, meta tags, tour attributes and shipping method descriptions and icons. This is intended.
- Templates and layout: new handle `loki_checkout_demo`; `loki_checkout.xml` only contains blocks guarded by `ifconfig`.
- Configuration, DB schema, DI, events, API: new layout handler `LokiCheckout_Demo::layoutHandler` in `Loki\Components\Layout\LayoutHandlerComposite`.
- Behavior: the checkout no longer sends a `robots` meta tag from this module, so the store default applies.

## Upgrade notes
Customizations that depended on the demo layout changes in `loki_checkout` must reference the `loki_checkout_demo` handle instead.
