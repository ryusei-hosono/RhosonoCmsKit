<?php declare(strict_types=1);

namespace Rhosono\CmsKit\Content\Cms\DataResolver;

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
    private const CARD_STYLES = ['below', 'overlay', 'horizontal'];

    /**
     * @param SalesChannelRepository<CategoryCollection> $salesChannelCategoryRepository
     */
    public function __construct(
        BootstrapStyleNormalizer $normalizer,
        private readonly SalesChannelRepository $salesChannelCategoryRepository,
    ) {
        parent::__construct($normalizer);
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

        $items = [];
        if ($sourceMode === 'subcategories') {
            $parentCategoryId = $this->getString($config, 'parentCategoryId');
            if ($parentCategoryId !== '' && Uuid::isValid($parentCategoryId)) {
                $limit = max(1, min(24, $this->getInt($config, 'maxItems', 8)));
                $criteria = new Criteria();
                $criteria->addFilter(new EqualsFilter('parentId', $parentCategoryId));
                $criteria->addFilter(new EqualsFilter('active', true));
                $criteria->addAssociation('media.thumbnails');
                $criteria->addSorting(new FieldSorting('name', FieldSorting::ASCENDING));
                $criteria->setLimit($limit);

                $categories = $this->salesChannelCategoryRepository
                    ->search($criteria, $resolverContext->getSalesChannelContext())
                    ->getEntities();

                foreach ($categories as $category) {
                    $translated = $category->getTranslated();
                    $name = \is_string($translated['name'] ?? null) ? $translated['name'] : ($category->getName() ?? '');
                    $description = \is_string($translated['description'] ?? null) ? trim(strip_tags($translated['description'])) : '';

                    $items[] = [
                        'badge' => '',
                        'title' => $name,
                        'description' => $description,
                        'media' => $category->getMedia(),
                        'alt' => $name,
                        'categoryId' => $category->getId(),
                        'url' => '',
                        'ctaLabel' => '',
                        'openInNewTab' => false,
                        'featured' => false,
                    ];
                }
            }
        } else {
            $mediaMap = $this->getMediaMap($result, $this->mediaCriteriaKey($slot, 'cards_media'));
            $categoryMap = $this->getCategoryMap($result, $this->mediaCriteriaKey($slot, 'cards_cat'));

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

                $items[] = [
                    'badge' => $this->getItemString($item, 'badge'),
                    'title' => $title,
                    'description' => $this->getItemString($item, 'description'),
                    'media' => $media,
                    'alt' => $alt,
                    'categoryId' => $category !== null ? $category->getId() : '',
                    'url' => $url,
                    'ctaLabel' => $this->getItemString($item, 'ctaLabel'),
                    'openInNewTab' => $this->getItemBool($item, 'openInNewTab', false),
                    'featured' => $this->getItemBool($item, 'featured', false),
                ];
            }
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
        ));
    }
}
