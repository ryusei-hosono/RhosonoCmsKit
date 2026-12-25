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

    public function getApiAlias(): string
    {
        return 'rhosono_cms_product_collection';
    }
}
