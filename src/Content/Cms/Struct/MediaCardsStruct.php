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
     *     alt: string,
     *     categoryId: string,
     *     url: string,
     *     ctaLabel: string,
     *     openInNewTab: bool,
     *     featured: bool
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
     *     alt: string,
     *     categoryId: string,
     *     url: string,
     *     ctaLabel: string,
     *     openInNewTab: bool,
     *     featured: bool
     * }>
     */
    public function getItems(): array
    {
        return $this->items;
    }

    public function getApiAlias(): string
    {
        return 'rhosono_cms_media_cards';
    }
}
