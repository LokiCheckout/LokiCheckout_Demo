<?php

declare(strict_types=1);

namespace LokiCheckout\Demo\Test\Integration\Controller\Index;

use LokiCheckout\Demo\Controller\Index\Addtocart;
use Magento\Catalog\Test\Fixture\Product as ProductFixture;
use Magento\Checkout\Model\Session as CheckoutSession;
use Magento\Framework\App\Request\CsrfValidator;
use Magento\Framework\App\Request\Http as HttpRequest;
use Magento\Framework\App\Request\InvalidRequestException;
use Magento\Framework\Data\Form\FormKey;
use Magento\TestFramework\Fixture\AppArea;
use Magento\TestFramework\Fixture\Config as ConfigFixture;
use Magento\TestFramework\Fixture\DataFixture;
use Magento\TestFramework\Fixture\DbIsolation;
use Magento\TestFramework\TestCase\AbstractController;
use PHPUnit\Framework\Attributes\DataProvider;

#[AppArea('frontend')]
#[DbIsolation(true)]
class AddtocartTest extends AbstractController
{
    private const URI = 'loki_checkout_demo/index/addtocart';

    protected function tearDown(): void
    {
        $this->_objectManager->get(CheckoutSession::class)->clearQuote();
        parent::tearDown();
    }

    #[ConfigFixture('loki_checkout/demo/enabled', 0, 'store', 'default')]
    #[DataFixture(ProductFixture::class, ['sku' => 'demo-product'], 'product')]
    public function testNotFoundWhenDisabled(): void
    {
        $this->dispatchPost(['qty' => 2]);

        $this->assert404NotFound();
        $this->assertCount(0, $this->getQuoteItems());
    }

    #[ConfigFixture('loki_checkout/demo/enabled', 1, 'store', 'default')]
    #[DataFixture(ProductFixture::class, ['sku' => 'demo-product'], 'product')]
    public function testAddsProductAndRedirectsToCheckout(): void
    {
        $this->dispatchPost(['qty' => 2]);

        $this->assertRedirect($this->stringContains('checkout'));
        $items = $this->getQuoteItems();
        $this->assertCount(1, $items);
        $this->assertSame(2.0, (float)$items[0]->getQty());
    }

    #[DataProvider('getInvalidFormKeys')]
    public function testCsrfValidationRejectsInvalidFormKey(?string $formKey): void
    {
        $request = $this->_objectManager->create(HttpRequest::class);
        $request->setMethod(HttpRequest::METHOD_POST);
        if ($formKey !== null) {
            $request->setPostValue('form_key', $formKey);
        }

        $this->expectException(InvalidRequestException::class);
        $this->_objectManager->get(CsrfValidator::class)->validate(
            $request,
            $this->_objectManager->get(Addtocart::class)
        );
    }

    public static function getInvalidFormKeys(): array
    {
        return [
            'missing form key' => [null],
            'invalid form key' => ['invalid'],
        ];
    }

    #[ConfigFixture('loki_checkout/demo/enabled', 1, 'store', 'default')]
    #[DataFixture(ProductFixture::class, ['sku' => 'demo-product'], 'product')]
    public function testRejectsGetRequest(): void
    {
        $this->getHttpRequest()->setMethod(HttpRequest::METHOD_GET);
        $this->dispatch(self::URI);

        $this->assertCount(0, $this->getQuoteItems());
    }

    private function dispatchPost(array $params): void
    {
        $params['form_key'] = $this->_objectManager->get(FormKey::class)->getFormKey();
        $this->getHttpRequest()->setMethod(HttpRequest::METHOD_POST);
        $this->getHttpRequest()->setPostValue($params);
        $this->dispatch(self::URI);
    }

    private function getHttpRequest(): HttpRequest
    {
        /** @var HttpRequest $request */
        $request = $this->getRequest();

        return $request;
    }

    private function getQuoteItems(): array
    {
        return $this->_objectManager->get(CheckoutSession::class)->getQuote()->getAllVisibleItems();
    }
}
