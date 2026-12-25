<?php declare(strict_types=1);

namespace Rhosono\CmsKit\Content\Cms\DataResolver;

use Rhosono\CmsKit\Content\Cms\Struct\HeroSplitStruct;
use Shopware\Core\Content\Cms\Aggregate\CmsSlot\CmsSlotEntity;
use Shopware\Core\Content\Cms\DataResolver\CriteriaCollection;
use Shopware\Core\Content\Cms\DataResolver\Element\ElementDataCollection;
use Shopware\Core\Content\Cms\DataResolver\ResolverContext\ResolverContext;

final class HeroSplitCmsElementResolver extends AbstractRhosonoCmsElementResolver
{
    /**
     * @var list<string>
     */
    private const LAYOUT_VARIANTS = ['6-6', '7-5', '5-7', 'overlay'];

    /**
     * @var list<string>
     */
    private const MEDIA_POSITIONS = ['right', 'left'];

    public function getType(): string
    {
        return 'rhosono-hero-split';
    }

    public function collect(CmsSlotEntity $slot, ResolverContext $resolverContext): ?CriteriaCollection
    {
        $config = $slot->getFieldConfig();
        $ids = [
            $this->getString($config, 'media'),
            $this->getString($config, 'videoMedia'),
            $this->getString($config, 'posterMedia'),
        ];

        $collection = new CriteriaCollection();
        $this->addMediaCriteria($collection, $this->mediaCriteriaKey($slot, 'hero'), $ids);

        return $collection->all() !== [] ? $collection : null;
    }

    public function enrich(CmsSlotEntity $slot, ResolverContext $resolverContext, ElementDataCollection $result): void
    {
        $config = $slot->getFieldConfig();
        $mediaMap = $this->getMediaMap($result, $this->mediaCriteriaKey($slot, 'hero'));

        $variantRaw = $this->getString($config, 'layoutVariant', '6-6');
        $layoutVariant = \in_array($variantRaw, self::LAYOUT_VARIANTS, true) ? $variantRaw : '6-6';

        $positionRaw = $this->getString($config, 'mediaPosition', 'right');
        $mediaPosition = \in_array($positionRaw, self::MEDIA_POSITIONS, true) ? $positionRaw : 'right';

        $kpis = [];
        foreach ($this->getArray($config, 'kpis') as $entry) {
            $value = $this->getItemString($entry, 'value');
            $label = $this->getItemString($entry, 'label');
            if ($value !== '' || $label !== '') {
                $kpis[] = ['value' => $value, 'label' => $label];
            }
        }

        $mediaId = $this->getString($config, 'media');
        $videoId = $this->getString($config, 'videoMedia');
        $posterId = $this->getString($config, 'posterMedia');

        $slot->setData(new HeroSplitStruct(
            style: $this->resolveStyle($config),
            layoutVariant: $layoutVariant,
            mediaPosition: $mediaPosition,
            eagerLoad: $this->getBool($config, 'eagerLoad', true),
            kicker: $this->getString($config, 'kicker'),
            headline: $this->getString($config, 'headline'),
            text: $this->getString($config, 'text'),
            primaryLabel: $this->getString($config, 'primaryLabel'),
            primaryUrl: $this->normalizer->sanitizeUrl($this->getString($config, 'primaryUrl')),
            secondaryLabel: $this->getString($config, 'secondaryLabel'),
            secondaryUrl: $this->normalizer->sanitizeUrl($this->getString($config, 'secondaryUrl')),
            badgeTitle: $this->getString($config, 'badgeTitle'),
            badgeSubtitle: $this->getString($config, 'badgeSubtitle'),
            imageAlt: $this->getString($config, 'imageAlt'),
            media: $mediaMap[$mediaId] ?? null,
            videoMedia: $mediaMap[$videoId] ?? null,
            posterMedia: $mediaMap[$posterId] ?? null,
            kpis: $kpis,
        ));
    }
}
