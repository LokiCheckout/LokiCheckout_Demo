<?php

declare(strict_types=1);

namespace LokiCheckout\Demo\Test\Integration\Config;

use Magento\Config\Model\Config\Source\Yesno;
use Magento\Config\Model\Config\Structure;
use Magento\Config\Model\Config\Structure\Element\Field;
use Magento\Framework\App\ObjectManager;
use Magento\TestFramework\Fixture\AppArea;
use PHPUnit\Framework\Attributes\TestWith;
use PHPUnit\Framework\TestCase;

#[AppArea('adminhtml')]
class SystemConfigTest extends TestCase
{
    public function testEnabledFieldExists(): void
    {
        $structure = ObjectManager::getInstance()->get(Structure::class);
        $field = $structure->getElementByConfigPath('loki_checkout/demo/enabled');

        $this->assertInstanceOf(Field::class, $field);
        $this->assertSame('loki_checkout/demo/enabled', $field->getPath());
        $this->assertSame(Yesno::class, $field->getAttribute('source_model'));
    }

    #[TestWith(['loki_checkout/demo/login_email'])]
    #[TestWith(['loki_checkout/demo/login_password'])]
    public function testLoginFieldExists(string $path): void
    {
        $structure = ObjectManager::getInstance()->get(Structure::class);
        $field = $structure->getElementByConfigPath($path);

        $this->assertInstanceOf(Field::class, $field);
        $this->assertSame($path, $field->getPath());
    }
}
