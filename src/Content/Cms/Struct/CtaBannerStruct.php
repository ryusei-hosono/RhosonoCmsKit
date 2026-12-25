<?php declare(strict_types=1);

namespace Rhosono\CmsKit\Content\Cms\Struct;

use Shopware\Core\Framework\Struct\Struct;

final class CtaBannerStruct extends Struct
{
    public function __construct(
        private readonly NormalizedStyleStruct $style,
        private readonly string $bannerLayout,
        private readonly string $kicker,
        private readonly string $headline,
        private readonly string $text,
        private readonly string $primaryLabel,
        private readonly string $primaryUrl,
        private readonly string $secondaryLabel,
        private readonly string $secondaryUrl,
        private readonly string $actionsLayout = 'inline',
        private readonly string $highlightLabel = '',
        private readonly string $highlightUrl = '',
        private readonly string $highlightMeta = '',
        private readonly string $secondaryKicker = '',
        private readonly string $secondaryHeadline = '',
        private readonly string $secondaryText = '',
        private readonly bool $showDivider = true,
    ) {
    }

    public function getStyle(): NormalizedStyleStruct
    {
        return $this->style;
    }

    public function getBannerLayout(): string
    {
        return $this->bannerLayout;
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

    public function getActionsLayout(): string
    {
        return $this->actionsLayout;
    }

    public function getHighlightLabel(): string
    {
        return $this->highlightLabel;
    }

    public function getHighlightUrl(): string
    {
        return $this->highlightUrl;
    }

    public function getHighlightMeta(): string
    {
        return $this->highlightMeta;
    }

    public function getSecondaryKicker(): string
    {
        return $this->secondaryKicker;
    }

    public function getSecondaryHeadline(): string
    {
        return $this->secondaryHeadline;
    }

    public function getSecondaryText(): string
    {
        return $this->secondaryText;
    }

    public function isShowDivider(): bool
    {
        return $this->showDivider;
    }

    public function getApiAlias(): string
    {
        return 'rhosono_cms_cta_banner';
    }
}
