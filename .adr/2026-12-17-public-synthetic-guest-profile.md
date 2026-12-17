# Offer a separate synthetic profile to demo checkout guests

- Date: 2026-12-17
- Status: Accepted

## Context
Public demo visitors need sample checkout details they can try without enabling the developer profiles. Developer profiles can replace quote values unrelated to a visitor's contact details and must remain behind their existing gate.

## Decision
Add a default-off, store-scoped switch, `loki_checkout/demo/public_profile_enabled`. The selector is rendered only for guests under the existing `loki_checkout_demo` layout handle, which requires the general demo setting. `view/frontend/web/js/public-profile.js` applies one fixed synthetic identity when a guest explicitly asks for it. It fills only visible, editable, empty guest email and shipping name inputs, and uses the existing checkout field events and validation.

This leaves the existing DevProfiles gate in place, does not use its profile catalog or manager, and introduces no route or privileged quote write. A complete address or delivery profile would change more checkout state than is needed to demonstrate field entry.

## Consequences
- With either setting off, or for signed-in shoppers, the selector is absent.
- Users retain any details they have already entered. The action does not fill physical delivery details, change methods or currency, or place an order.
- Theme overrides that replace the customer block or the standard checkout fields must render the child blocks and preserve the field IDs and events to support the selector.
