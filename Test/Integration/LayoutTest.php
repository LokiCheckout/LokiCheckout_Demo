<?php

declare(strict_types=1);

namespace LokiCheckout\Demo\Test\Integration;

use Loki\Components\Layout\LayoutHandlerComposite;
use LokiCheckout\Demo\Layout\LayoutHandler;
use Magento\Framework\App\ObjectManager;
use Magento\Framework\ObjectManager\ConfigInterface as ObjectManagerConfig;
use Magento\Framework\View\LayoutFactory;
use Magento\TestFramework\Fixture\AppArea;
use Magento\TestFramework\Fixture\Config;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\TestWith;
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

    public function testCheckoutHandleContainsNoUngatedDemoChanges(): void
    {
        $xml = $this->getHandleXml('loki_checkout');

        $this->assertStringNotContainsString('robots', $xml);
        $this->assertStringNotContainsString('data-tg-tour', $xml);
        $this->assertStringNotContainsString('setPageTitle', $xml);
        $this->assertStringNotContainsString('LokiCheckout_Demo::images/truck.svg', $xml);
    }

    public function testDemoHandleContainsTourAndTitle(): void
    {
        $xml = $this->getHandleXml('loki_checkout_demo');

        $this->assertStringContainsString('data-tg-tour', $xml);
        $this->assertStringContainsString('Loki Checkout', $xml);
        $this->assertStringNotContainsString('robots', $xml);
    }

    #[TestWith(['loki-checkout.customer', 'loki-checkout-demo.public-profile', 'public-profile.phtml'])]
    #[TestWith(['loki.script', 'loki-checkout-demo.public-profile-script', 'script/public-profile.phtml'])]
    public function testPublicProfileBlocksRequireTheDemoHandleAndOptIn(
        string $parent,
        string $name,
        string $template
    ): void {
        $this->assertStringNotContainsString($name, $this->getHandleXml('loki_checkout'));

        $layout = ObjectManager::getInstance()->get(LayoutFactory::class)->create();
        $update = $layout->getUpdate();
        $update->load(['loki_checkout_demo']);
        $blocks = $update->asSimplexml()->xpath('//referenceBlock[@name="' . $parent . '"]/block[@name="' . $name . '"]');
        $this->assertCount(1, $blocks);
        $this->assertSame('loki_checkout/demo/public_profile_enabled', (string)$blocks[0]['ifconfig']);
        $this->assertSame('LokiCheckout_Demo::' . $template, (string)$blocks[0]['template']);
    }

    public function testLayoutHandlerIsRegistered(): void
    {
        $arguments = ObjectManager::getInstance()->get(ObjectManagerConfig::class)
            ->getArguments(LayoutHandlerComposite::class);

        $this->assertSame(
            LayoutHandler::class,
            $arguments['layoutHandlers']['LokiCheckout_Demo::layoutHandler']['instance'] ?? null
        );
    }

    #[Config('loki_checkout/demo/enabled', 1, 'store', 'default')]
    public function testDemoHandleIsAddedWhenEnabled(): void
    {
        $handles = ObjectManager::getInstance()->get(LayoutHandler::class)->get(['default', 'loki_checkout']);

        $this->assertContains('loki_checkout_demo', $handles);
    }

    #[Config('loki_checkout/demo/enabled', 0, 'store', 'default')]
    public function testDemoHandleIsNotAddedWhenDisabled(): void
    {
        $handles = ObjectManager::getInstance()->get(LayoutHandler::class)->get(['default', 'loki_checkout']);

        $this->assertNotContains('loki_checkout_demo', $handles);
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

    private function getHandleXml(string $handle): string
    {
        $layout = ObjectManager::getInstance()->get(LayoutFactory::class)->create();
        $update = $layout->getUpdate();
        $update->load([$handle]);

        return (string)$update->asString();
    }
}
