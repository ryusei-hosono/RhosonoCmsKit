<?php declare(strict_types=1);

namespace Rhosono\CmsKit\Content\Cms\Struct;

use Shopware\Core\Framework\Struct\Struct;

final class NormalizedStyleStruct extends Struct
{
    public function __construct(
        private readonly string $wrapperClasses,
        private readonly string $cardClasses,
        private readonly string $textAlignClass,
        private readonly string $borderRadiusClass,
        private readonly string $gapGridClass,
        private readonly string $gapFlexClass,
        private readonly string $aspectRatioClass,
        private readonly string $objectFitClass,
        private readonly string $headlineTag,
        private readonly string $headlineSizeClass,
        private readonly string $primaryButtonClasses,
        private readonly string $secondaryButtonClasses,
        private readonly string $anchorId,
        private readonly bool $isDarkSurface,
        private readonly string $cardBackgroundClass = '',
        private readonly string $cardPaddingClass = 'p-3',
        private readonly bool $isCardDarkSurface = false,
        private readonly string $containerWidthClass = '',
        private readonly string $objectPositionClass = '',
        private readonly string $mediaBlendClass = '',
    ) {
    }

    public function getWrapperClasses(): string
    {
        return $this->wrapperClasses;
    }

    public function getCardClasses(): string
    {
        return $this->cardClasses;
    }

    public function getTextAlignClass(): string
    {
        return $this->textAlignClass;
    }

    public function getBorderRadiusClass(): string
    {
        return $this->borderRadiusClass;
    }

    public function getGapGridClass(): string
    {
        return $this->gapGridClass;
    }

    public function getGapFlexClass(): string
    {
        return $this->gapFlexClass;
    }

    public function getAspectRatioClass(): string
    {
        return $this->aspectRatioClass;
    }

    public function getObjectFitClass(): string
    {
        return $this->objectFitClass;
    }

    public function getHeadlineTag(): string
    {
        return $this->headlineTag;
    }

    public function getHeadlineSizeClass(): string
    {
        return $this->headlineSizeClass;
    }

    public function getPrimaryButtonClasses(): string
    {
        return $this->primaryButtonClasses;
    }

    public function getSecondaryButtonClasses(): string
    {
        return $this->secondaryButtonClasses;
    }

    public function getAnchorId(): string
    {
        return $this->anchorId;
    }

    public function isDarkSurface(): bool
    {
        return $this->isDarkSurface;
    }

    public function getCardBackgroundClass(): string
    {
        return $this->cardBackgroundClass;
    }

    public function getCardPaddingClass(): string
    {
        return $this->cardPaddingClass;
    }

    public function isCardDarkSurface(): bool
    {
        return $this->isCardDarkSurface;
    }

    public function getContainerWidthClass(): string
    {
        return $this->containerWidthClass;
    }

    public function getObjectPositionClass(): string
    {
        return $this->objectPositionClass;
    }

    public function getMediaBlendClass(): string
    {
        return $this->mediaBlendClass;
    }

    public function getApiAlias(): string
    {
        return 'rhosono_cms_normalized_style';
    }
}
