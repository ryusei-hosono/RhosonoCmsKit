<?php declare(strict_types=1);

namespace Rhosono\CmsKit\Content\Cms\Struct;

use Shopware\Core\Content\Media\MediaEntity;
use Shopware\Core\Framework\Struct\Struct;

final class MediaCardsStruct extends Struct
{
    /**
     * @param list<array{
     *     badge: string,
     *     title: string,
     *     description: string,
     *     media: ?MediaEntity,
     *     imageUrl: string,
     *     alt: string,
     *     categoryId: string,
     *     url: string,
     *     ctaLabel: string,
     *     openInNewTab: bool,
     *     featured: bool,
     *     objectFit: string,
     *     mediaBlend: string
     * }> $items
     */
    public function __construct(
        private readonly NormalizedStyleStruct $style,
        private readonly NormalizedLayoutStruct $layout,
        private readonly string $headline,
        private readonly string $subtitle,
        private readonly string $footerLabel,
        private readonly string $footerUrl,
        private readonly string $cardStyle,
        private readonly array $items,
        private readonly int $mediaMaxHeight = 0,
        private readonly string $headerLinkLabel = '',
        private readonly string $headerLinkUrl = '',
        private readonly bool $headerLinkOpenInNewTab = false,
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

    public function getSubtitle(): string
    {
        return $this->subtitle;
    }

    public function getFooterLabel(): string
    {
        return $this->footerLabel;
    }

    public function getFooterUrl(): string
    {
        return $this->footerUrl;
    }

    public function getCardStyle(): string
    {
        return $this->cardStyle;
    }

    /**
     * @return list<array{
     *     badge: string,
     *     title: string,
     *     description: string,
     *     media: ?MediaEntity,
     *     imageUrl: string,
     *     alt: string,
     *     categoryId: string,
     *     url: string,
     *     ctaLabel: string,
     *     openInNewTab: bool,
     *     featured: bool,
     *     objectFit: string,
     *     mediaBlend: string
     * }>
     */
    public function getItems(): array
    {
        return $this->items;
    }

    public function getMediaMaxHeight(): int
    {
        return $this->mediaMaxHeight;
    }

    public function getHeaderLinkLabel(): string
    {
        return $this->headerLinkLabel;
    }

    public function getHeaderLinkUrl(): string
    {
        return $this->headerLinkUrl;
    }

    public function isHeaderLinkOpenInNewTab(): bool
    {
        return $this->headerLinkOpenInNewTab;
    }

    public function isShowLinkArrow(): bool
    {
        return $this->showLinkArrow;
    }

    public function getApiAlias(): string
    {
        return 'rhosono_cms_media_cards';
    }
}
