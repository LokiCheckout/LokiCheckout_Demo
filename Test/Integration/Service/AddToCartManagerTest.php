<?php

declare(strict_types=1);

namespace LokiCheckout\Demo\Test\Integration\Service;

use LokiCheckout\Demo\Service\AddToCartManager;
use LokiCheckout\DevProfiles\Config\Config as DevProfilesConfig;
use Magento\Catalog\Test\Fixture\Product as ProductFixture;
use Magento\Checkout\Model\Session as CheckoutSession;
use Magento\Framework\App\ObjectManager;
use Magento\Framework\Message\ManagerInterface as MessageManager;
use Magento\Framework\Message\MessageInterface;
use Magento\TestFramework\Fixture\AppArea;
use Magento\TestFramework\Fixture\AppIsolation;
use Magento\TestFramework\Fixture\DataFixture;
use Magento\TestFramework\Fixture\DbIsolation;
use PHPUnit\Framework\TestCase;

#[AppArea('frontend')]
#[AppIsolation(true)]
#[DbIsolation(true)]
class AddToCartManagerTest extends TestCase
{
    protected function tearDown(): void
    {
        ObjectManager::getInstance()->get(CheckoutSession::class)->clearQuote();
        $this->getMessageManager()->getMessages(true);
    }

    #[DataFixture(ProductFixture::class, ['sku' => 'demo-product', 'name' => 'Demo Product', 'price' => 10], 'product')]
    public function testExecuteAddsProductToQuote(): void
    {
        ObjectManager::getInstance()->get(AddToCartManager::class)->execute(['qty' => 3]);

        $quote = ObjectManager::getInstance()->get(CheckoutSession::class)->getQuote();
        $this->assertGreaterThan(0, (int)$quote->getId());

        $items = $quote->getAllVisibleItems();
        $this->assertCount(1, $items);
        $this->assertSame('demo-product', $items[0]->getSku());
        $this->assertSame(3.0, (float)$items[0]->getQty());
        $this->assertSame(30.0, (float)$items[0]->getRowTotal());
        $this->assertSame(30.0, (float)$quote->getGrandTotal());

        $messages = $this->getMessageManager()->getMessages()->getItemsByType(MessageInterface::TYPE_SUCCESS);
        $this->assertCount(1, $messages);
        $this->assertStringContainsString('Demo Product', $messages[0]->getText());
    }

    #[DataFixture(ProductFixture::class, ['sku' => 'demo-product', 'name' => 'Demo & <Product>'], 'product')]
    public function testSuccessMessageContainsUnescapedProductName(): void
    {
        ObjectManager::getInstance()->get(AddToCartManager::class)->execute();

        $messages = $this->getMessageManager()->getMessages()->getItemsByType(MessageInterface::TYPE_SUCCESS);
        $this->assertCount(1, $messages);
        $this->assertStringContainsString('"Demo & <Product>"', $messages[0]->getText());
        $this->assertSame('default_message_identifier', $messages[0]->getIdentifier());
    }

    #[DataFixture(ProductFixture::class, ['sku' => 'demo-product'], 'product')]
    public function testExecuteWithUnknownProfileAddsWarning(): void
    {
        ObjectManager::getInstance()->get(AddToCartManager::class)->execute(['profile' => 'does-not-exist']);

        $quote = ObjectManager::getInstance()->get(CheckoutSession::class)->getQuote();
        $this->assertCount(1, $quote->getAllVisibleItems());

        $warnings = $this->getMessageManager()->getMessages()->getItemsByType(MessageInterface::TYPE_WARNING);
        $this->assertCount(1, $warnings);
        $this->assertStringContainsString('does-not-exist', $warnings[0]->getText());
    }

    #[DataFixture(ProductFixture::class, ['sku' => 'demo-product'], 'product')]
    public function testExecuteAppliesProfileWhenDevProfilesEnabled(): void
    {
        $this->getAddToCartManager(true)->execute(['profile' => 'netherlands']);

        $quote = ObjectManager::getInstance()->get(CheckoutSession::class)->getQuote();
        $this->assertSame('NL', $quote->getShippingAddress()->getCountryId());
    }

    #[DataFixture(ProductFixture::class, ['sku' => 'demo-product'], 'product')]
    public function testExecuteIgnoresProfileWhenDevProfilesDisabled(): void
    {
        $this->getAddToCartManager(false)->execute(['profile' => 'netherlands']);

        $quote = ObjectManager::getInstance()->get(CheckoutSession::class)->getQuote();
        $this->assertCount(1, $quote->getAllVisibleItems());
        $this->assertNotSame('NL', $quote->getShippingAddress()->getCountryId());
        $this->assertNull($quote->getCustomerEmail());

        $warnings = $this->getMessageManager()->getMessages()->getItemsByType(MessageInterface::TYPE_WARNING);
        $this->assertCount(0, $warnings);
    }

    private function getAddToCartManager(bool $devProfilesEnabled): AddToCartManager
    {
        $devProfilesConfig = $this->createMock(DevProfilesConfig::class);
        $devProfilesConfig->method('isEnabled')->willReturn($devProfilesEnabled);

        return ObjectManager::getInstance()->create(AddToCartManager::class, [
            'devProfilesConfig' => $devProfilesConfig,
        ]);
    }

    private function getMessageManager(): MessageManager
    {
        return ObjectManager::getInstance()->get(MessageManager::class);
    }
}
