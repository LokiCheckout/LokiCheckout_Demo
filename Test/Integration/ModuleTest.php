<?php

declare(strict_types=1);

namespace LokiCheckout\Demo\Test\Integration;

use PHPUnit\Framework\TestCase;
use Yireo\IntegrationTestHelper\Test\Integration\Traits\AssertModuleIsEnabled;
use Yireo\IntegrationTestHelper\Test\Integration\Traits\AssertModuleIsRegistered;

class ModuleTest extends TestCase
{
    use AssertModuleIsEnabled;
    use AssertModuleIsRegistered;

    public function testModule(): void
    {
        $moduleNames = [
            'LokiCheckout_Demo',
            'LokiCheckout_Core',
            'LokiCheckout_DevProfiles',
            'Loki_Components',
            'Loki_CssUtils',
            'Magento_Catalog',
            'Magento_Checkout',
            'Magento_Quote',
        ];

        foreach ($moduleNames as $moduleName) {
            $this->assertModuleIsEnabled($moduleName);
            $this->assertModuleIsRegistered($moduleName);
        }
    }
}
