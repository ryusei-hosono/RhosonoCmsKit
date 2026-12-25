<?php declare(strict_types=1);

namespace Rhosono\CmsKit\Content\Cms\Struct;

use Shopware\Core\Content\Media\MediaEntity;
use Shopware\Core\Framework\Struct\Struct;

final class FaqAccordionStruct extends Struct
{
    /**
     * @param list<array{question: string, answer: string, open: ?bool, linkLabel: string, linkUrl: string}> $items
     */
    public function __construct(
        private readonly NormalizedStyleStruct $style,
        private readonly string $layoutVariant,
        private readonly string $accordionStyle,
        private readonly bool $firstOpen,
        private readonly bool $allowMultiple,
        private readonly string $headline,
        private readonly string $lead,
        private readonly string $contactLabel,
        private readonly string $contactValue,
        private readonly string $contactUrl,
        private readonly array $items,
        private readonly string $jsonLd,
        private readonly bool $allowHtml = false,
        private readonly string $accordionIcon = 'chevron',
        private readonly ?MediaEntity $media = null,
        private readonly string $mediaAlt = '',
        private readonly ?MediaEntity $secondaryMedia = null,
        private readonly string $secondaryMediaAlt = '',
        private readonly bool $mediaMobileFirst = false,
    ) {
    }

    public function getStyle(): NormalizedStyleStruct
    {
        return $this->style;
    }

    public function getLayoutVariant(): string
    {
        return $this->layoutVariant;
    }

    public function getAccordionStyle(): string
    {
        return $this->accordionStyle;
    }

    public function isFirstOpen(): bool
    {
        return $this->firstOpen;
    }

    public function isAllowMultiple(): bool
    {
        return $this->allowMultiple;
    }

    public function getHeadline(): string
    {
        return $this->headline;
    }

    public function getLead(): string
    {
        return $this->lead;
    }

    public function getContactLabel(): string
    {
        return $this->contactLabel;
    }

    public function getContactValue(): string
    {
        return $this->contactValue;
    }

    public function getContactUrl(): string
    {
        return $this->contactUrl;
    }

    /**
     * @return list<array{question: string, answer: string, open: ?bool, linkLabel: string, linkUrl: string}>
     */
    public function getItems(): array
    {
        return $this->items;
    }

    public function getJsonLd(): string
    {
        return $this->jsonLd;
    }

    public function isAllowHtml(): bool
    {
        return $this->allowHtml;
    }

    public function getAccordionIcon(): string
    {
        return $this->accordionIcon;
    }

    public function getMedia(): ?MediaEntity
    {
        return $this->media;
    }

    public function getMediaAlt(): string
    {
        return $this->mediaAlt;
    }

    public function getSecondaryMedia(): ?MediaEntity
    {
        return $this->secondaryMedia;
    }

    public function getSecondaryMediaAlt(): string
    {
        return $this->secondaryMediaAlt;
    }

    public function isMediaMobileFirst(): bool
    {
        return $this->mediaMobileFirst;
    }

    public function getApiAlias(): string
    {
        return 'rhosono_cms_faq_accordion';
    }
}
