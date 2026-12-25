<?php declare(strict_types=1);

namespace Rhosono\CmsKit\Content\Cms\Struct;

use Shopware\Core\Content\Media\MediaEntity;
use Shopware\Core\Framework\Struct\Struct;

final class LogoStripStruct extends Struct
{
    /**
     * @param list<array{name: string, media: ?MediaEntity, url: string, openInNewTab: bool}> $items
     */
    public function __construct(
        private readonly NormalizedStyleStruct $style,
        private readonly NormalizedLayoutStruct $layout,
        private readonly string $headline,
        private readonly string $footerLabel,
        private readonly string $footerUrl,
        private readonly bool $grayscaleHover,
        private readonly int $logoMaxHeight,
        private readonly array $items,
        private readonly string $itemStyle = 'logo',
        private readonly int $itemMinHeight = 0,
        private readonly string $headerLinkLabel = '',
        private readonly string $headerLinkUrl = '',
        private readonly bool $showLinkArrow = false,
    ) {
    }

    public function getStyle(): NormalizedStyleStruct
    {
        return $this->style;
    }

    public function getLayout(): NormalizedLayoutStruct
    {
        return $this->layout;
    }

    public function getHeadline(): string
    {
        return $this->headline;
    }

    public function getFooterLabel(): string
    {
        return $this->footerLabel;
    }

    public function getFooterUrl(): string
    {
        return $this->footerUrl;
    }

    public function isGrayscaleHover(): bool
    {
        return $this->grayscaleHover;
    }

    public function getLogoMaxHeight(): int
    {
        return $this->logoMaxHeight;
    }

    /**
     * @return list<array{name: string, media: ?MediaEntity, url: string, openInNewTab: bool}>
     */
    public function getItems(): array
    {
        return $this->items;
    }

    public function getItemStyle(): string
    {
        return $this->itemStyle;
    }

    public function getItemMinHeight(): int
    {
        return $this->itemMinHeight;
    }

    public function getHeaderLinkLabel(): string
    {
        return $this->headerLinkLabel;
    }

    public function getHeaderLinkUrl(): string
    {
        return $this->headerLinkUrl;
    }

    public function isShowLinkArrow(): bool
    {
        return $this->showLinkArrow;
    }

    public function getApiAlias(): string
    {
        return 'rhosono_cms_logo_strip';
    }
}
