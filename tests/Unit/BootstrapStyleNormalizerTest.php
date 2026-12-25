<?php declare(strict_types=1);

namespace Rhosono\CmsKit\Tests\Unit;

use PHPUnit\Framework\TestCase;
use Rhosono\CmsKit\Content\Cms\Support\BootstrapStyleNormalizer;

final class BootstrapStyleNormalizerTest extends TestCase
{
    private BootstrapStyleNormalizer $normalizer;

    protected function setUp(): void
    {
        $this->normalizer = new BootstrapStyleNormalizer();
    }

    public function testNormalizeStyleAppliesAllowlistedClasses(): void
    {
        $style = $this->normalizer->normalizeStyle([
            'wrapperPadding' => 'p-4',
            'wrapperPaddingY' => 'py-3 py-lg-5',
            'cardPadding' => 'p-3',
            'gap' => 'g-4',
            'background' => 'bg-dark text-white',
            'borderRadius' => 'rounded-4',
            'border' => 'border',
            'shadow' => 'shadow-sm',
            'textAlign' => 'text-center',
            'headlineTag' => 'h3',
            'headlineSize' => 'display-6',
            'primaryButtonVariant' => 'btn-light',
            'secondaryButtonVariant' => 'btn-outline-light',
            'buttonSize' => 'btn-lg',
            'aspectRatio' => 'ratio rhosono-ratio-4x5',
            'objectFit' => 'object-fit-contain',
            'extraClasses' => 'my-custom-class text-uppercase invalid!class',
            'anchorId' => 'hero-section_1',
        ]);

        self::assertStringContainsString('p-4', $style->getWrapperClasses());
        self::assertStringContainsString('py-3 py-lg-5', $style->getWrapperClasses());
        self::assertStringContainsString('bg-dark text-white', $style->getWrapperClasses());
        self::assertStringContainsString('my-custom-class text-uppercase', $style->getWrapperClasses());
        self::assertStringNotContainsString('invalid!class', $style->getWrapperClasses());
        self::assertSame('g-4', $style->getGapGridClass());
        self::assertSame('gap-4', $style->getGapFlexClass());
        self::assertSame('h3', $style->getHeadlineTag());
        self::assertSame('display-6', $style->getHeadlineSizeClass());
        self::assertSame('btn btn-light btn-lg', $style->getPrimaryButtonClasses());
        self::assertSame('btn btn-outline-light btn-lg', $style->getSecondaryButtonClasses());
        self::assertSame('hero-section_1', $style->getAnchorId());
        self::assertTrue($style->isDarkSurface());
    }

    public function testNormalizeStyleFallsBackOnDisallowedValues(): void
    {
        $style = $this->normalizer->normalizeStyle([
            'wrapperPadding' => 'p-99',
            'background' => 'bg-evil"><script>',
            'headlineTag' => 'script',
            'anchorId' => '123 bad id',
        ]);

        self::assertStringContainsString('p-0', $style->getWrapperClasses());
        self::assertStringContainsString('bg-transparent', $style->getWrapperClasses());
        self::assertStringNotContainsString('script', $style->getWrapperClasses());
        self::assertSame('h2', $style->getHeadlineTag());
        self::assertSame('', $style->getAnchorId());
        self::assertFalse($style->isDarkSurface());
    }

    public function testNormalizeLayoutDefaultsToSliderPeekAndFade(): void
    {
        $layout = $this->normalizer->normalizeLayout(
            [
                'displayMode' => 'slider',
                'colsMobile' => 1,
                'colsTablet' => 2,
                'colsDesktop' => 4,
                'sliderArrows' => 'overlay',
                'sliderDots' => true,
                'sliderLoop' => true,
                'gap' => 'g-4',
            ],
            ['grid', 'slider'],
            'grid',
            6,
        );

        self::assertSame('slider', $layout->getDisplayMode());
        self::assertSame('row row-cols-1 row-cols-md-2 row-cols-lg-4 g-4', $layout->getGridRowClasses());
        self::assertTrue($layout->isSliderPeek());
        self::assertTrue($layout->isSliderPeekFade());
        self::assertStringContainsString('--rhosono-cols-xs: 1.3333; --rhosono-gaps-xs: 1;', $layout->getRailCssVars());
        self::assertStringContainsString('--rhosono-cols-md: 2.3333; --rhosono-gaps-md: 2;', $layout->getRailCssVars());
        self::assertStringContainsString('--rhosono-cols-lg: 4.3333; --rhosono-gaps-lg: 4;', $layout->getRailCssVars());
        self::assertStringContainsString('--rhosono-rail-gap: 1.5rem;', $layout->getRailCssVars());
        self::assertSame('overlay', $layout->getSliderArrows());
        self::assertTrue($layout->isSliderDots());
        self::assertTrue($layout->isSliderLoop());
        self::assertTrue($layout->isSliderDrag());
    }

