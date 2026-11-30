<?php

declare(strict_types=1);

namespace LokiCheckout\Demo\Test\Unit\Component\GridLayout;

use Loki\Components\Component\ComponentInterface;
use Loki\Components\Test\Unit\Mock\ComponentContextMock;
use LokiCheckout\Core\Config\XmlConfig;
use LokiCheckout\Core\Config\XmlConfig\Value\GridLayout;
use LokiCheckout\Demo\Component\GridLayout\GridLayoutViewModel;
use PHPUnit\Framework\TestCase;

final class GridLayoutViewModelTest extends TestCase
{
    use ComponentContextMock;

    public function testGetGridLayouts(): void
    {
        $gridLayouts = ['default_grid' => $this->createMock(GridLayout::class)];
        $xmlConfig = $this->createMock(XmlConfig::class);
        $xmlConfig->method('getGridLayouts')->willReturn($gridLayouts);

        $component = $this->createMock(ComponentInterface::class);
        $component->method('getContext')->willReturn($this->getComponentContextMock([
            'getXmlConfig' => $xmlConfig,
        ]));

        $viewModel = new GridLayoutViewModel();
        $viewModel->setComponent($component);

        $this->assertSame($gridLayouts, $viewModel->getGridLayouts());
    }

    public function testGetFieldLabel(): void
    {
        $this->assertSame('Grid Layout', (new GridLayoutViewModel())->getFieldLabel());
    }
}
