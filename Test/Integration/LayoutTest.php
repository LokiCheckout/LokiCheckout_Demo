<?php

declare(strict_types=1);

namespace LokiCheckout\Demo\Test\Integration;

use Magento\Framework\App\ObjectManager;
use Magento\Framework\View\LayoutFactory;
use Magento\TestFramework\Fixture\AppArea;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * Only the merged layout XML is checked. Rendering is covered by the Playwright tests.
 */
#[AppArea('frontend')]
class LayoutTest extends TestCase
{
    #[DataProvider('getDemoBlocks')]
    public function testDemoBlocksAreAddedWithIfconfig(string $handle, string $blockName, string $template): void
    {
        $layout = ObjectManager::getInstance()->get(LayoutFactory::class)->create();
        $update = $layout->getUpdate();
        $update->load([$handle]);

        $blocks = $update->asSimplexml()->xpath('//block[@name="' . $blockName . '"]');
        $this->assertNotEmpty($blocks, 'No block "' . $blockName . '" in handle "' . $handle . '"');

        $block = $blocks[0];
        $this->assertSame($template, (string)$block['template']);
        $this->assertSame('loki_checkout/demo/enabled', (string)$block['ifconfig']);
    }

    public static function getDemoBlocks(): array
    {
        return [
            ['loki_checkout', 'loki-checkout-demo.skin-switcher-mobile', 'LokiCheckout_Demo::skin-switcher.phtml'],
            [
                'loki_checkout',
                'loki-checkout-demo.grid-layout-switcher-mobile',
                'LokiCheckout_Demo::grid-layout-switcher.phtml',
            ],
            ['loki_checkout', 'loki-checkout-demo.tourguide-css', 'LokiCheckout_Demo::tourguide-css.phtml'],
            ['luma_loki_checkout', 'loki-checkout-demo.skin-switcher', 'LokiCheckout_Demo::skin-switcher.phtml'],
            [
                'luma_loki_checkout',
                'loki-checkout-demo.grid-layout-switcher',
                'LokiCheckout_Demo::grid-layout-switcher.phtml',
            ],
            ['luma_loki_checkout', 'loki-checkout-demo.tourguide-start', 'LokiCheckout_Demo::tourguide-start.phtml'],
            ['luma_loki_checkout', 'loki-checkout-demo.tourguide-js', 'LokiCheckout_Demo::script/tourguide-luma.phtml'],
            ['hyva_loki_checkout', 'loki-checkout-demo.skin-switcher', 'LokiCheckout_Demo::skin-switcher.phtml'],
            [
                'hyva_loki_checkout',
                'loki-checkout-demo.grid-layout-switcher',
                'LokiCheckout_Demo::grid-layout-switcher.phtml',
            ],
            ['hyva_loki_checkout', 'loki-checkout-demo.tourguide-start', 'LokiCheckout_Demo::tourguide-start.phtml'],
            ['hyva_loki_checkout', 'loki-checkout-demo.tourguide-js', 'LokiCheckout_Demo::script/tourguide-hyva.phtml'],
            ['hyva_default', 'demo_notice', 'LokiCheckout_Demo::hyva/demo-login.phtml'],
            [
                'hyva_default',
                'loki-checkout.login.form.after.demo-login-notice',
                'LokiCheckout_Demo::hyva/demo-login.phtml',
            ],
            ['cms_index_index', 'loki-demo.banner', 'LokiCheckout_Demo::homepage.phtml'],
        ];
    }
}
