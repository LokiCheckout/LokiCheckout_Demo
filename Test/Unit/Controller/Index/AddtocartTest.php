<?php

declare(strict_types=1);

namespace LokiCheckout\Demo\Test\Unit\Controller\Index;

use Exception;
use LokiCheckout\Demo\Config\Config;
use LokiCheckout\Demo\Controller\Index\Addtocart;
use LokiCheckout\Demo\Service\AddToCartManager;
use Magento\Framework\App\RequestInterface;
use Magento\Framework\Controller\Result\Redirect;
use Magento\Framework\Controller\Result\RedirectFactory;
use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\Exception\NotFoundException;
use Magento\Framework\Message\ManagerInterface;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;
use Psr\Log\LoggerInterface;

final class AddtocartTest extends TestCase
{
    private RequestInterface&MockObject $request;
    private AddToCartManager&MockObject $addToCartManager;
    private Config&MockObject $config;
    private ManagerInterface&MockObject $messageManager;
    private LoggerInterface&MockObject $logger;
    private Redirect&MockObject $redirect;

    protected function setUp(): void
    {
        $this->request = $this->createMock(RequestInterface::class);
        $this->addToCartManager = $this->createMock(AddToCartManager::class);
        $this->config = $this->createMock(Config::class);
        $this->messageManager = $this->createMock(ManagerInterface::class);
        $this->logger = $this->createMock(LoggerInterface::class);
        $this->redirect = $this->createMock(Redirect::class);
        $this->redirect->method('setPath')->willReturnSelf();
    }

    public function testExecuteThrowsNotFoundWhenDisabled(): void
    {
        $this->config->method('isEnabled')->willReturn(false);
        $this->addToCartManager->expects($this->never())->method('execute');

        $this->expectException(NotFoundException::class);
        $this->getController()->execute();
    }

    #[DataProvider('getRequestParams')]
    public function testExecutePassesSanitizedParams(array $params, array $expectedConfig): void
    {
        $this->config->method('isEnabled')->willReturn(true);
        $this->request->method('getParam')->willReturnCallback(fn (string $name) => $params[$name] ?? null);
        $this->addToCartManager->expects($this->once())->method('execute')->with($expectedConfig);
        $this->redirect->expects($this->once())->method('setPath')->with('checkout');

        $this->assertSame($this->redirect, $this->getController()->execute());
    }

    public static function getRequestParams(): array
    {
        return [
            'no params' => [[], []],
            'valid qty' => [['qty' => '3'], ['qty' => 3]],
            'qty too low' => [['qty' => '-5'], ['qty' => 1]],
            'qty too high' => [['qty' => '5000'], ['qty' => 100]],
            'qty not numeric' => [['qty' => 'abc'], []],
            'qty as array' => [['qty' => ['3']], []],
            'valid profile' => [['profile' => 'netherlands'], ['profile' => 'netherlands']],
            'profile with invalid chars' => [['profile' => '<script>'], []],
            'profile too long' => [['profile' => str_repeat('a', 65)], []],
            'profile as array' => [['profile' => ['netherlands']], []],
            'qty and profile' => [['qty' => '2', 'profile' => 'us-1'], ['qty' => 2, 'profile' => 'us-1']],
        ];
    }

    public function testExecuteHidesLocalizedExceptionMessage(): void
    {
        $this->config->method('isEnabled')->willReturn(true);
        $this->addToCartManager->method('execute')->willThrowException(new LocalizedException(__('Out of stock')));
        $this->messageManager->expects($this->once())->method('addErrorMessage')
            ->with($this->callback(fn ($message) => (string)$message === 'Unable to add a product to your cart.'));
        $this->logger->expects($this->once())->method('error');
        $this->redirect->expects($this->once())->method('setPath')->with('checkout');

        $this->getController()->execute();
    }

    public function testExecuteLogsGenericException(): void
    {
        $this->config->method('isEnabled')->willReturn(true);
        $this->addToCartManager->method('execute')->willThrowException(new Exception('Database is gone'));
        $this->messageManager->expects($this->once())->method('addErrorMessage')
            ->with($this->callback(fn ($message) => (string)$message === 'Unable to add a product to your cart.'));
        $this->logger->expects($this->once())->method('error');
        $this->redirect->expects($this->once())->method('setPath')->with('checkout');

        $this->getController()->execute();
    }

    private function getController(): Addtocart
    {
        $redirectFactory = $this->createMock(RedirectFactory::class);
        $redirectFactory->method('create')->willReturn($this->redirect);

        return new Addtocart(
            $this->request,
            $this->addToCartManager,
            $redirectFactory,
            $this->config,
            $this->messageManager,
            $this->logger
        );
    }
}
