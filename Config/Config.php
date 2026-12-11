<?php declare(strict_types=1);

namespace LokiCheckout\Demo\Config;

use Magento\Framework\App\Config\ScopeConfigInterface;
use Magento\Store\Model\ScopeInterface;

class Config
{
    public const XML_PATH_ENABLED = 'loki_checkout/demo/enabled';
    public const XML_PATH_LOGIN_EMAIL = 'loki_checkout/demo/login_email';
    public const XML_PATH_LOGIN_PASSWORD = 'loki_checkout/demo/login_password';

    public function __construct(
        private readonly ScopeConfigInterface $scopeConfig,
    ) {
    }

    public function isEnabled(): bool
    {
        return $this->scopeConfig->isSetFlag(self::XML_PATH_ENABLED, ScopeInterface::SCOPE_STORE);
    }

    public function getLoginEmail(): string
    {
        return $this->getString(self::XML_PATH_LOGIN_EMAIL);
    }

    public function getLoginPassword(): string
    {
        return $this->getString(self::XML_PATH_LOGIN_PASSWORD);
    }

    private function getString(string $path): string
    {
        return trim((string)$this->scopeConfig->getValue($path, ScopeInterface::SCOPE_STORE), " \n\r\t\v\0");
    }
}
