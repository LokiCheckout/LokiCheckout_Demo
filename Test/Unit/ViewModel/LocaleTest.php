<?php

declare(strict_types=1);

namespace LokiCheckout\Demo\Test\Unit\ViewModel;

use Loki\Components\Util\Block\TemplateRenderer;
use LokiCheckout\Demo\ViewModel\Locale;
use Magento\Framework\Locale\ResolverInterface;
use Magento\Framework\View\Element\AbstractBlock;
use Magento\Framework\View\Element\Template\File\Resolver;
use PHPUnit\Framework\TestCase;

final class LocaleTest extends TestCase
{
    public function testRenderUsesTemplateOfCurrentLocale(): void
    {
        $locale = $this->getLocale('nl_NL', ['LokiCheckout_Demo::nl_nl/homepage/intro.phtml' => '/path/intro.phtml'],
            'LokiCheckout_Demo::nl_nl/homepage/intro.phtml');

        $this->assertSame('html', $locale->render($this->createMock(AbstractBlock::class), 'homepage/intro'));
    }

    public function testRenderFallsBackToEnglishTemplate(): void
    {
        $locale = $this->getLocale('es_ES', [], 'LokiCheckout_Demo::en_us/homepage/intro.phtml');

        $this->assertSame('html', $locale->render($this->createMock(AbstractBlock::class), 'homepage/intro'));
    }

    private function getLocale(string $localeCode, array $existingTemplates, string $expectedTemplate): Locale
    {
        $localeResolver = $this->createMock(ResolverInterface::class);
        $localeResolver->method('getLocale')->willReturn($localeCode);

        $fileResolver = $this->createMock(Resolver::class);
        $fileResolver->method('getTemplateFileName')->willReturnCallback(
            fn (string $template) => $existingTemplates[$template] ?? false
        );

        $templateRenderer = $this->createMock(TemplateRenderer::class);
        $templateRenderer->expects($this->once())
            ->method('html')
            ->with($this->isInstanceOf(AbstractBlock::class), $expectedTemplate)
            ->willReturn('html');

        return new Locale($localeResolver, $fileResolver, $templateRenderer);
    }
}
