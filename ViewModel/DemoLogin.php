<?php declare(strict_types=1);

namespace LokiCheckout\Demo\ViewModel;

use LokiCheckout\Demo\Config\Config;
use Magento\Framework\View\Element\Block\ArgumentInterface;

class DemoLogin implements ArgumentInterface
{
    public function __construct(
        private readonly Config $config,
    ) {
    }

    public function isVisible(): bool
    {
        return $this->config->isEnabled() && $this->getEmail() !== '' && $this->getPassword() !== '';
    }

    public function getEmail(): string
    {
        return $this->config->getLoginEmail();
    }

    public function getPassword(): string
    {
        return $this->config->getLoginPassword();
    }
}
