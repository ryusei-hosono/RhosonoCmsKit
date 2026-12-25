<?php declare(strict_types=1);

namespace Rhosono\CmsKit\Content\Cms\DataResolver;

use Psr\Log\LoggerInterface;
use Rhosono\CmsKit\Content\Cms\Struct\ProductCollectionStruct;
use Rhosono\CmsKit\Content\Cms\Support\BootstrapStyleNormalizer;
use Shopware\Core\Content\Cms\Aggregate\CmsSlot\CmsSlotEntity;
use Shopware\Core\Content\Cms\DataResolver\CriteriaCollection;
use Shopware\Core\Content\Cms\DataResolver\Element\ElementDataCollection;
use Shopware\Core\Content\Cms\DataResolver\ResolverContext\ResolverContext;
use Shopware\Core\Content\Product\ProductCollection;
use Shopware\Core\Content\Product\SalesChannel\AbstractProductCloseoutFilterFactory;
use Shopware\Core\Content\Product\SalesChannel\ProductAvailableFilter;
use Shopware\Core\Content\Product\SalesChannel\SalesChannelProductCollection;
use Shopware\Core\Content\ProductStream\Service\ProductStreamBuilder;
use Shopware\Core\Framework\Context;
use Shopware\Core\Framework\DataAbstractionLayer\Search\Criteria;
use Shopware\Core\Framework\DataAbstractionLayer\Search\Filter\EqualsFilter;
use Shopware\Core\Framework\DataAbstractionLayer\Search\Filter\NotFilter;
use Shopware\Core\Framework\DataAbstractionLayer\Search\Sorting\FieldSorting;
use Shopware\Core\Framework\Uuid\Uuid;
use Shopware\Core\System\SalesChannel\Entity\SalesChannelRepository;
use Shopware\Core\System\SystemConfig\SystemConfigService;

final class ProductCollectionCmsElementResolver extends AbstractRhosonoCmsElementResolver
{
    /**
     * @var list<string>
     */
    private const DISPLAY_MODES = ['slider', 'grid'];

    /**
     * @var list<string>
     */
    private const BOX_LAYOUTS = ['standard', 'image', 'minimal'];

    /**
     * @var list<string>
     */
    private const TABS_LAYOUTS = ['inline', 'below'];

    /**
     * @param SalesChannelRepository<SalesChannelProductCollection> $salesChannelProductRepository
     */
    public function __construct(
        BootstrapStyleNormalizer $normalizer,
        private readonly ProductStreamBuilder $productStreamBuilder,
        private readonly SalesChannelRepository $salesChannelProductRepository,
        private readonly AbstractProductCloseoutFilterFactory $closeoutFilterFactory,
        private readonly SystemConfigService $systemConfigService,
        private readonly LoggerInterface $logger,
    ) {
        parent::__construct($normalizer);
    }

    public function getType(): string
    {
        return 'rhosono-product-collection';
    }

    public function collect(CmsSlotEntity $slot, ResolverContext $resolverContext): ?CriteriaCollection
    {
        return null;
    }

