<?php

declare(strict_types=1);

namespace LokiCheckout\Demo\Test\Integration\Controller;

use Laminas\Http\Header\GenericHeader;
use Laminas\Http\Headers;
use Loki\Components\Controller\Index\Html;
use Loki\Components\Util\Security\AjaxSignature;
use Magento\Checkout\Model\Session as CheckoutSession;
use Magento\Framework\App\ObjectManager;
use Magento\Framework\App\Request\Http as HttpRequest;
use Magento\Framework\App\Response\Http as HttpResponse;
use Magento\Framework\Controller\ResultInterface;
use Magento\Framework\Message\ManagerInterface as MessageManager;
use Magento\TestFramework\Fixture\AppArea;
use Magento\TestFramework\Fixture\AppIsolation;
use Magento\TestFramework\Fixture\Config as ConfigFixture;
use PHPUnit\Framework\TestCase;

#[AppArea('frontend')]
class ComponentUpdateTest extends TestCase
{
    private const HANDLES = ['loki_checkout'];

    protected function tearDown(): void
    {
        $checkoutSession = $this->getCheckoutSession();
        $checkoutSession->unsCurrentSkin();
        $checkoutSession->unsCurrentGridLayout();
        ObjectManager::getInstance()->get(MessageManager::class)->getMessages(true);
    }

    #[AppIsolation(true)]
    #[ConfigFixture('loki_checkout/demo/enabled', 1, 'store', 'default')]
    public function testSkinSwitcherUpdateRedirectsWhenEnabled(): void
    {
        $response = $this->dispatchUpdate('loki-checkout-demo.skin-switcher-mobile', 'onestep_demo');

        $this->assertStringContainsString('checkout', (string)$response->getHeader('X-Loki-Redirect')?->getFieldValue());
        $this->assertSame('onestep_demo', $this->getCheckoutSession()->getCurrentSkin());
    }

    #[AppIsolation(true)]
    #[ConfigFixture('loki_checkout/demo/enabled', 1, 'store', 'default')]
    public function testGridLayoutSwitcherUpdateRedirectsWhenEnabled(): void
    {
        $response = $this->dispatchUpdate('loki-checkout-demo.grid-layout-switcher-mobile', 'dutch_demo_grid');

        $this->assertStringContainsString('checkout', (string)$response->getHeader('X-Loki-Redirect')?->getFieldValue());
        $this->assertSame('dutch_demo_grid', $this->getCheckoutSession()->getCurrentGridLayout());
    }

    #[AppIsolation(true)]
    #[ConfigFixture('loki_checkout/demo/enabled', 0, 'store', 'default')]
    public function testUpdatesAreIgnoredWhenDisabled(): void
    {
        $this->dispatchUpdate('loki-checkout-demo.skin-switcher-mobile', 'onestep_demo');
        $this->dispatchUpdate('loki-checkout-demo.grid-layout-switcher-mobile', 'dutch_demo_grid');

        $this->assertEmpty($this->getCheckoutSession()->getCurrentSkin());
        $this->assertEmpty($this->getCheckoutSession()->getCurrentGridLayout());
    }

    private function dispatchUpdate(string $blockName, string $value): HttpResponse
    {
        $payload = [
            'targets' => [$blockName],
            'handles' => self::HANDLES,
            'pageHandles' => [],
            'updates' => [['blockName' => $blockName, 'update' => $value]],
            'request' => [],
        ];

        $payload['signature'] = ObjectManager::getInstance()->get(AjaxSignature::class)->sign([
            'handles' => $payload['handles'],
            'pageHandles' => $payload['pageHandles'],
            'request' => $payload['request'],
        ]);

        $headers = new Headers();
        $headers->addHeader(GenericHeader::fromString('X-Alpine-Request: 1'));

        $request = ObjectManager::getInstance()->get(HttpRequest::class);
        $request->setHeaders($headers);
        $request->setContent((string)json_encode($payload));

        $result = ObjectManager::getInstance()->create(Html::class)->execute();
        $this->assertInstanceOf(ResultInterface::class, $result);

        $response = ObjectManager::getInstance()->create(HttpResponse::class);
        $result->renderResult($response);

        return $response;
    }

    private function getCheckoutSession(): CheckoutSession
    {
        return ObjectManager::getInstance()->get(CheckoutSession::class);
    }
}
