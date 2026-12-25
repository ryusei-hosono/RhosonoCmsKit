<?php declare(strict_types=1);

namespace Rhosono\CmsKit\Content\Cms\Contract;

use Shopware\Core\Content\Cms\Aggregate\CmsSlot\CmsSlotEntity;
use Shopware\Core\Content\Cms\DataResolver\ResolverContext\ResolverContext;
use Shopware\Core\Content\Media\MediaEntity;

/**
 * Extension point for supplying dynamic cards to `rhosono-media-cards`
 * without coupling RhosonoCmsKit to third-party plugin tables.
 *
 * Register implementations with tag `rhosono_cms_kit.media_card_source_provider`.
 */
interface MediaCardSourceProviderInterface
{
    /**
     * Unique source key referenced by `sourceMode` in slot config (for example `blog_posts`).
     */
    public function getKey(): string;

    /**
     * Human-readable label describing the card source.
     */
    public function getLabel(): string;

    /**
     * @return list<array{
     *     badge: string,
     *     title: string,
     *     description: string,
     *     media: ?MediaEntity,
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
    public function resolve(CmsSlotEntity $slot, ResolverContext $resolverContext, int $maxItems): array;
}