    public function enrich(CmsSlotEntity $slot, ResolverContext $resolverContext, ElementDataCollection $result): void
    {
        $config = $slot->getFieldConfig();
        $salesChannelContext = $resolverContext->getSalesChannelContext();
        $salesChannelId = $salesChannelContext->getSalesChannelId();

        $boxLayoutRaw = $this->getString($config, 'boxLayout', 'standard');
        $boxLayout = \in_array($boxLayoutRaw, self::BOX_LAYOUTS, true) ? $boxLayoutRaw : 'standard';

        $tabsLayoutRaw = $this->getString($config, 'tabsLayout', 'inline');
        $tabsLayout = \in_array($tabsLayoutRaw, self::TABS_LAYOUTS, true) ? $tabsLayoutRaw : 'inline';

        $respectCloseout = $this->getBool($config, 'respectCloseout', true)
            && $this->systemConfigService->getBool('core.listing.hideCloseoutProductsWhenOutOfStock', $salesChannelId);
        $deduplicateVariants = $this->getBool($config, 'deduplicateVariants', true);
        $requireCoverImage = $this->getBool($config, 'requireCoverImage', false);
        $fallbackToLatest = $this->getBool($config, 'fallbackToLatest', false);

        $tabs = [];
        foreach ($this->getArray($config, 'tabs') as $index => $tabConfig) {
            $label = $this->getItemString($tabConfig, 'label');
            $sourceType = $this->getItemString($tabConfig, 'sourceType', 'product_stream');
            $limit = max(1, min(24, $this->getItemInt($tabConfig, 'limit', 10)));
            $sorting = $this->getItemString($tabConfig, 'sorting', 'newest');

            $products = $this->loadTabProducts(
                $tabConfig,
                $sourceType,
                $sorting,
                $limit,
                $respectCloseout,
                $deduplicateVariants,
                $requireCoverImage,
                $fallbackToLatest,
                $resolverContext,
            );

            if ($label === '' && $products->count() === 0) {
                continue;
            }

            $keyRaw = $this->getItemString($tabConfig, 'key');
            $key = $this->normalizer->sanitizeAnchorId($keyRaw) ?: 'tab-' . ($index + 1);

            $tabs[] = [
                'key' => $key,
                'label' => $label !== '' ? $label : 'Collection ' . ($index + 1),
                'products' => $products,
            ];
        }

        $slot->setData(new ProductCollectionStruct(
            style: $this->resolveStyle($config),
            layout: $this->resolveLayout($config, self::DISPLAY_MODES, 'slider', 6),
            headline: $this->getString($config, 'headline'),
            subtitle: $this->getString($config, 'subtitle'),
            boxLayout: $boxLayout,
            tabs: $tabs,
            headerLinkLabel: $this->getString($config, 'headerLinkLabel'),
            headerLinkUrl: $this->normalizer->sanitizeUrl($this->getString($config, 'headerLinkUrl')),
            footerLabel: $this->getString($config, 'footerLabel'),
            footerUrl: $this->normalizer->sanitizeUrl($this->getString($config, 'footerUrl')),
            footnoteText: $this->getString($config, 'footnoteText'),
            footnoteLinkLabel: $this->getString($config, 'footnoteLinkLabel'),
            footnoteLinkUrl: $this->normalizer->sanitizeUrl($this->getString($config, 'footnoteLinkUrl')),
            emptyMessage: $this->getString($config, 'emptyMessage'),
            tabsLayout: $tabsLayout,
        ));
    }

    /**
     * @param array<string, mixed> $tabConfig
     */
    private function loadTabProducts(
        array $tabConfig,
        string $sourceType,
        string $sorting,
        int $limit,
        bool $respectCloseout,
        bool $deduplicateVariants,
        bool $requireCoverImage,
        bool $fallbackToLatest,
        ResolverContext $resolverContext,
    ): ProductCollection {
        $context = $resolverContext->getSalesChannelContext();
        $criteria = new Criteria();
        $criteria->setLimit($limit);
        $criteria->addFilter(new EqualsFilter('active', true));
        $criteria->addFilter(new ProductAvailableFilter($context->getSalesChannelId()));
        $criteria->addAssociation('cover.media.thumbnails');
        $criteria->addAssociation('manufacturer');
        $criteria->addAssociation('options.group');

        if ($respectCloseout) {
            $criteria->addFilter($this->closeoutFilterFactory->create($context));
        }

        if ($requireCoverImage) {
            $criteria->addFilter(new NotFilter(NotFilter::CONNECTION_AND, [new EqualsFilter('coverId', null)]));
        }

        if ($deduplicateVariants) {
            $criteria->addFilter(new EqualsFilter('parentId', null));
        }

        try {
            if ($sourceType === 'product_stream') {
                $streamId = $this->getItemString($tabConfig, 'productStreamId');
                if ($streamId === '' || !Uuid::isValid($streamId)) {
                    return $fallbackToLatest
                        ? $this->loadLatestFallback($limit, $respectCloseout, $requireCoverImage, $resolverContext)
                        : new ProductCollection();
                }

                $this->applyProductStream($criteria, $streamId, $context->getContext());
            } elseif ($sourceType === 'category') {
                $categoryId = $this->getItemString($tabConfig, 'categoryId');
                if ($categoryId === '' || !Uuid::isValid($categoryId)) {
                    return $fallbackToLatest
                        ? $this->loadLatestFallback($limit, $respectCloseout, $requireCoverImage, $resolverContext)
                        : new ProductCollection();
                }

                $criteria->addFilter(new EqualsFilter('categoriesRo.id', $categoryId));
            } elseif ($sourceType === 'manual') {
                $rawIds = $tabConfig['productIds'] ?? [];
                $productIds = [];
                if (\is_array($rawIds)) {
                    foreach ($rawIds as $rawId) {
                        if (\is_string($rawId)) {
                            $productIds[] = $rawId;
                        }
                    }
                }
                $validIds = $this->filterValidUuids($productIds);
                if ($validIds === []) {
                    return new ProductCollection();
                }
                $criteria = new Criteria($validIds);
                $criteria->setLimit($limit);
                $criteria->addFilter(new EqualsFilter('active', true));
                if ($requireCoverImage) {
                    $criteria->addFilter(new NotFilter(NotFilter::CONNECTION_AND, [new EqualsFilter('coverId', null)]));
                }
                $criteria->addAssociation('cover.media.thumbnails');
                $criteria->addAssociation('manufacturer');
                $criteria->addAssociation('options.group');
            } else {
                return new ProductCollection();
            }

            if ($sourceType !== 'manual') {
                match ($sorting) {
                    'name_asc' => $criteria->addSorting(new FieldSorting('name', FieldSorting::ASCENDING)),
                    'cheapest' => $criteria->addSorting(new FieldSorting('cheapestPrice', FieldSorting::ASCENDING)),
                    default => $criteria
                        ->addSorting(new FieldSorting('releaseDate', FieldSorting::DESCENDING))
                        ->addSorting(new FieldSorting('createdAt', FieldSorting::DESCENDING)),
                };
            }

            $entities = $this->salesChannelProductRepository->search($criteria, $context)->getEntities();

            if ($deduplicateVariants && $entities->count() === 0 && $sourceType !== 'manual') {
                $fallbackCriteria = clone $criteria;
                $fallbackCriteria->resetFilters();
                $fallbackCriteria->addFilter(new EqualsFilter('active', true));
                $fallbackCriteria->addFilter(new ProductAvailableFilter($context->getSalesChannelId()));
                $fallbackCriteria->addFilter(new NotFilter(NotFilter::CONNECTION_AND, [new EqualsFilter('displayGroup', null)]));
                if ($respectCloseout) {
                    $fallbackCriteria->addFilter($this->closeoutFilterFactory->create($context));
                }
                if ($requireCoverImage) {
                    $fallbackCriteria->addFilter(new NotFilter(NotFilter::CONNECTION_AND, [new EqualsFilter('coverId', null)]));
                }
                if ($sourceType === 'product_stream') {
                    $streamId = $this->getItemString($tabConfig, 'productStreamId');
                    $this->applyProductStream($fallbackCriteria, $streamId, $context->getContext());
                } elseif ($sourceType === 'category') {
                    $fallbackCriteria->addFilter(new EqualsFilter('categoriesRo.id', $this->getItemString($tabConfig, 'categoryId')));
                }

                $entities = $this->salesChannelProductRepository->search($fallbackCriteria, $context)->getEntities();
            }

            if ($entities->count() === 0 && $fallbackToLatest && $sourceType !== 'manual') {
                return $this->loadLatestFallback($limit, $respectCloseout, $requireCoverImage, $resolverContext);
            }

            return new ProductCollection($entities->getElements());
        } catch (\Throwable $exception) {
            $this->logger->warning('Failed to resolve RhosonoCmsKit product collection tab.', [
                'sourceType' => $sourceType,
                'error' => $exception->getMessage(),
            ]);

            return new ProductCollection();
        }
    }

