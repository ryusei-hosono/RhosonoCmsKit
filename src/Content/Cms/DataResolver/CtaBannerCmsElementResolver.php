<?php declare(strict_types=1);

namespace Rhosono\CmsKit\Content\Cms\DataResolver;

use Rhosono\CmsKit\Content\Cms\Struct\CtaBannerStruct;
use Shopware\Core\Content\Cms\Aggregate\CmsSlot\CmsSlotEntity;
use Shopware\Core\Content\Cms\DataResolver\CriteriaCollection;
use Shopware\Core\Content\Cms\DataResolver\Element\ElementDataCollection;
use Shopware\Core\Content\Cms\DataResolver\ResolverContext\ResolverContext;

final class CtaBannerCmsElementResolver extends AbstractRhosonoCmsElementResolver
{
    /**
     * @var list<string>
     */
    private const BANNER_LAYOUTS = ['split', 'centered'];

    public function getType(): string
    {
        return 'rhosono-cta-banner';
    }

    public function collect(CmsSlotEntity $slot, ResolverContext $resolverContext): ?CriteriaCollection
    {
        return null;
    }

    public function enrich(CmsSlotEntity $slot, ResolverContext $resolverContext, ElementDataCollection $result): void
    {
        $config = $slot->getFieldConfig();
        $layoutRaw = $this->getString($config, 'bannerLayout', 'split');
        $bannerLayout = \in_array($layoutRaw, self::BANNER_LAYOUTS, true) ? $layoutRaw : 'split';

        $slot->setData(new CtaBannerStruct(
            style: $this->resolveStyle($config),
            bannerLayout: $bannerLayout,
            kicker: $this->getString($config, 'kicker'),
            headline: $this->getString($config, 'headline'),
            text: $this->getString($config, 'text'),
            primaryLabel: $this->getString($config, 'primaryLabel'),
            primaryUrl: $this->normalizer->sanitizeUrl($this->getString($config, 'primaryUrl')),
            secondaryLabel: $this->getString($config, 'secondaryLabel'),
            secondaryUrl: $this->normalizer->sanitizeUrl($this->getString($config, 'secondaryUrl')),
        ));
    }
}
