<?php

declare(strict_types=1);

namespace LokiCheckout\Demo\Test\Integration\Util;

use LokiCheckout\Demo\Util\ProductFromConfig;
use Magento\Catalog\Model\Product\Attribute\Source\Status;
use Magento\Catalog\Model\Product\Visibility;
use Magento\Catalog\Test\Fixture\Product as ProductFixture;
use Magento\Framework\App\ObjectManager;
use Magento\Framework\Exception\NoSuchEntityException;
use Magento\TestFramework\Fixture\AppArea;
use Magento\TestFramework\Fixture\DataFixture;
use Magento\TestFramework\Fixture\DataFixtureStorageManager;
use Magento\TestFramework\Fixture\DbIsolation;
use PHPUnit\Framework\TestCase;

#[AppArea('frontend')]
#[DbIsolation(true)]
class ProductFromConfigTest extends TestCase
{
    #[DataFixture(ProductFixture::class, ['sku' => 'demo-first'], 'first')]
    #[DataFixture(ProductFixture::class, ['sku' => 'demo-second'], 'second')]
    public function testGetProductBySku(): void
    {
        $this->assertSame('demo-second', $this->getProductFromConfig()->execute(['sku' => 'demo-second'])->getSku());
    }

    #[DataFixture(ProductFixture::class, ['sku' => 'demo-first'], 'first')]
    #[DataFixture(ProductFixture::class, ['sku' => 'demo-second'], 'second')]
    public function testGetProductById(): void
    {
        $id = (int)DataFixtureStorageManager::getStorage()->get('second')->getId();
        $this->assertSame('demo-second', $this->getProductFromConfig()->execute(['id' => $id])->getSku());
    }

    #[DataFixture(ProductFixture::class, ['sku' => 'demo-first'], 'first')]
    public function testUnknownSkuFallsBackToFirstProduct(): void
    {
        $this->assertSame('demo-first', $this->getProductFromConfig()->execute(['sku' => 'unknown'])->getSku());
    }

    #[DataFixture(ProductFixture::class, ['sku' => 'demo-disabled', 'status' => Status::STATUS_DISABLED], 'disabled')]
    #[DataFixture(
        ProductFixture::class,
        ['sku' => 'demo-invisible', 'visibility' => Visibility::VISIBILITY_NOT_VISIBLE],
        'invisible'
    )]
    #[DataFixture(
        ProductFixture::class,
        ['sku' => 'demo-out-of-stock', 'extension_attributes' => ['stock_item' => ['is_in_stock' => 0, 'qty' => 0]]],
        'out_of_stock'
    )]
    #[DataFixture(ProductFixture::class, ['sku' => 'demo-allowed'], 'allowed')]
    public function testNotAllowedProductsAreSkipped(): void
    {
        $productFromConfig = $this->getProductFromConfig();

        $this->assertSame('demo-allowed', $productFromConfig->execute([])->getSku());
        $this->assertSame('demo-allowed', $productFromConfig->execute(['sku' => 'demo-disabled'])->getSku());
        $this->assertSame('demo-allowed', $productFromConfig->execute(['sku' => 'demo-invisible'])->getSku());
        $this->assertSame('demo-allowed', $productFromConfig->execute(['sku' => 'demo-out-of-stock'])->getSku());
    }

    #[DataFixture(ProductFixture::class, ['sku' => 'demo-disabled', 'status' => Status::STATUS_DISABLED], 'disabled')]
    public function testNoProductFound(): void
    {
        $this->expectException(NoSuchEntityException::class);
        $this->getProductFromConfig()->execute([]);
    }

    private function getProductFromConfig(): ProductFromConfig
    {
        return ObjectManager::getInstance()->get(ProductFromConfig::class);
    }
}
