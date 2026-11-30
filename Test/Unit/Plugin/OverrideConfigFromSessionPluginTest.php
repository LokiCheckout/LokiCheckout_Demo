<?php

declare(strict_types=1);

namespace LokiCheckout\Demo\Test\Unit\Plugin;

use LokiCheckout\Core\Config\Config;
use LokiCheckout\Core\Config\XmlConfig;
use LokiCheckout\Core\Config\XmlConfig\Value\GridLayout;
use LokiCheckout\Core\Config\XmlConfig\Value\Skin;
use LokiCheckout\Demo\Config\Config as DemoConfig;
use LokiCheckout\Demo\Plugin\OverrideConfigFromSessionPlugin;
use Magento\Checkout\Model\Session as CheckoutSession;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class OverrideConfigFromSessionPluginTest extends TestCase
{
    #[DataProvider('getScenarios')]
    public function testAfterGetSkin(bool $enabled, ?string $sessionValue, string $expected): void
    {
        $plugin = $this->getPlugin($enabled, ['getCurrentSkin' => $sessionValue]);
        $this->assertSame($expected, $plugin->afterGetSkin($this->createMock(Config::class), 'original'));
    }

    #[DataProvider('getScenarios')]
    public function testAfterGetGridLayoutName(bool $enabled, ?string $sessionValue, string $expected): void
    {
        $plugin = $this->getPlugin($enabled, ['getCurrentGridLayout' => $sessionValue]);
        $this->assertSame($expected, $plugin->afterGetGridLayoutName($this->createMock(Config::class), 'original'));
    }

    public static function getScenarios(): array
    {
        return [
            'disabled' => [false, 'known', 'original'],
            'enabled with known session value' => [true, 'known', 'known'],
            'enabled with unknown session value' => [true, 'unknown', 'original'],
            'enabled with empty session value' => [true, '', 'original'],
            'enabled without session value' => [true, null, 'original'],
        ];
    }

    private function getPlugin(bool $enabled, array $sessionValues): OverrideConfigFromSessionPlugin
    {
        $checkoutSession = $this->createMock(CheckoutSession::class);
        $checkoutSession->method('__call')->willReturnCallback(
            fn (string $method) => $sessionValues[$method] ?? null
        );

        $xmlConfig = $this->createMock(XmlConfig::class);
        $xmlConfig->method('getSkins')->willReturn(['known' => $this->createMock(Skin::class)]);
        $xmlConfig->method('getGridLayouts')->willReturn(['known' => $this->createMock(GridLayout::class)]);

        $demoConfig = $this->createMock(DemoConfig::class);
        $demoConfig->method('isEnabled')->willReturn($enabled);

        return new OverrideConfigFromSessionPlugin($checkoutSession, $xmlConfig, $demoConfig);
    }
}
