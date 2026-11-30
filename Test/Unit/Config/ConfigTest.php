<?php

declare(strict_types=1);

namespace LokiCheckout\Demo\Test\Unit\Config;

use LokiCheckout\Demo\Config\Config;
use Magento\Framework\App\Config\ScopeConfigInterface;
use Magento\Store\Model\ScopeInterface;
use PHPUnit\Framework\Attributes\TestWith;
use PHPUnit\Framework\TestCase;

final class ConfigTest extends TestCase
{
    #[TestWith([true])]
    #[TestWith([false])]
    public function testIsEnabled(bool $flag): void
    {
        $scopeConfig = $this->createMock(ScopeConfigInterface::class);
        $scopeConfig->expects($this->once())
            ->method('isSetFlag')
            ->with('loki_checkout/demo/enabled', ScopeInterface::SCOPE_STORE)
            ->willReturn($flag);

        $this->assertSame($flag, (new Config($scopeConfig))->isEnabled());
    }
}
