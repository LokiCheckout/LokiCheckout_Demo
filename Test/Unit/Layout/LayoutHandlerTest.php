<?php

declare(strict_types=1);

namespace LokiCheckout\Demo\Test\Unit\Layout;

use LokiCheckout\Demo\Config\Config;
use LokiCheckout\Demo\Layout\LayoutHandler;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class LayoutHandlerTest extends TestCase
{
    #[DataProvider('getHandles')]
    public function testGet(bool $enabled, array $handles, array $expectedHandles): void
    {
        $config = $this->createMock(Config::class);
        $config->method('isEnabled')->willReturn($enabled);

        $this->assertSame($expectedHandles, (new LayoutHandler($config))->get($handles));
    }

    public static function getHandles(): array
    {
        return [
            'enabled checkout' => [true, ['default', 'loki_checkout'], ['default', 'loki_checkout', 'loki_checkout_demo']],
            'disabled checkout' => [false, ['default', 'loki_checkout'], ['default', 'loki_checkout']],
            'enabled other page' => [true, ['default', 'cms_index_index'], ['default', 'cms_index_index']],
            'demo handle stripped when disabled' => [
                false,
                ['loki_checkout', 'loki_checkout_demo'],
                ['loki_checkout'],
            ],
            'demo handle stripped on other page' => [true, ['default', 'loki_checkout_demo'], ['default']],
            'demo handle not duplicated' => [
                true,
                ['loki_checkout', 'loki_checkout_demo'],
                ['loki_checkout', 'loki_checkout_demo'],
            ],
        ];
    }
}