    public function testNormalizeLayoutAllowsDisablingSliderPeek(): void
    {
        $layout = $this->normalizer->normalizeLayout(
            [
                'displayMode' => 'slider',
                'colsMobile' => 1,
                'colsTablet' => 2,
                'colsDesktop' => 4,
                'sliderPeek' => false,
                'sliderPeekFade' => true,
                'gap' => 'g-3',
            ],
            ['grid', 'slider'],
            'grid',
            6,
        );

        self::assertFalse($layout->isSliderPeek());
        self::assertFalse($layout->isSliderPeekFade());
        self::assertStringContainsString('--rhosono-cols-xs: 1; --rhosono-gaps-xs: 0;', $layout->getRailCssVars());
        self::assertStringContainsString('--rhosono-cols-md: 2; --rhosono-gaps-md: 1;', $layout->getRailCssVars());
        self::assertStringContainsString('--rhosono-cols-lg: 4; --rhosono-gaps-lg: 3;', $layout->getRailCssVars());
    }

    public function testSanitizeUrlRejectsUnsafeSchemes(): void
    {
        self::assertSame('/categories/summer', $this->normalizer->sanitizeUrl('/categories/summer'));
        self::assertSame('#faq', $this->normalizer->sanitizeUrl('#faq'));
        self::assertSame('https://example.com', $this->normalizer->sanitizeUrl('https://example.com'));
        self::assertSame('', $this->normalizer->sanitizeUrl('javascript:alert(1)'));
        self::assertSame('', $this->normalizer->sanitizeUrl('//evil.example.com'));
    }

    public function testNormalizeStyleSupportsCardBackgroundContainerWidthAndMediaOptions(): void
    {
        $style = $this->normalizer->normalizeStyle([
            'cardBackground' => 'bg-dark text-white',
            'cardPadding' => 'p-0',
            'containerWidth' => 'rhosono-container-narrow',
            'objectPosition' => 'rhosono-pos-center-top',
            'mediaBlend' => 'multiply',
        ]);

        self::assertSame('bg-dark text-white', $style->getCardBackgroundClass());
        self::assertSame('p-0', $style->getCardPaddingClass());
        self::assertTrue($style->isCardDarkSurface());
        self::assertStringContainsString('bg-dark text-white', $style->getCardClasses());
        self::assertSame('rhosono-container-narrow', $style->getContainerWidthClass());
        self::assertSame('rhosono-pos-center-top', $style->getObjectPositionClass());
        self::assertSame('rhosono-media-multiply', $style->getMediaBlendClass());
    }

    public function testNormalizeLayoutAllowsFiveTabletColumnsAndSliderStep(): void
    {
        $layout = $this->normalizer->normalizeLayout(
            [
                'displayMode' => 'slider',
                'colsMobile' => 2,
                'colsTablet' => 5,
                'colsDesktop' => 5,
                'sliderStep' => 'page',
            ],
            ['grid', 'slider'],
            'grid',
            8,
        );

        self::assertSame(5, $layout->getColsTablet());
        self::assertSame('page', $layout->getSliderStep());
        self::assertStringContainsString('row-cols-md-5', $layout->getGridRowClasses());
        self::assertStringContainsString('--rhosono-cols-md: 5.3333; --rhosono-gaps-md: 5;', $layout->getRailCssVars());
    }

    public function testNormalizeLayoutAllowsDisablingSliderDrag(): void
    {
        $layout = $this->normalizer->normalizeLayout(
            [
                'displayMode' => 'slider',
                'sliderDrag' => false,
            ],
            ['grid', 'slider'],
            'grid',
            6,
        );

        self::assertFalse($layout->isSliderDrag());
    }
}
