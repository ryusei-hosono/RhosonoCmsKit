<?php declare(strict_types=1);

namespace Rhosono\CmsKit\Content\Cms\DataResolver;

use Doctrine\DBAL\Connection;
use Rhosono\CmsKit\Content\Cms\Struct\ReviewsStruct;
use Rhosono\CmsKit\Content\Cms\Support\BootstrapStyleNormalizer;
use Shopware\Core\Content\Cms\Aggregate\CmsSlot\CmsSlotEntity;
use Shopware\Core\Content\Cms\DataResolver\CriteriaCollection;
use Shopware\Core\Content\Cms\DataResolver\Element\ElementDataCollection;
use Shopware\Core\Content\Cms\DataResolver\ResolverContext\ResolverContext;
use Shopware\Core\Framework\Uuid\Uuid;

final class ReviewsCmsElementResolver extends AbstractRhosonoCmsElementResolver
{
    /**
     * @var list<string>
     */
    private const DISPLAY_MODES = ['slider', 'grid'];

    /**
     * @var list<string>
     */
    private const AGGREGATE_SCOPES = ['sales_channel', 'all'];

    /**
     * @var list<string>
     */
    private const SUMMARY_LAYOUTS = ['inline', 'bar'];

    public function __construct(
        BootstrapStyleNormalizer $normalizer,
        private readonly Connection $connection,
    ) {
        parent::__construct($normalizer);
    }

    public function getType(): string
    {
        return 'rhosono-reviews';
    }

    public function collect(CmsSlotEntity $slot, ResolverContext $resolverContext): ?CriteriaCollection
    {
        return null;
    }

    public function enrich(CmsSlotEntity $slot, ResolverContext $resolverContext, ElementDataCollection $result): void
    {
        $config = $slot->getFieldConfig();
        $salesChannelId = $resolverContext->getSalesChannelContext()->getSalesChannelId();
        $showAggregate = $this->getBool($config, 'showAggregate', true);
        $aggregateSource = $this->getString($config, 'aggregateSource', 'shopware');
        $scopeRaw = $this->getString($config, 'aggregateScope', 'sales_channel');
        $aggregateScope = \in_array($scopeRaw, self::AGGREGATE_SCOPES, true) ? $scopeRaw : 'sales_channel';
        $summaryRaw = $this->getString($config, 'summaryLayout', 'inline');
        $summaryLayout = \in_array($summaryRaw, self::SUMMARY_LAYOUTS, true) ? $summaryRaw : 'inline';
        $itemsSource = $this->getString($config, 'itemsSource', 'manual');

        $fallbackRatingRaw = $config->get('fallbackRating')?->getValue();
        $rating = \is_numeric($fallbackRatingRaw) ? max(0.0, min(5.0, (float) $fallbackRatingRaw)) : 0.0;
        $reviewCount = max(0, $this->getInt($config, 'fallbackCount', 0));

        if ($showAggregate && $aggregateSource === 'shopware') {
            $aggregate = $this->fetchShopwareAggregate($salesChannelId, $aggregateScope);
            if ($aggregate !== null) {
                $rating = $aggregate['rating'];
                $reviewCount = $aggregate['count'];
            }
        }

        $items = [];
        if ($itemsSource === 'shopware') {
            $limit = max(1, min(18, $this->getInt($config, 'maxItems', 6)));
            $items = $this->fetchLatestShopwareReviews($salesChannelId, $aggregateScope, $limit);
        }

        if ($items === []) {
            foreach ($this->getArray($config, 'reviews') as $review) {
                $content = $this->getItemString($review, 'content');
                $author = $this->getItemString($review, 'author');
                if ($content === '' && $author === '') {
                    continue;
                }
                $itemRatingRaw = $review['rating'] ?? 5.0;
                $itemRating = \is_numeric($itemRatingRaw) ? max(0.0, min(5.0, (float) $itemRatingRaw)) : 5.0;
                $items[] = [
                    'author' => $author,
                    'rating' => $itemRating,
                    'title' => $this->getItemString($review, 'title'),
                    'content' => $content,
                    'meta' => $this->getItemString($review, 'meta'),
                ];
            }
        }

        $starFillPercent = round(max(0.0, min(5.0, $rating)) / 5.0 * 100.0, 1);

        $slot->setData(new ReviewsStruct(
            style: $this->resolveStyle($config),
            layout: $this->resolveLayout($config, self::DISPLAY_MODES, 'slider', 4),
            headline: $this->getString($config, 'headline'),
            subheading: $this->getString($config, 'subheading'),
            showAggregate: $showAggregate,
            rating: round($rating, 2),
            reviewCount: $reviewCount,
            starFillPercent: $starFillPercent,
            primaryLinkLabel: $this->getString($config, 'primaryLinkLabel'),
            primaryLinkUrl: $this->normalizer->sanitizeUrl($this->getString($config, 'primaryLinkUrl')),
            secondaryLinkLabel: $this->getString($config, 'secondaryLinkLabel'),
            secondaryLinkUrl: $this->normalizer->sanitizeUrl($this->getString($config, 'secondaryLinkUrl')),
            items: $items,
            primaryLinkOpenInNewTab: $this->getBool($config, 'primaryLinkOpenInNewTab', false),
            secondaryLinkOpenInNewTab: $this->getBool($config, 'secondaryLinkOpenInNewTab', false),
            summaryLayout: $summaryLayout,
        ));
    }

