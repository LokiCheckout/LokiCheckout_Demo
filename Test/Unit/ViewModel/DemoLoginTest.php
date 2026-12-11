<?php

declare(strict_types=1);

namespace LokiCheckout\Demo\Test\Unit\ViewModel;

use LokiCheckout\Demo\Config\Config;
use LokiCheckout\Demo\ViewModel\DemoLogin;
use PHPUnit\Framework\Attributes\TestWith;
use PHPUnit\Framework\TestCase;

final class DemoLoginTest extends TestCase
{
    #[TestWith([true, 'demo@example.com', 'secret', true])]
    #[TestWith([false, 'demo@example.com', 'secret', false])]
    #[TestWith([true, '', 'secret', false])]
    #[TestWith([true, 'demo@example.com', '', false])]
    public function testIsVisible(bool $enabled, string $email, string $password, bool $expected): void
    {
        $config = $this->createMock(Config::class);
        $config->method('isEnabled')->willReturn($enabled);
        $config->method('getLoginEmail')->willReturn($email);
        $config->method('getLoginPassword')->willReturn($password);

        $demoLogin = new DemoLogin($config);
        $this->assertSame($expected, $demoLogin->isVisible());
        $this->assertSame($email, $demoLogin->getEmail());
        $this->assertSame($password, $demoLogin->getPassword());
    }
}
