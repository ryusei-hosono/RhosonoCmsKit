<?php declare(strict_types=1);

namespace Rhosono\CmsKit\Content\Cms\DataResolver;

use Rhosono\CmsKit\Content\Cms\Contract\MediaCardSourceProviderInterface;
use Rhosono\CmsKit\Content\Cms\Struct\MediaCardsStruct;
use Rhosono\CmsKit\Content\Cms\Support\BootstrapStyleNormalizer;
use Shopware\Core\Content\Category\CategoryCollection;
use Shopware\Core\Content\Category\CategoryDefinition;
use Shopware\Core\Content\Cms\Aggregate\CmsSlot\CmsSlotEntity;
use Shopware\Core\Content\Cms\DataResolver\CriteriaCollection;
use Shopware\Core\Content\Cms\DataResolver\Element\ElementDataCollection;
use Shopware\Core\Content\Cms\DataResolver\ResolverContext\ResolverContext;
use Shopware\Core\Framework\DataAbstractionLayer\Search\Criteria;
use Shopware\Core\Framework\DataAbstractionLayer\Search\Filter\EqualsFilter;
use Shopware\Core\Framework\DataAbstractionLayer\Search\Sorting\FieldSorting;
use Shopware\Core\Framework\Uuid\Uuid;
use Shopware\Core\System\SalesChannel\Entity\SalesChannelRepository;

final class MediaCardsCmsElementResolver extends AbstractRhosonoCmsElementResolver
{
    /**
     * @var list<string>
     */
    private const DISPLAY_MODES = ['grid', 'slider', 'bento'];

    /**
     * @var list<string>
     */
    private const CARD_STYLES = ['below', 'overlay', 'horizontal', 'tile'];

    /**
     * @var list<string>
     */
    private const ITEM_OBJECT_FITS = ['', 'object-fit-cover', 'object-fit-contain'];

    /**
     * @var list<string>
     */
    private const ITEM_MEDIA_BLENDS = ['', 'normal', 'multiply'];

    /**
     * @var array<string, MediaCardSourceProviderInterface>
     */
    private readonly array $sourceProviders;

    /**
     * @param SalesChannelRepository<CategoryCollection> $salesChannelCategoryRepository
     * @param iterable<MediaCardSourceProviderInterface> $sourceProviders
     */
    public function __construct(
        BootstrapStyleNormalizer $normalizer,
        private readonly SalesChannelRepository $salesChannelCategoryRepository,
        iterable $sourceProviders = [],
    ) {
        parent::__construct($normalizer);

        $map = [];
        foreach ($sourceProviders as $provider) {
            $key = trim($provider->getKey());
            if ($key !== '') {
                $map[$key] = $provider;
            }
        }
        $this->sourceProviders = $map;
    }

    public function getType(): string
    {
        return 'rhosono-media-cards';
    }

    public function collect(CmsSlotEntity $slot, ResolverContext $resolverContext): ?CriteriaCollection
    {
        $config = $slot->getFieldConfig();
        $sourceMode = $this->getString($config, 'sourceMode', 'manual');

        if ($sourceMode === 'subcategories') {
            $parentCategoryId = $this->getString($config, 'parentCategoryId');
            if ($parentCategoryId === '' || !Uuid::isValid($parentCategoryId)) {
                return null;
            }

            $limit = max(1, min(24, $this->getInt($config, 'maxItems', 8)));
            $criteria = new Criteria();
            $criteria->addFilter(new EqualsFilter('parentId', $parentCategoryId));
            $criteria->addFilter(new EqualsFilter('active', true));
            $criteria->addAssociation('media.thumbnails');
            $criteria->addSorting(new FieldSorting('name', FieldSorting::ASCENDING));
            $criteria->setLimit($limit);

            $collection = new CriteriaCollection();
            $collection->add($this->mediaCriteriaKey($slot, 'subcats'), CategoryDefinition::class, $criteria);

            return $collection;
        }

        $mediaIds = [];
        $categoryIds = [];
        foreach ($this->getArray($config, 'items') as $item) {
            $mediaId = $this->getItemString($item, 'mediaId');
            if ($mediaId !== '') {
                $mediaIds[] = $mediaId;
            }
            $categoryId = $this->getItemString($item, 'categoryId');
            if ($categoryId !== '') {
                $categoryIds[] = $categoryId;
            }
        }

        $collection = new CriteriaCollection();
        $this->addMediaCriteria($collection, $this->mediaCriteriaKey($slot, 'cards_media'), $mediaIds);
        $this->addCategoryCriteria($collection, $this->mediaCriteriaKey($slot, 'cards_cat'), $categoryIds);

        return $collection->all() !== [] ? $collection : null;
    }