    /**
     * @return array{rating: float, count: int}|null
     */
    private function fetchShopwareAggregate(string $salesChannelId, string $scope): ?array
    {
        if ($scope !== 'all' && !Uuid::isValid($salesChannelId)) {
            return null;
        }

        try {
            if ($scope === 'all') {
                $row = $this->connection->fetchAssociative(
                    'SELECT AVG(points) AS avg_rating, COUNT(*) AS total_count FROM product_review WHERE status = 1',
                );
            } else {
                $row = $this->connection->fetchAssociative(
                    'SELECT AVG(points) AS avg_rating, COUNT(*) AS total_count FROM product_review WHERE status = 1 AND sales_channel_id = :scId',
                    ['scId' => Uuid::fromHexToBytes($salesChannelId)],
                );
            }

            if (!\is_array($row)) {
                return null;
            }

            $countRaw = $row['total_count'] ?? 0;
            $count = \is_numeric($countRaw) ? (int) $countRaw : 0;
            if ($count <= 0) {
                return null;
            }

            $avgRaw = $row['avg_rating'] ?? 0.0;

            return [
                'rating' => \is_numeric($avgRaw) ? max(0.0, min(5.0, (float) $avgRaw)) : 0.0,
                'count' => $count,
            ];
        } catch (\Throwable) {
            return null;
        }
    }

    /**
     * @return list<array{author: string, rating: float, title: string, content: string, meta: string}>
     */
    private function fetchLatestShopwareReviews(string $salesChannelId, string $scope, int $limit): array
    {
        if ($scope !== 'all' && !Uuid::isValid($salesChannelId)) {
            return [];
        }

        try {
            if ($scope === 'all') {
                $rows = $this->connection->fetchAllAssociative(
                    'SELECT title, content, points, external_user, created_at FROM product_review WHERE status = 1 ORDER BY created_at DESC LIMIT ' . $limit,
                );
            } else {
                $rows = $this->connection->fetchAllAssociative(
                    'SELECT title, content, points, external_user, created_at FROM product_review WHERE status = 1 AND sales_channel_id = :scId ORDER BY created_at DESC LIMIT ' . $limit,
                    ['scId' => Uuid::fromHexToBytes($salesChannelId)],
                );
            }

            $items = [];
            foreach ($rows as $row) {
                $content = \is_string($row['content'] ?? null) ? trim($row['content']) : '';
                if ($content === '') {
                    continue;
                }
                $pointsRaw = $row['points'] ?? 5.0;
                $createdAt = \is_string($row['created_at'] ?? null) ? substr($row['created_at'], 0, 10) : '';
                $items[] = [
                    'author' => \is_string($row['external_user'] ?? null) ? trim($row['external_user']) : '',
                    'rating' => \is_numeric($pointsRaw) ? max(0.0, min(5.0, (float) $pointsRaw)) : 5.0,
                    'title' => \is_string($row['title'] ?? null) ? trim($row['title']) : '',
                    'content' => $content,
                    'meta' => $createdAt,
                ];
            }

            return $items;
        } catch (\Throwable) {
            return [];
        }
    }
}
