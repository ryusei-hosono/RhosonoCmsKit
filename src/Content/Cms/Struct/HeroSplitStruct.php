<?php declare(strict_types=1);

namespace Rhosono\CmsKit\Content\Cms\Struct;

use Shopware\Core\Content\Media\MediaEntity;
use Shopware\Core\Framework\Struct\Struct;

final class HeroSplitStruct extends Struct
{
    /**
     * @param list<array{value: string, label: string}> $kpis
     */
    public function __construct(
        private readonly NormalizedStyleStruct $style,
        private readonly string $layoutVariant,
        private readonly string $mediaPosition,
        private readonly bool $eagerLoad,
        private readonly string $kicker,
        private readonly string $headline,
        private readonly string $text,
        private readonly string $primaryLabel,
        private readonly string $primaryUrl,
        private readonly string $secondaryLabel,
        private readonly string $secondaryUrl,
        private readonly string $badgeTitle,
        private readonly string $badgeSubtitle,
        private readonly string $imageAlt,
        private readonly ?MediaEntity $media,
        private readonly ?MediaEntity $videoMedia,
        private readonly ?MediaEntity $posterMedia,
        private readonly array $kpis,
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

    public function getMediaPosition(): string
    {
        return $this->mediaPosition;
    }

    public function isEagerLoad(): bool
    {
        return $this->eagerLoad;
    }

    public function getKicker(): string
    {
        return $this->kicker;
    }

    public function getHeadline(): string
    {
        return $this->headline;
    }

    public function getText(): string
    {
        return $this->text;
    }

    public function getPrimaryLabel(): string
    {
        return $this->primaryLabel;
    }

    public function getPrimaryUrl(): string
    {
        return $this->primaryUrl;
    }

    public function getSecondaryLabel(): string
    {
        return $this->secondaryLabel;
    }

    public function getSecondaryUrl(): string
    {
        return $this->secondaryUrl;
    }

    public function getBadgeTitle(): string
    {
        return $this->badgeTitle;
    }

    public function getBadgeSubtitle(): string
    {
        return $this->badgeSubtitle;
    }

    public function getImageAlt(): string
    {
        return $this->imageAlt;
    }

    public function getMedia(): ?MediaEntity
    {
        return $this->media;
    }

    public function getVideoMedia(): ?MediaEntity
    {
        return $this->videoMedia;
    }

    public function getPosterMedia(): ?MediaEntity
    {
        return $this->posterMedia;
    }

    /**
     * @return list<array{value: string, label: string}>
     */
    public function getKpis(): array
    {
        return $this->kpis;
    }

    public function getApiAlias(): string
    {
        return 'rhosono_cms_hero_split';
    }
}