    public function enrich(CmsSlotEntity $slot, ResolverContext $resolverContext, ElementDataCollection $result): void
    {
        $config = $slot->getFieldConfig();
        $sourceMode = $this->getString($config, 'sourceMode', 'manual');
        $cardStyleRaw = $this->getString($config, 'cardStyle', 'below');
        $cardStyle = \in_array($cardStyleRaw, self::CARD_STYLES, true) ? $cardStyleRaw : 'below';
        $limit = max(1, min(24, $this->getInt($config, 'maxItems', 8)));

        $items = [];
        if ($sourceMode === 'subcategories') {
            $items = $this->resolveSubcategories($config, $resolverContext, $limit);
        } elseif ($sourceMode !== 'manual' && isset($this->sourceProviders[$sourceMode])) {
            $provided = $this->sourceProviders[$sourceMode]->resolve($slot, $resolverContext, $limit);
            foreach ($provided as $entry) {
                $fitRaw = $entry['objectFit'];
                $blendRaw = $entry['mediaBlend'];
                $items[] = [
                    'badge' => $entry['badge'],
                    'title' => $entry['title'],
                    'description' => $entry['description'],
                    'media' => $entry['media'],
                    'imageUrl' => $this->normalizer->sanitizeUrl($entry['imageUrl']),
                    'alt' => $entry['alt'],
                    'categoryId' => $entry['categoryId'],
                    'url' => $this->normalizer->sanitizeUrl($entry['url']),
                    'ctaLabel' => $entry['ctaLabel'],
                    'openInNewTab' => $entry['openInNewTab'],
                    'featured' => $entry['featured'],
                    'objectFit' => \in_array($fitRaw, self::ITEM_OBJECT_FITS, true) ? $fitRaw : '',
                    'mediaBlend' => \in_array($blendRaw, self::ITEM_MEDIA_BLENDS, true) ? $blendRaw : '',
                ];
            }
        }

        if ($items === [] && $sourceMode !== 'subcategories') {
            $items = $this->resolveManualItems($slot, $result);
        }

        $mediaMaxHeight = $this->getInt($config, 'mediaMaxHeight', 0);
        if ($mediaMaxHeight > 0) {
            $mediaMaxHeight = max(24, min(320, $mediaMaxHeight));
        } else {
            $mediaMaxHeight = 0;
        }

        $slot->setData(new MediaCardsStruct(
            style: $this->resolveStyle($config),
            layout: $this->resolveLayout($config, self::DISPLAY_MODES, 'grid', 6),
            headline: $this->getString($config, 'headline'),
            subtitle: $this->getString($config, 'subtitle'),
            footerLabel: $this->getString($config, 'footerLabel'),
            footerUrl: $this->normalizer->sanitizeUrl($this->getString($config, 'footerUrl')),
            cardStyle: $cardStyle,
            items: $items,
            mediaMaxHeight: $mediaMaxHeight,
            headerLinkLabel: $this->getString($config, 'headerLinkLabel'),
            headerLinkUrl: $this->normalizer->sanitizeUrl($this->getString($config, 'headerLinkUrl')),
            headerLinkOpenInNewTab: $this->getBool($config, 'headerLinkOpenInNewTab', false),
            showLinkArrow: $this->getBool($config, 'showLinkArrow', false),
        ));
    }

