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
}
