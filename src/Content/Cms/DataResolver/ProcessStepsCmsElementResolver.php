<?php declare(strict_types=1);

namespace Rhosono\CmsKit\Content\Cms\DataResolver;

use Rhosono\CmsKit\Content\Cms\Struct\ProcessStepsStruct;
use Shopware\Core\Content\Cms\Aggregate\CmsSlot\CmsSlotEntity;
use Shopware\Core\Content\Cms\DataResolver\CriteriaCollection;
use Shopware\Core\Content\Cms\DataResolver\Element\ElementDataCollection;
use Shopware\Core\Content\Cms\DataResolver\ResolverContext\ResolverContext;

final class ProcessStepsCmsElementResolver extends AbstractRhosonoCmsElementResolver
{
    /**
     * @var list<string>
     */
    private const DISPLAY_MODES = ['grid', 'timeline', 'slider'];

    /**
     * @var list<string>
     */
    private const INDICATOR_STYLES = ['number', 'pill', 'media', 'none'];

    public function getType(): string
    {
        return 'rhosono-process-steps';
    }

    public function collect(CmsSlotEntity $slot, ResolverContext $resolverContext): ?CriteriaCollection
    {
        $mediaIds = [];
        foreach ($this->getArray($slot->getFieldConfig(), 'steps') as $step) {
            $mediaId = $this->getItemString($step, 'mediaId');
            if ($mediaId !== '') {
                $mediaIds[] = $mediaId;
            }
        }

        $collection = new CriteriaCollection();
        $this->addMediaCriteria($collection, $this->mediaCriteriaKey($slot, 'steps'), $mediaIds);

        return $collection->all() !== [] ? $collection : null;
    }

    public function enrich(CmsSlotEntity $slot, ResolverContext $resolverContext, ElementDataCollection $result): void
    {
        $config = $slot->getFieldConfig();
        $mediaMap = $this->getMediaMap($result, $this->mediaCriteriaKey($slot, 'steps'));

        $indicatorRaw = $this->getString($config, 'indicatorStyle', 'number');
        $indicatorStyle = \in_array($indicatorRaw, self::INDICATOR_STYLES, true) ? $indicatorRaw : 'number';

        $steps = [];
        foreach ($this->getArray($config, 'steps') as $index => $step) {
            $title = $this->getItemString($step, 'title');
            $text = $this->getItemString($step, 'text');
            $mediaId = $this->getItemString($step, 'mediaId');

            $specs = [];
            $rawSpecs = $step['specs'] ?? null;
            if (\is_array($rawSpecs)) {
                foreach ($rawSpecs as $spec) {
                    if (!\is_array($spec)) {
                        continue;
                    }
                    $specRow = [];
                    foreach ($spec as $specKey => $specVal) {
                        $specRow[(string) $specKey] = $specVal;
                    }
                    $specLabel = $this->getItemString($specRow, 'label');
                    $specValue = $this->getItemString($specRow, 'value');
                    if ($specLabel !== '' || $specValue !== '') {
                        $specs[] = [
                            'label' => $specLabel,
                            'value' => $specValue,
                            'monospace' => $this->getItemBool($specRow, 'monospace', false),
                        ];
                    }
                }
            }

            if ($title === '' && $text === '' && $specs === []) {
                continue;
            }

            $badge = $this->getItemString($step, 'badge');
            if ($badge === '' && $indicatorStyle === 'number') {
                $badge = str_pad((string) ($index + 1), 2, '0', \STR_PAD_LEFT);
            }

            $steps[] = [
                'badge' => $badge,
                'title' => $title,
                'text' => $text,
                'media' => $mediaMap[$mediaId] ?? null,
                'specs' => $specs,
                'url' => $this->normalizer->sanitizeUrl($this->getItemString($step, 'url')),
                'linkLabel' => $this->getItemString($step, 'linkLabel'),
            ];
        }

        $slot->setData(new ProcessStepsStruct(
            style: $this->resolveStyle($config),
            layout: $this->resolveLayout($config, self::DISPLAY_MODES, 'grid', 6),
            headline: $this->getString($config, 'headline'),
            lead: $this->getString($config, 'lead'),
            indicatorStyle: $indicatorStyle,
            ctaLabel: $this->getString($config, 'ctaLabel'),
            ctaUrl: $this->normalizer->sanitizeUrl($this->getString($config, 'ctaUrl')),
            steps: $steps,
        ));
    }
}
