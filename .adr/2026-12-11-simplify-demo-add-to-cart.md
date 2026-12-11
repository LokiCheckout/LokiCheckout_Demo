# Simplify the product selection and success message of the demo add-to-cart

- Date: 2026-12-11
- Status: Accepted

## Context
`LokiCheckout\Demo\Util\ProductFromConfig::execute(array $config)` supported loading a product by `sku` or `id`, but its only caller `LokiCheckout\Demo\Service\AddToCartManager` always passed an empty array. The unused branches added code that needed its own checks for status, visibility, website and salability. Additionally, `AddToCartManager` escaped the product name before adding the success message, while the default message renderer of Magento already escapes the message, so names with special characters were shown double-escaped.

## Decision
`ProductFromConfig::execute()` no longer accepts an argument and always returns the first enabled, visible and salable product of the current website. The `sku` and `id` branches and their checks are removed. `AddToCartManager` passes the raw product name to the success message, like the core add-to-cart controller does, and leaves escaping to the message renderer.

## Consequences
- Backward compatibility: breaking for code calling `ProductFromConfig::execute()` with a `sku` or `id`.
- Changed method signatures:
  - `LokiCheckout\Demo\Util\ProductFromConfig::execute(array $config): ProductInterface` → `execute(): ProductInterface`
  - `LokiCheckout\Demo\Util\ProductFromConfig::__construct()` no longer receives a `ProductRepositoryInterface`
  - `LokiCheckout\Demo\Service\AddToCartManager::__construct()` no longer receives an `Escaper`
- Behavior: product names in the success message are escaped once.

## Upgrade notes
Code calling `ProductFromConfig::execute()` with an argument must drop it. Classes extending `ProductFromConfig` or `AddToCartManager` must update their constructor arguments.
