<?php declare(strict_types=1);

namespace Rhosono\CmsKit\Content\Cms\Struct;

use Shopware\Core\Content\Product\ProductCollection;
use Shopware\Core\Framework\Struct\Struct;

final class ProductCollectionStruct extends Struct
{
    /**
     * @param list<array{key: string, label: string, products: ProductCollection}> $tabs
     */
    public function __construct(
        private readonly NormalizedStyleStruct $style,
        private readonly NormalizedLayoutStruct $layout,
        private readonly string $headline,
        private readonly string $subtitle,
        private readonly string $boxLayout,
        private readonly array $tabs,
        private readonly string $headerLinkLabel = '',
        private readonly string $headerLinkUrl = '',
        private readonly string $footerLabel = '',
        private readonly string $footerUrl = '',
        private readonly string $footnoteText = '',
        private readonly string $footnoteLinkLabel = '',
        private readonly string $footnoteLinkUrl = '',
        private readonly string $emptyMessage = '',
        private readonly string $tabsLayout = 'inline',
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

    public function getBoxLayout(): string
    {
        return $this->boxLayout;
    }

    /**
     * @return list<array{key: string, label: string, products: ProductCollection}>
     */
    public function getTabs(): array
    {
        return $this->tabs;
    }

    public function getHeaderLinkLabel(): string
    {
        return $this->headerLinkLabel;
    }

    public function getHeaderLinkUrl(): string
    {
        return $this->headerLinkUrl;
    }

    public function getFooterLabel(): string
    {
        return $this->footerLabel;
    }

    public function getFooterUrl(): string
    {
        return $this->footerUrl;
    }

    public function getFootnoteText(): string
    {
        return $this->footnoteText;
    }

    public function getFootnoteLinkLabel(): string
    {
        return $this->footnoteLinkLabel;
    }

    public function getFootnoteLinkUrl(): string
    {
        return $this->footnoteLinkUrl;
    }

    public function getEmptyMessage(): string
    {
        return $this->emptyMessage;
    }

    public function getTabsLayout(): string
    {
        return $this->tabsLayout;
    }

    public function getApiAlias(): string
    {
        return 'rhosono_cms_product_collection';
    }
}
