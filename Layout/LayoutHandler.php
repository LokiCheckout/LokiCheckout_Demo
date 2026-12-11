<?php declare(strict_types=1);

namespace LokiCheckout\Demo\Layout;

use Loki\Components\Layout\LayoutHandlerInterface;
use LokiCheckout\Demo\Config\Config;

class LayoutHandler implements LayoutHandlerInterface
{
    public const DEMO_HANDLE = 'loki_checkout_demo';

    public function __construct(
        private readonly Config $config,
    ) {
    }

    public function get(array $handles): array
    {
        $handles = array_values(array_filter($handles, fn ($handle) => $handle !== self::DEMO_HANDLE));

        if (false === in_array('loki_checkout', $handles, true)) {
            return $handles;
        }

        if (false === $this->config->isEnabled()) {
            return $handles;
        }

        $handles[] = self::DEMO_HANDLE;

        return $handles;
    }
}
