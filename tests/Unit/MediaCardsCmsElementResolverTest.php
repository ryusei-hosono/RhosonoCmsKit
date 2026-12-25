<?php declare(strict_types=1);

namespace Rhosono\CmsKit\Tests\Unit;

use PHPUnit\Framework\TestCase;
use Rhosono\CmsKit\Content\Cms\Contract\MediaCardSourceProviderInterface;
use Rhosono\CmsKit\Content\Cms\DataResolver\MediaCardsCmsElementResolver;
use Rhosono\CmsKit\Content\Cms\Struct\MediaCardsStruct;
use Rhosono\CmsKit\Content\Cms\Support\BootstrapStyleNormalizer;
use Shopware\Core\Content\Category\CategoryCollection;
use Shopware\Core\Content\Cms\Aggregate\CmsSlot\CmsSlotEntity;
use Shopware\Core\Content\Cms\DataResolver\Element\ElementDataCollection;
use Shopware\Core\Content\Cms\DataResolver\FieldConfig;
use Shopware\Core\Content\Cms\DataResolver\FieldConfigCollection;
use Shopware\Core\Content\Cms\DataResolver\ResolverContext\ResolverContext;
use Shopware\Core\System\SalesChannel\Entity\SalesChannelRepository;
use Shopware\Core\System\SalesChannel\SalesChannelContext;
use Symfony\Component\HttpFoundation\Request;

final class MediaCardsCmsElementResolverTest extends TestCase
{
    public function testEnrichUsesTaggedSourceProviderAndSanitizesUrls(): void
    {
        $provider = new class implements MediaCardSourceProviderInterface {
            public function getKey(): string
            {
                return 'demo_feed';
            }

            public function getLabel(): string
            {
                return 'Demo Feed';
            }

            public function resolve(CmsSlotEntity $slot, ResolverContext $resolverContext, int $maxItems): array
            {
                return [
                    [
                        'badge' => 'News',
                        'title' => 'Article One',
                        'description' => 'Summary text.',
                        'media' => null,
                        'imageUrl' => 'https://example.com/cover.jpg',
                        'alt' => 'Article One',
                        'categoryId' => '',
                        'url' => '/news/article-one',
                        'ctaLabel' => 'Read',
                        'openInNewTab' => false,
                        'featured' => true,
                        'objectFit' => 'object-fit-contain',
                        'mediaBlend' => 'multiply',
                    ],
                ];
            }
        };

        /** @var SalesChannelRepository<CategoryCollection> $categoryRepo */
        $categoryRepo = $this->createMock(SalesChannelRepository::class);
        $resolver = new MediaCardsCmsElementResolver(new BootstrapStyleNormalizer(), $categoryRepo, [$provider]);

        $slot = new CmsSlotEntity();
        $slot->setUniqueIdentifier('slot-cards-provider');
        $slot->setFieldConfig(new FieldConfigCollection([
            new FieldConfig('sourceMode', FieldConfig::SOURCE_STATIC, 'demo_feed'),
            new FieldConfig('cardStyle', FieldConfig::SOURCE_STATIC, 'tile'),
            new FieldConfig('mediaMaxHeight', FieldConfig::SOURCE_STATIC, 96),
            new FieldConfig('headerLinkLabel', FieldConfig::SOURCE_STATIC, 'All articles'),
            new FieldConfig('headerLinkUrl', FieldConfig::SOURCE_STATIC, '/news'),
            new FieldConfig('showLinkArrow', FieldConfig::SOURCE_STATIC, true),
        ]));

        $context = new ResolverContext($this->createMock(SalesChannelContext::class), new Request());
        $resolver->enrich($slot, $context, new ElementDataCollection());

        $data = $slot->getData();
        self::assertInstanceOf(MediaCardsStruct::class, $data);
        self::assertSame('tile', $data->getCardStyle());
        self::assertSame(96, $data->getMediaMaxHeight());
        self::assertSame('/news', $data->getHeaderLinkUrl());
        self::assertTrue($data->isShowLinkArrow());
        self::assertCount(1, $data->getItems());
        self::assertSame('https://example.com/cover.jpg', $data->getItems()[0]['imageUrl']);
        self::assertSame('object-fit-contain', $data->getItems()[0]['objectFit']);
        self::assertSame('multiply', $data->getItems()[0]['mediaBlend']);
    }

    public function testEnrichFallsBackToManualItemsWhenProviderMissing(): void
    {
        /** @var SalesChannelRepository<CategoryCollection> $categoryRepo */
        $categoryRepo = $this->createMock(SalesChannelRepository::class);
        $resolver = new MediaCardsCmsElementResolver(new BootstrapStyleNormalizer(), $categoryRepo);

        $slot = new CmsSlotEntity();
        $slot->setUniqueIdentifier('slot-cards-fallback');
        $slot->setFieldConfig(new FieldConfigCollection([
            new FieldConfig('sourceMode', FieldConfig::SOURCE_STATIC, 'unknown_feed'),
            new FieldConfig('items', FieldConfig::SOURCE_STATIC, [
                ['title' => 'Fallback Card', 'customUrl' => '/fallback', 'objectFit' => 'invalid-value'],
            ]),
        ]));

        $context = new ResolverContext($this->createMock(SalesChannelContext::class), new Request());
        $resolver->enrich($slot, $context, new ElementDataCollection());

        $data = $slot->getData();
        self::assertInstanceOf(MediaCardsStruct::class, $data);
        self::assertCount(1, $data->getItems());
        self::assertSame('Fallback Card', $data->getItems()[0]['title']);
        self::assertSame('', $data->getItems()[0]['objectFit']);
    }
}
