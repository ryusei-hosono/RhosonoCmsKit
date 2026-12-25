<?php declare(strict_types=1);

namespace Rhosono\CmsKit\Content\Cms\Struct;

use Shopware\Core\Framework\Struct\Struct;

final class NormalizedLayoutStruct extends Struct
{
    public function __construct(
        private readonly string $displayMode,
        private readonly string $gridRowClasses,
        private readonly string $railCssVars,
        private readonly int $colsMobile,
        private readonly int $colsTablet,
        private readonly int $colsDesktop,
        private readonly bool $sliderPeek,
        private readonly bool $sliderPeekFade,
        private readonly string $sliderArrows,
        private readonly bool $sliderDots,
        private readonly bool $sliderLoop,
        private readonly string $sliderStep = 'card',
        private readonly bool $sliderDrag = true,
    ) {
    }

    public function getDisplayMode(): string
    {
        return $this->displayMode;
    }

    public function getGridRowClasses(): string
    {
        return $this->gridRowClasses;
    }

    public function getRailCssVars(): string
    {
        return $this->railCssVars;
    }

    public function getColsMobile(): int
    {
        return $this->colsMobile;
    }

    public function getColsTablet(): int
    {
        return $this->colsTablet;
    }

    public function getColsDesktop(): int
    {
        return $this->colsDesktop;
    }

    public function isSliderPeek(): bool
    {
        return $this->sliderPeek;
    }

    public function isSliderPeekFade(): bool
    {
        return $this->sliderPeekFade;
    }

    public function getSliderArrows(): string
    {
        return $this->sliderArrows;
    }

    public function isSliderDots(): bool
    {
        return $this->sliderDots;
    }

    public function isSliderLoop(): bool
    {
        return $this->sliderLoop;
    }

    public function getSliderStep(): string
    {
        return $this->sliderStep;
    }

    public function isSliderDrag(): bool
    {
        return $this->sliderDrag;
    }

    public function getApiAlias(): string
    {
        return 'rhosono_cms_normalized_layout';
    }
}
