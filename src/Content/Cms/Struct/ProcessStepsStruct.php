<?php declare(strict_types=1);

namespace Rhosono\CmsKit\Content\Cms\Struct;

use Shopware\Core\Content\Media\MediaEntity;
use Shopware\Core\Framework\Struct\Struct;

final class ProcessStepsStruct extends Struct
{
    /**
     * @param list<array{
     *     badge: string,
     *     title: string,
     *     text: string,
     *     media: ?MediaEntity,
     *     specs: list<array{label: string, value: string, monospace: bool}>,
     *     url: string,
     *     linkLabel: string
     * }> $steps
     */
    public function __construct(
        private readonly NormalizedStyleStruct $style,
        private readonly NormalizedLayoutStruct $layout,
        private readonly string $headline,
        private readonly string $lead,
        private readonly string $indicatorStyle,
        private readonly string $ctaLabel,
        private readonly string $ctaUrl,
        private readonly array $steps,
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

    public function getLead(): string
    {
        return $this->lead;
    }

    public function getIndicatorStyle(): string
    {
        return $this->indicatorStyle;
    }

    public function getCtaLabel(): string
    {
        return $this->ctaLabel;
    }

    public function getCtaUrl(): string
    {
        return $this->ctaUrl;
    }

    /**
     * @return list<array{
     *     badge: string,
     *     title: string,
     *     text: string,
     *     media: ?MediaEntity,
     *     specs: list<array{label: string, value: string, monospace: bool}>,
     *     url: string,
     *     linkLabel: string
     * }>
     */
    public function getSteps(): array
    {
        return $this->steps;
    }

    public function getApiAlias(): string
    {
        return 'rhosono_cms_process_steps';
    }
}
