<?php

declare(strict_types=1);

namespace LokiCheckout\Demo\Test\Integration\Plugin;

use LokiCheckout\Core\Config\Config as CoreConfig;
use LokiCheckout\Demo\Plugin\OverrideConfigFromSessionPlugin;
use Magento\Checkout\Model\Session as CheckoutSession;
use Magento\Framework\App\ObjectManager;
use Magento\TestFramework\Fixture\AppArea;
use Magento\TestFramework\Fixture\Config as ConfigFixture;
use PHPUnit\Framework\TestCase;
use Yireo\IntegrationTestHelper\Test\Integration\Traits\AssertInterceptorPluginIsRegistered;

#[AppArea('frontend')]
class OverrideConfigFromSessionPluginTest extends TestCase
{
    use AssertInterceptorPluginIsRegistered;

    protected function tearDown(): void
    {
        $checkoutSession = ObjectManager::getInstance()->get(CheckoutSession::class);
        $checkoutSession->unsCurrentSkin();
        $checkoutSession->unsCurrentGridLayout();
    }

    public function testPluginRegistration(): void
    {
        $this->assertInterceptorPluginIsRegistered(
            CoreConfig::class,
            OverrideConfigFromSessionPlugin::class,
            'LokiCheckout_Demo::overrideConfigFromSessionPlugin'
        );
    }

    #[ConfigFixture('loki_checkout/demo/enabled', 0, 'store', 'default')]
    public function testSessionIsIgnoredWhenDisabled(): void
    {
        $this->setSessionValues('onestep_demo', 'dutch_demo_grid');

        $coreConfig = ObjectManager::getInstance()->get(CoreConfig::class);
        $this->assertSame('default', $coreConfig->getSkin());
        $this->assertSame('default_grid', $coreConfig->getGridLayoutName());
    }

    #[ConfigFixture('loki_checkout/demo/enabled', 1, 'store', 'default')]
    public function testSessionOverridesConfigWhenEnabled(): void
    {
        $this->setSessionValues('onestep_demo', 'dutch_demo_grid');

        $coreConfig = ObjectManager::getInstance()->get(CoreConfig::class);
        $this->assertSame('onestep_demo', $coreConfig->getSkin());
        $this->assertSame('dutch_demo_grid', $coreConfig->getGridLayoutName());
    }

    #[ConfigFixture('loki_checkout/demo/enabled', 1, 'store', 'default')]
    public function testUnknownSessionValuesAreIgnored(): void
    {
        $this->setSessionValues('unknown_skin', 'unknown_grid');

        $coreConfig = ObjectManager::getInstance()->get(CoreConfig::class);
        $this->assertSame('default', $coreConfig->getSkin());
        $this->assertSame('default_grid', $coreConfig->getGridLayoutName());
    }

    private function setSessionValues(string $skin, string $gridLayout): void
    {
        $checkoutSession = ObjectManager::getInstance()->get(CheckoutSession::class);
        $checkoutSession->setCurrentSkin($skin);
        $checkoutSession->setCurrentGridLayout($gridLayout);
    }
}
