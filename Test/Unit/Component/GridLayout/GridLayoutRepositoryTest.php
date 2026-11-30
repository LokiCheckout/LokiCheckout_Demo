<?php

declare(strict_types=1);

namespace LokiCheckout\Demo\Test\Unit\Component\GridLayout;

use Loki\Components\Component\ComponentInterface;
use Loki\Components\Exception\RedirectException;
use Loki\Components\Test\Unit\Mock\ComponentContextMock;
use LokiCheckout\Core\Config\Config;
use LokiCheckout\Core\Config\XmlConfig;
use LokiCheckout\Core\Config\XmlConfig\Value\GridLayout;
use LokiCheckout\Demo\Component\GridLayout\GridLayoutRepository;
use Magento\Checkout\Model\Session;
use Magento\Framework\Message\ManagerInterface;
use Magento\Framework\UrlFactory;
use Magento\Framework\UrlInterface;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class GridLayoutRepositoryTest extends TestCase
{
    use ComponentContextMock;

    public function testGetValueReturnsGridLayoutFromConfig(): void
    {
        $component = $this->createMock(ComponentInterface::class);
        $component->expects($this->never())->method('getContext');

        $config = $this->createMock(Config::class);
        $config->method('getGridLayoutName')->willReturn('foobar');

        $repository = new GridLayoutRepository(
            $this->createMock(ManagerInterface::class),
            $config,
            $this->createMock(XmlConfig::class)
        );
        $repository->setComponent($component);

        $this->assertSame('foobar', $repository->getValue());
    }

    public function testSaveValue(): void
    {
        $checkoutSession = $this->createMock(Session::class);
        $checkoutSession->expects($this->once())
            ->method('__call')
            ->with('setCurrentGridLayout', ['foobar']);

        $url = $this->createMock(UrlInterface::class);
        $url->method('getUrl')->with('checkout')->willReturn('https://example.com/checkout');

        $urlFactory = $this->createMock(UrlFactory::class);
        $urlFactory->method('create')->willReturn($url);

        $context = $this->getComponentContextMock([
            'getCheckoutSession' => $checkoutSession,
            'getUrlFactory' => $urlFactory,
        ]);

        $component = $this->createMock(ComponentInterface::class);
        $component->method('getContext')->willReturn($context);

        $messageManager = $this->createMock(ManagerInterface::class);
        $messageManager->expects($this->once())->method('addNoticeMessage');
        $messageManager->expects($this->never())->method('addErrorMessage');

        $xmlConfig = $this->createMock(XmlConfig::class);
        $xmlConfig->method('getGridLayouts')->willReturn(['foobar' => $this->createMock(GridLayout::class)]);
        $repository = new GridLayoutRepository($messageManager, $this->createMock(Config::class), $xmlConfig);
        $repository->setComponent($component);

        try {
            $repository->saveValue('foobar');
            $this->fail('Expected a RedirectException');
        } catch (RedirectException $exception) {
            $this->assertSame('https://example.com/checkout', $exception->getUrl());
        }
    }

    public function testSaveValueWithUnknownGridLayout(): void
    {
        $component = $this->createMock(ComponentInterface::class);
        $component->expects($this->never())->method('getContext');

        $messageManager = $this->createMock(ManagerInterface::class);
        $messageManager->expects($this->once())->method('addErrorMessage');
        $messageManager->expects($this->never())->method('addNoticeMessage');

        $xmlConfig = $this->createMock(XmlConfig::class);
        $xmlConfig->method('getGridLayouts')->willReturn(['default_grid' => $this->createMock(GridLayout::class)]);
        $repository = new GridLayoutRepository($messageManager, $this->createMock(Config::class), $xmlConfig);
        $repository->setComponent($component);

        $repository->saveValue('<script>alert(1)</script>');
    }

    #[DataProvider('getInvalidValues')]
    public function testSaveValueWithInvalidValue(mixed $value): void
    {
        $component = $this->createMock(ComponentInterface::class);
        $component->expects($this->never())->method('getContext');

        $messageManager = $this->createMock(ManagerInterface::class);
        $messageManager->expects($this->never())->method('addErrorMessage');
        $messageManager->expects($this->never())->method('addNoticeMessage');

        $xmlConfig = $this->createMock(XmlConfig::class);
        $xmlConfig->expects($this->never())->method('getGridLayouts');

        $repository = new GridLayoutRepository($messageManager, $this->createMock(Config::class), $xmlConfig);
        $repository->setComponent($component);

        $repository->saveValue($value);
    }

    public static function getInvalidValues(): array
    {
        return [
            'null' => [null],
            'empty string' => [''],
            'integer' => [42],
            'array' => [['foobar']],
        ];
    }
}
