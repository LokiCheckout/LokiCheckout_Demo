<?php

declare(strict_types=1);

namespace LokiCheckout\Demo\Test\Integration\Component;

use Loki\Components\Exception\RedirectException;
use Loki\Components\Test\Integration\Traits\GetComponent;
use LokiCheckout\Demo\Component\GridLayout\GridLayoutContext;
use LokiCheckout\Demo\Component\GridLayout\GridLayoutRepository;
use LokiCheckout\Demo\Component\GridLayout\GridLayoutViewModel;
use LokiCheckout\Demo\Component\Skin\SkinContext;
use LokiCheckout\Demo\Component\Skin\SkinRepository;
use LokiCheckout\Demo\Component\Skin\SkinViewModel;
use Magento\Checkout\Model\Session as CheckoutSession;
use Magento\Framework\App\ObjectManager;
use Magento\Framework\Message\ManagerInterface as MessageManager;
use Magento\TestFramework\Fixture\AppArea;
use Magento\TestFramework\Fixture\Config as ConfigFixture;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

#[AppArea('frontend')]
class ComponentsTest extends TestCase
{
    use GetComponent;

    protected function tearDown(): void
    {
        $checkoutSession = $this->getCheckoutSession();
        $checkoutSession->unsCurrentSkin();
        $checkoutSession->unsCurrentGridLayout();
        ObjectManager::getInstance()->get(MessageManager::class)->getMessages(true);
    }

    #[DataProvider('getComponentDefinitions')]
    public function testComponentDefinition(
        string $name,
        string $contextClass,
        string $viewModelClass,
        string $repositoryClass
    ): void {
        $component = $this->getComponent($name);
        $this->assertInstanceOf($contextClass, $component->getContext());
        $this->assertInstanceOf($viewModelClass, $component->getViewModel());
        $this->assertInstanceOf($repositoryClass, $component->getRepository());
        $this->assertInstanceOf(
            CheckoutSession::class,
            call_user_func([$component->getContext(), 'getCheckoutSession'])
        );
    }

    public static function getComponentDefinitions(): array
    {
        $skin = [SkinContext::class, SkinViewModel::class, SkinRepository::class];
        $gridLayout = [GridLayoutContext::class, GridLayoutViewModel::class, GridLayoutRepository::class];

        return [
            ['loki-checkout-demo.skin-switcher', ...$skin],
            ['loki-checkout-demo.skin-switcher-mobile', ...$skin],
            ['loki-checkout-demo.grid-layout-switcher', ...$gridLayout],
            ['loki-checkout-demo.grid-layout-switcher-mobile', ...$gridLayout],
        ];
    }

    #[ConfigFixture('loki_checkout/demo/enabled', 1, 'store', 'default')]
    public function testSkinSwitcherSavesSkinAndRedirects(): void
    {
        $repository = $this->getComponent('loki-checkout-demo.skin-switcher')->getRepository();

        try {
            $repository->saveValue('onestep_demo');
            $this->fail('Expected a RedirectException');
        } catch (RedirectException $exception) {
            $this->assertStringContainsString('checkout', $exception->getUrl());
        }

        $this->assertSame('onestep_demo', $this->getCheckoutSession()->getCurrentSkin());
        $this->assertSame('onestep_demo', $repository->getValue());
    }

    #[ConfigFixture('loki_checkout/demo/enabled', 1, 'store', 'default')]
    public function testGridLayoutSwitcherSavesGridLayoutAndRedirects(): void
    {
        $repository = $this->getComponent('loki-checkout-demo.grid-layout-switcher')->getRepository();

        try {
            $repository->saveValue('dutch_demo_grid');
            $this->fail('Expected a RedirectException');
        } catch (RedirectException $exception) {
            $this->assertStringContainsString('checkout', $exception->getUrl());
        }

        $this->assertSame('dutch_demo_grid', $this->getCheckoutSession()->getCurrentGridLayout());
        $this->assertSame('dutch_demo_grid', $repository->getValue());
    }

    #[ConfigFixture('loki_checkout/demo/enabled', 1, 'store', 'default')]
    public function testUnknownValuesAreNotSaved(): void
    {
        $this->getComponent('loki-checkout-demo.skin-switcher')->getRepository()->saveValue('unknown');
        $this->getComponent('loki-checkout-demo.grid-layout-switcher')->getRepository()->saveValue('unknown');

        $this->assertEmpty($this->getCheckoutSession()->getCurrentSkin());
        $this->assertEmpty($this->getCheckoutSession()->getCurrentGridLayout());
    }

    #[ConfigFixture('loki_checkout/demo/enabled', 1, 'store', 'default')]
    public function testStaleSessionValuesFallBackToConfig(): void
    {
        $this->getCheckoutSession()->setCurrentSkin('removed_skin');
        $this->getCheckoutSession()->setCurrentGridLayout('removed_grid');

        $this->assertSame('default', $this->getComponent('loki-checkout-demo.skin-switcher')->getRepository()->getValue());
        $this->assertSame(
            'default_grid',
            $this->getComponent('loki-checkout-demo.grid-layout-switcher')->getRepository()->getValue()
        );
    }

    private function getCheckoutSession(): CheckoutSession
    {
        return ObjectManager::getInstance()->get(CheckoutSession::class);
    }
}
