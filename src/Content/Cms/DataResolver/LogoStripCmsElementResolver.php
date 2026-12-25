<?php declare(strict_types=1);

namespace Rhosono\CmsKit\Content\Cms\DataResolver;

use Rhosono\CmsKit\Content\Cms\Struct\LogoStripStruct;
use Shopware\Core\Content\Cms\Aggregate\CmsSlot\CmsSlotEntity;
use Shopware\Core\Content\Cms\DataResolver\CriteriaCollection;
use Shopware\Core\Content\Cms\DataResolver\Element\ElementDataCollection;
use Shopware\Core\Content\Cms\DataResolver\ResolverContext\ResolverContext;

final class LogoStripCmsElementResolver extends AbstractRhosonoCmsElementResolver
{
    /**
     * @var list<string>
     */
    private const DISPLAY_MODES = ['grid', 'slider', 'marquee'];

    /**
     * @var list<string>
     */
    private const ITEM_STYLES = ['logo', 'link-tile'];

    public function getType(): string
    {
        return 'rhosono-logo-strip';
    }

    public function collect(CmsSlotEntity $slot, ResolverContext $resolverContext): ?CriteriaCollection
    {
        $mediaIds = [];
        foreach ($this->getArray($slot->getFieldConfig(), 'items') as $item) {
            $mediaId = $this->getItemString($item, 'mediaId');
            if ($mediaId !== '') {
                $mediaIds[] = $mediaId;
            }
        }

        $collection = new CriteriaCollection();
        $this->addMediaCriteria($collection, $this->mediaCriteriaKey($slot, 'logos'), $mediaIds);

        return $collection->all() !== [] ? $collection : null;
    }

    public function enrich(CmsSlotEntity $slot, ResolverContext $resolverContext, ElementDataCollection $result): void
    {
        $config = $slot->getFieldConfig();
        $mediaMap = $this->getMediaMap($result, $this->mediaCriteriaKey($slot, 'logos'));

        $itemStyleRaw = $this->getString($config, 'itemStyle', 'logo');
        $itemStyle = \in_array($itemStyleRaw, self::ITEM_STYLES, true) ? $itemStyleRaw : 'logo';

        $items = [];
        foreach ($this->getArray($config, 'items') as $item) {
            $name = $this->getItemString($item, 'name');
            $mediaId = $this->getItemString($item, 'mediaId');
            $media = $mediaMap[$mediaId] ?? null;

            if ($name === '' && $media === null) {
                continue;
            }

            $items[] = [
                'name' => $name,
                'media' => $media,
                'url' => $this->normalizer->sanitizeUrl($this->getItemString($item, 'url')),
                'openInNewTab' => $this->getItemBool($item, 'openInNewTab', false),
            ];
        }

        $logoMaxHeight = max(24, min(120, $this->getInt($config, 'logoMaxHeight', 48)));
        $itemMinHeightRaw = $this->getInt($config, 'itemMinHeight', 0);
        $itemMinHeight = $itemMinHeightRaw > 0 ? max(32, min(200, $itemMinHeightRaw)) : 0;

        $slot->setData(new LogoStripStruct(
            style: $this->resolveStyle($config),
            layout: $this->resolveLayout($config, self::DISPLAY_MODES, 'grid', 8),
            headline: $this->getString($config, 'headline'),
            footerLabel: $this->getString($config, 'footerLabel'),
            footerUrl: $this->normalizer->sanitizeUrl($this->getString($config, 'footerUrl')),
            grayscaleHover: $this->getBool($config, 'grayscaleHover', false),
            logoMaxHeight: $logoMaxHeight,
            items: $items,
            itemStyle: $itemStyle,
            itemMinHeight: $itemMinHeight,
            headerLinkLabel: $this->getString($config, 'headerLinkLabel'),
            headerLinkUrl: $this->normalizer->sanitizeUrl($this->getString($config, 'headerLinkUrl')),
            showLinkArrow: $this->getBool($config, 'showLinkArrow', false),
        ));
    }
}
