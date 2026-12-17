# LokiCheckout_Demo

<!-- badges.specs.start -->
<div class="github-specs-badges">

![Magento version](https://img.shields.io/badge/Magento-2.4.6%20%7C%202.4.9-orange)
![PHP version](https://img.shields.io/badge/PHP-8.2%E2%80%938.5-777BB4)
![License](https://img.shields.io/badge/License-OSL--3.0-blue)
![Latest Version](https://img.shields.io/packagist/v/loki-checkout/magento2-demo)

</div>
<!-- badges.specs.end -->


**This is an internal package used for creating a demo site for the LokiCheckout. It includes a demo tour, a selector for picking a theme and other dependencies. Do not use this in production (unless you are running a demo site).**

## Installation
Install this package via composer:
```bash
composer require loki-checkout/magento2-demo
```

Next, enable this module:
```bash
bin/magento module:enable LokiCheckout_Demo
```

All demo features are disabled by default. Enable them on a demo site only:
```bash
bin/magento config:set loki_checkout/demo/enabled 1
```

The demo features include a route (`loki_checkout_demo/index/addtocart`) that adds a product to the cart of any visitor. It is meant for demo sites only and is not rate-limited.

On a demo store view, opt in to the public checkout profile with `loki_checkout/demo/public_profile_enabled`. It is off by default and requires the general demo setting. Signed-out shoppers can explicitly apply the synthetic profile to empty, visible email and shipping name fields. Keep developer profiles off; this feature does not use them, provide delivery details or place orders.

## Third-party code
The tourguide script `view/frontend/web/js/tour.js` is the unmodified `dist/tour.js` of [@sjmc11/tourguidejs](https://github.com/sjmc11/tourguide-js) version 0.0.18 (MIT license, see `view/frontend/web/js/tour.js.LICENSE`). The tour renders step content as HTML, so only add tour content (`data-tg-tour` attributes) via layout XML, never from user input.



## Current status

<!-- badges.test.start -->
<div class="github-pipeline-badges">

![Static Tests](https://img.shields.io/github/actions/workflow/status/LokiCheckout/LokiCheckout_Demo/static-tests.yml?label=static-tests)
![Unit Tests](https://img.shields.io/github/actions/workflow/status/LokiCheckout/LokiCheckout_Demo/unit-tests.yml?label=unit-tests)
![Integration Tests](https://img.shields.io/github/actions/workflow/status/LokiCheckout/LokiCheckout_Demo/integration-tests.yml?label=integration-tests)
![Playwright](https://img.shields.io/github/actions/workflow/status/LokiCheckout/LokiCheckout_Demo/playwright.yml?label=playwright)
![DI Compilation](https://img.shields.io/github/actions/workflow/status/LokiCheckout/LokiCheckout_Demo/compile.yml?label=compile)

</div>
<!-- badges.test.end -->
