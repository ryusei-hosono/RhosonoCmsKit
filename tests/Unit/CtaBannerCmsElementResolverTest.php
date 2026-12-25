<?php declare(strict_types=1);

namespace Rhosono\CmsKit\Tests\Unit;

use PHPUnit\Framework\TestCase;
use Rhosono\CmsKit\Content\Cms\DataResolver\CtaBannerCmsElementResolver;
use Rhosono\CmsKit\Content\Cms\Struct\CtaBannerStruct;
use Rhosono\CmsKit\Content\Cms\Support\BootstrapStyleNormalizer;
use Shopware\Core\Content\Cms\Aggregate\CmsSlot\CmsSlotEntity;
use Shopware\Core\Content\Cms\DataResolver\Element\ElementDataCollection;
use Shopware\Core\Content\Cms\DataResolver\FieldConfig;
use Shopware\Core\Content\Cms\DataResolver\FieldConfigCollection;
use Shopware\Core\Content\Cms\DataResolver\ResolverContext\ResolverContext;
use Shopware\Core\System\SalesChannel\SalesChannelContext;
use Symfony\Component\HttpFoundation\Request;

final class CtaBannerCmsElementResolverTest extends TestCase
{
    public function testEnrichSanitizesUrlsAndDefaultsLayout(): void
    {
        $resolver = new CtaBannerCmsElementResolver(new BootstrapStyleNormalizer());
        $slot = new CmsSlotEntity();
        $slot->setUniqueIdentifier('slot-cta');
        $slot->setFieldConfig(new FieldConfigCollection([
            new FieldConfig('bannerLayout', FieldConfig::SOURCE_STATIC, 'centered'),
            new FieldConfig('headline', FieldConfig::SOURCE_STATIC, 'Need advice?'),
            new FieldConfig('primaryLabel', FieldConfig::SOURCE_STATIC, 'Contact us'),
            new FieldConfig('primaryUrl', FieldConfig::SOURCE_STATIC, '/contact'),
            new FieldConfig('secondaryLabel', FieldConfig::SOURCE_STATIC, 'Unsafe'),
            new FieldConfig('secondaryUrl', FieldConfig::SOURCE_STATIC, 'javascript:void(0)'),
            new FieldConfig('wrapperPadding', FieldConfig::SOURCE_STATIC, 'p-5'),
        ]));

        $context = new ResolverContext($this->createMock(SalesChannelContext::class), new Request());
        $resolver->enrich($slot, $context, new ElementDataCollection());

        $data = $slot->getData();
        self::assertInstanceOf(CtaBannerStruct::class, $data);
        self::assertSame('centered', $data->getBannerLayout());
        self::assertSame('/contact', $data->getPrimaryUrl());
        self::assertSame('', $data->getSecondaryUrl());
        self::assertStringContainsString('p-5', $data->getStyle()->getWrapperClasses());
    }

    public function testEnrichSupportsDualLayoutAndHighlight(): void
    {
        $resolver = new CtaBannerCmsElementResolver(new BootstrapStyleNormalizer());
        $slot = new CmsSlotEntity();
        $slot->setUniqueIdentifier('slot-cta-dual');
        $slot->setFieldConfig(new FieldConfigCollection([
            new FieldConfig('bannerLayout', FieldConfig::SOURCE_STATIC, 'dual'),
            new FieldConfig('actionsLayout', FieldConfig::SOURCE_STATIC, 'stacked'),
            new FieldConfig('headline', FieldConfig::SOURCE_STATIC, 'Support'),
            new FieldConfig('highlightLabel', FieldConfig::SOURCE_STATIC, '+49 123 456'),
            new FieldConfig('highlightUrl', FieldConfig::SOURCE_STATIC, 'tel:+49123456'),
            new FieldConfig('highlightMeta', FieldConfig::SOURCE_STATIC, 'Mon–Fri 08:00–17:00'),
            new FieldConfig('secondaryHeadline', FieldConfig::SOURCE_STATIC, 'Newsletter'),
            new FieldConfig('secondaryText', FieldConfig::SOURCE_STATIC, 'Monthly updates'),
            new FieldConfig('showDivider', FieldConfig::SOURCE_STATIC, false),
        ]));

        $context = new ResolverContext($this->createMock(SalesChannelContext::class), new Request());
        $resolver->enrich($slot, $context, new ElementDataCollection());

        $data = $slot->getData();
        self::assertInstanceOf(CtaBannerStruct::class, $data);
        self::assertSame('dual', $data->getBannerLayout());
        self::assertSame('stacked', $data->getActionsLayout());
        self::assertSame('tel:+49123456', $data->getHighlightUrl());
        self::assertSame('Newsletter', $data->getSecondaryHeadline());
        self::assertFalse($data->isShowDivider());
    }
}