    /**
     * @return list<array{
     *     badge: string,
     *     title: string,
     *     description: string,
     *     media: ?\Shopware\Core\Content\Media\MediaEntity,
     *     imageUrl: string,
     *     alt: string,
     *     categoryId: string,
     *     url: string,
     *     ctaLabel: string,
     *     openInNewTab: bool,
     *     featured: bool,
     *     objectFit: string,
     *     mediaBlend: string
     * }>
     */
    private function resolveSubcategories(
        \Shopware\Core\Content\Cms\DataResolver\FieldConfigCollection $config,
        ResolverContext $resolverContext,
        int $limit,
    ): array {
        $parentCategoryId = $this->getString($config, 'parentCategoryId');
        if ($parentCategoryId === '' || !Uuid::isValid($parentCategoryId)) {
            return [];
        }

        $criteria = new Criteria();
        $criteria->addFilter(new EqualsFilter('parentId', $parentCategoryId));
        $criteria->addFilter(new EqualsFilter('active', true));
        $criteria->addAssociation('media.thumbnails');
        $criteria->addSorting(new FieldSorting('name', FieldSorting::ASCENDING));
        $criteria->setLimit($limit);

        $categories = $this->salesChannelCategoryRepository
            ->search($criteria, $resolverContext->getSalesChannelContext())
            ->getEntities();

        $items = [];
        foreach ($categories as $category) {
            $translated = $category->getTranslated();
            $name = \is_string($translated['name'] ?? null) ? $translated['name'] : ($category->getName() ?? '');
            $description = \is_string($translated['description'] ?? null) ? trim(strip_tags($translated['description'])) : '';

            $items[] = [
                'badge' => '',
                'title' => $name,
                'description' => $description,
                'media' => $category->getMedia(),
                'imageUrl' => '',
                'alt' => $name,
                'categoryId' => $category->getId(),
                'url' => '',
                'ctaLabel' => '',
                'openInNewTab' => false,
                'featured' => false,
                'objectFit' => '',
                'mediaBlend' => '',
            ];
        }

        return $items;
    }

    /**
     * @return list<array{
     *     badge: string,
     *     title: string,
     *     description: string,
     *     media: ?\Shopware\Core\Content\Media\MediaEntity,
     *     imageUrl: string,
     *     alt: string,
     *     categoryId: string,
     *     url: string,
     *     ctaLabel: string,
     *     openInNewTab: bool,
     *     featured: bool,
     *     objectFit: string,
     *     mediaBlend: string
     * }>
     */
    private function resolveManualItems(CmsSlotEntity $slot, ElementDataCollection $result): array
    {
        $config = $slot->getFieldConfig();
        $mediaMap = $this->getMediaMap($result, $this->mediaCriteriaKey($slot, 'cards_media'));
        $categoryMap = $this->getCategoryMap($result, $this->mediaCriteriaKey($slot, 'cards_cat'));

        $items = [];
        foreach ($this->getArray($config, 'items') as $item) {
            $mediaId = $this->getItemString($item, 'mediaId');
            $categoryId = $this->getItemString($item, 'categoryId');
            $category = $categoryMap[$categoryId] ?? null;
            $title = $this->getItemString($item, 'title');
            if ($title === '' && $category !== null) {
                $translated = $category->getTranslated();
                $title = \is_string($translated['name'] ?? null) ? $translated['name'] : ($category->getName() ?? '');
            }

            $media = $mediaMap[$mediaId] ?? $category?->getMedia();
            $alt = $this->getItemString($item, 'alt', $title);
            $url = $this->normalizer->sanitizeUrl($this->getItemString($item, 'customUrl'));
            $imageUrl = $this->normalizer->sanitizeUrl($this->getItemString($item, 'imageUrl'));
            $fitRaw = $this->getItemString($item, 'objectFit');
            $blendRaw = $this->getItemString($item, 'mediaBlend');

            $items[] = [
                'badge' => $this->getItemString($item, 'badge'),
                'title' => $title,
                'description' => $this->getItemString($item, 'description'),
                'media' => $media,
                'imageUrl' => $imageUrl,
                'alt' => $alt,
                'categoryId' => $category !== null ? $category->getId() : '',
                'url' => $url,
                'ctaLabel' => $this->getItemString($item, 'ctaLabel'),
                'openInNewTab' => $this->getItemBool($item, 'openInNewTab', false),
                'featured' => $this->getItemBool($item, 'featured', false),
                'objectFit' => \in_array($fitRaw, self::ITEM_OBJECT_FITS, true) ? $fitRaw : '',
                'mediaBlend' => \in_array($blendRaw, self::ITEM_MEDIA_BLENDS, true) ? $blendRaw : '',
            ];
        }

        return $items;
    }
}
