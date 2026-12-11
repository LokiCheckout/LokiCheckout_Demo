# Respect the DevProfiles setting in the demo add-to-cart route

- Date: 2026-12-11
- Status: Accepted

## Context
The demo add-to-cart route (`loki_checkout_demo/index/addtocart`) accepts a `profile` parameter and passes it to `LokiCheckout\DevProfiles\Service\ProfileManager::switch()`. That overwrites the shipping and billing address, the shipping method, the guest email and the currency of the quote. The DevProfiles module guards this behavior with its own setting `loki_checkout/dev_profiles/enabled`, which must never be enabled in production. Enabling the demo features silently bypassed that guard.

## Decision
`LokiCheckout\Demo\Service\AddToCartManager` now receives `LokiCheckout\DevProfiles\Config\Config` and only switches the profile when `isEnabled()` returns true (the setting is enabled, or the shop runs in developer mode). Otherwise the `profile` parameter is ignored silently.

## Consequences
- Backward compatibility: demo sites that relied on `profile=...` in production mode must now also enable `loki_checkout/dev_profiles/enabled`.
- Changed method signatures: `AddToCartManager::__construct()` gets an additional argument `DevProfilesConfig $devProfilesConfig`.
- Behavior: without DevProfiles enabled, the product is still added to the cart, but no profile data is applied.

## Upgrade notes
Enable `loki_checkout/dev_profiles/enabled` on a demo site that needs profile switching through the add-to-cart route. Classes extending `AddToCartManager` need to pass the new constructor argument.
