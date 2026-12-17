<?php

declare(strict_types=1);

namespace LokiCheckout\Demo\Test\Integration\Config;

use LokiCheckout\Core\Config\XmlConfig;
use LokiCheckout\Demo\Config\Config;
use Magento\Framework\App\Config\ScopeConfigInterface;
use Magento\Framework\App\ObjectManager;
use Magento\Store\Model\ScopeInterface;
use Magento\TestFramework\Fixture\AppArea;
use Magento\TestFramework\Fixture\Config as ConfigFixture;
use PHPUnit\Framework\TestCase;

#[AppArea('frontend')]
class ConfigTest extends TestCase
{
    public function testIsDisabledByDefault(): void
    {
        $this->assertFalse(ObjectManager::getInstance()->get(Config::class)->isEnabled());
    }

    #[ConfigFixture(Config::XML_PATH_ENABLED, 1, 'store', 'default')]
    public function testIsEnabled(): void
    {
        $this->assertTrue(ObjectManager::getInstance()->get(Config::class)->isEnabled());
    }

    public function testPublicProfileIsExplicitlyDisabledByDefault(): void
    {
        $scopeConfig = ObjectManager::getInstance()->get(ScopeConfigInterface::class);
        $this->assertSame(
            '0',
            (string)$scopeConfig->getValue('loki_checkout/demo/public_profile_enabled', ScopeInterface::SCOPE_STORE)
        );
    }

    public function testLoginCredentialsAreEmptyByDefault(): void
    {
        $config = ObjectManager::getInstance()->get(Config::class);
        $this->assertSame('', $config->getLoginEmail());
        $this->assertSame('', $config->getLoginPassword());
    }

    public function testDemoSkinAndGridLayoutAreAddedToXmlConfig(): void
    {
        $xmlConfig = ObjectManager::getInstance()->get(XmlConfig::class);

        $skins = $xmlConfig->getSkins();
        $this->assertArrayHasKey('onestep_demo', $skins);
        $this->assertSame('onestep', $skins['onestep_demo']->getParent());

        $this->assertArrayHasKey('dutch_demo_grid', $xmlConfig->getGridLayouts());
    }
}