    private function loadLatestFallback(
        int $limit,
        bool $respectCloseout,
        bool $requireCoverImage,
        ResolverContext $resolverContext,
    ): ProductCollection {
        $context = $resolverContext->getSalesChannelContext();
        $criteria = new Criteria();
        $criteria->setLimit($limit);
        $criteria->addFilter(new EqualsFilter('active', true));
        $criteria->addFilter(new ProductAvailableFilter($context->getSalesChannelId()));
        $criteria->addFilter(new EqualsFilter('parentId', null));
        if ($respectCloseout) {
            $criteria->addFilter($this->closeoutFilterFactory->create($context));
        }
        if ($requireCoverImage) {
            $criteria->addFilter(new NotFilter(NotFilter::CONNECTION_AND, [new EqualsFilter('coverId', null)]));
        }
        $criteria->addAssociation('cover.media.thumbnails');
        $criteria->addAssociation('manufacturer');
        $criteria->addAssociation('options.group');
        $criteria->addSorting(new FieldSorting('releaseDate', FieldSorting::DESCENDING));
        $criteria->addSorting(new FieldSorting('createdAt', FieldSorting::DESCENDING));

        return new ProductCollection(
            $this->salesChannelProductRepository->search($criteria, $context)->getEntities()->getElements(),
        );
    }

    private function applyProductStream(Criteria $criteria, string $streamId, Context $context): void
    {
        $builder = $this->productStreamBuilder;
        // @phpstan-ignore function.alreadyNarrowedType (enrichCriteria does not exist in Shopware 6.7.8)
        if (method_exists($builder, 'enrichCriteria')) {
            $builder->enrichCriteria($criteria, $streamId, $context);

            return;
        }

        // @phpstan-ignore method.deprecated (Shopware 6.7.8 fallback)
        foreach ($builder->buildFilters($streamId, $context) as $filter) {
            $criteria->addFilter($filter);
        }
    }
}
