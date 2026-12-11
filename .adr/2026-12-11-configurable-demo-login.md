# Make the demo login credentials configurable

- Date: 2026-12-11
- Status: Accepted

## Context
`view/frontend/templates/hyva/demo-login.phtml` displayed hard-coded credentials of the sample data customer on the customer login page and the checkout login form whenever `loki_checkout/demo/enabled` was set. On a shop where that customer exists with that password, enabling the demo features gave every visitor access to a real customer account.

## Decision
The credentials are read from the new settings `loki_checkout/demo/login_email` and `loki_checkout/demo/login_password`, which are empty by default. The new view model `LokiCheckout\Demo\ViewModel\DemoLogin` (passed as the `view_model` block argument in `hyva_default.xml`) only shows the notice when the demo is enabled and both values are filled in. The tooltip of the settings warns to only use a throwaway customer account.

## Consequences
- Backward compatibility: demo sites no longer show the demo login notice until both settings are configured.
- Templates and layout: `hyva/demo-login.phtml` reads the credentials from the `view_model` block argument and renders nothing without it; the blocks `demo_notice` and `loki-checkout.login.form.after.demo-login-notice` received this argument.
- Configuration, DB schema, DI, events, API: new settings `loki_checkout/demo/login_email` and `loki_checkout/demo/login_password`; new methods `LokiCheckout\Demo\Config\Config::getLoginEmail()` and `getLoginPassword()`.

## Upgrade notes
Configure the email and password of a throwaway demo customer in the new settings to show the demo login notice again. Theme overrides of `hyva/demo-login.phtml` should use the `view_model` block argument instead of hard-coded credentials.
