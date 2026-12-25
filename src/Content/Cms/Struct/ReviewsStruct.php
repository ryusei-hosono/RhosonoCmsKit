<?php declare(strict_types=1);

namespace Rhosono\CmsKit\Content\Cms\Struct;

use Shopware\Core\Framework\Struct\Struct;

final class ReviewsStruct extends Struct
{
    /**
     * @param list<array{author: string, rating: float, title: string, content: string, meta: string}> $items
     */
    public function __construct(
        private readonly NormalizedStyleStruct $style,
        private readonly NormalizedLayoutStruct $layout,
        private readonly string $headline,
        private readonly string $subheading,
        private readonly bool $showAggregate,
        private readonly float $rating,
        private readonly int $reviewCount,
        private readonly float $starFillPercent,
        private readonly string $primaryLinkLabel,
        private readonly string $primaryLinkUrl,
        private readonly string $secondaryLinkLabel,
        private readonly string $secondaryLinkUrl,
        private readonly array $items,
        private readonly bool $primaryLinkOpenInNewTab = false,
        private readonly bool $secondaryLinkOpenInNewTab = false,
        private readonly string $summaryLayout = 'inline',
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

    public function getSubheading(): string
    {
        return $this->subheading;
    }

    public function isShowAggregate(): bool
    {
        return $this->showAggregate;
    }

    public function getRating(): float
    {
        return $this->rating;
    }

    public function getReviewCount(): int
    {
        return $this->reviewCount;
    }

    public function getStarFillPercent(): float
    {
        return $this->starFillPercent;
    }

    public function getPrimaryLinkLabel(): string
    {
        return $this->primaryLinkLabel;
    }

    public function getPrimaryLinkUrl(): string
    {
        return $this->primaryLinkUrl;
    }

    public function getSecondaryLinkLabel(): string
    {
        return $this->secondaryLinkLabel;
    }

    public function getSecondaryLinkUrl(): string
    {
        return $this->secondaryLinkUrl;
    }

    /**
     * @return list<array{author: string, rating: float, title: string, content: string, meta: string}>
     */
    public function getItems(): array
    {
        return $this->items;
    }

    public function isPrimaryLinkOpenInNewTab(): bool
    {
        return $this->primaryLinkOpenInNewTab;
    }

    public function isSecondaryLinkOpenInNewTab(): bool
    {
        return $this->secondaryLinkOpenInNewTab;
    }

    public function getSummaryLayout(): string
    {
        return $this->summaryLayout;
    }

    public function getApiAlias(): string
    {
        return 'rhosono_cms_reviews';
    }
}
