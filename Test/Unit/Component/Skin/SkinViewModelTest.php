<?php

declare(strict_types=1);

namespace LokiCheckout\Demo\Test\Unit\Component\Skin;

use Loki\Components\Component\ComponentInterface;
use Loki\Components\Test\Unit\Mock\ComponentContextMock;
use LokiCheckout\Core\Config\XmlConfig;
use LokiCheckout\Core\Config\XmlConfig\Value\Skin;
use LokiCheckout\Demo\Component\Skin\SkinViewModel;
use PHPUnit\Framework\TestCase;

final class SkinViewModelTest extends TestCase
{
    use ComponentContextMock;

    public function testGetSkinsIsSortedByLabel(): void
    {
        $xmlConfig = $this->createMock(XmlConfig::class);
        $xmlConfig->method('getSkins')->willReturn([
            'onestep' => new Skin('onestep', 'One Step'),
            'basic' => new Skin('basic', 'Basic'),
            'multistep' => new Skin('multistep', 'Multi Step'),
        ]);

        $component = $this->createMock(ComponentInterface::class);
        $component->method('getContext')->willReturn($this->getComponentContextMock([
            'getXmlConfig' => $xmlConfig,
        ]));

        $viewModel = new SkinViewModel();
        $viewModel->setComponent($component);

        $labels = array_map(fn (Skin $skin) => $skin->getLabel(), $viewModel->getSkins());
        $this->assertSame(['Basic', 'Multi Step', 'One Step'], $labels);
    }

    public function testGetFieldLabel(): void
    {
        $this->assertSame('Skin', (new SkinViewModel())->getFieldLabel());
    }
}
