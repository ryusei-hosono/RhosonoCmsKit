<?php declare(strict_types=1);

namespace Rhosono\CmsKit\Tests\Unit;

use PHPUnit\Framework\TestCase;
use Rhosono\CmsKit\Content\Cms\DataResolver\FaqAccordionCmsElementResolver;
use Rhosono\CmsKit\Content\Cms\Struct\FaqAccordionStruct;
use Rhosono\CmsKit\Content\Cms\Support\BootstrapStyleNormalizer;
use Shopware\Core\Content\Cms\Aggregate\CmsSlot\CmsSlotEntity;
use Shopware\Core\Content\Cms\DataResolver\Element\ElementDataCollection;
use Shopware\Core\Content\Cms\DataResolver\FieldConfig;
use Shopware\Core\Content\Cms\DataResolver\FieldConfigCollection;
use Shopware\Core\Content\Cms\DataResolver\ResolverContext\ResolverContext;
use Shopware\Core\System\SalesChannel\SalesChannelContext;
use Symfony\Component\HttpFoundation\Request;

final class FaqAccordionCmsElementResolverTest extends TestCase
{
    public function testEnrichGeneratesFaqPageJsonLd(): void
    {
        $resolver = new FaqAccordionCmsElementResolver(new BootstrapStyleNormalizer());
        $slot = new CmsSlotEntity();
        $slot->setUniqueIdentifier('slot-faq');
        $slot->setFieldConfig(new FieldConfigCollection([
            new FieldConfig('layoutVariant', FieldConfig::SOURCE_STATIC, 'split-4-8'),
            new FieldConfig('accordionStyle', FieldConfig::SOURCE_STATIC, 'flush'),
            new FieldConfig('emitJsonLd', FieldConfig::SOURCE_STATIC, true),
            new FieldConfig('items', FieldConfig::SOURCE_STATIC, [
                ['question' => '<strong>How fast is delivery?</strong>', 'answer' => '<p>Usually 2 days.</p>'],
                ['question' => '', 'answer' => 'Ignored'],
            ]),
        ]));

        $context = new ResolverContext($this->createMock(SalesChannelContext::class), new Request());
        $resolver->enrich($slot, $context, new ElementDataCollection());

        $data = $slot->getData();
        self::assertInstanceOf(FaqAccordionStruct::class, $data);
        self::assertSame('split-4-8', $data->getLayoutVariant());
        self::assertSame('flush', $data->getAccordionStyle());
        self::assertCount(1, $data->getItems());

        $decoded = json_decode($data->getJsonLd(), true, 512, \JSON_THROW_ON_ERROR);
        self::assertIsArray($decoded);
        self::assertSame('FAQPage', $decoded['@type'] ?? null);
        self::assertSame('How fast is delivery?', $decoded['mainEntity'][0]['name'] ?? null);
        self::assertSame('Usually 2 days.', $decoded['mainEntity'][0]['acceptedAnswer']['text'] ?? null);
    }

    public function testEnrichOmitsJsonLdWhenDisabled(): void
    {
        $resolver = new FaqAccordionCmsElementResolver(new BootstrapStyleNormalizer());
        $slot = new CmsSlotEntity();
        $slot->setUniqueIdentifier('slot-faq-off');
        $slot->setFieldConfig(new FieldConfigCollection([
            new FieldConfig('emitJsonLd', FieldConfig::SOURCE_STATIC, false),
            new FieldConfig('items', FieldConfig::SOURCE_STATIC, [
                ['question' => 'Question?', 'answer' => 'Answer.'],
            ]),
        ]));

        $context = new ResolverContext($this->createMock(SalesChannelContext::class), new Request());
        $resolver->enrich($slot, $context, new ElementDataCollection());

        $data = $slot->getData();
        self::assertInstanceOf(FaqAccordionStruct::class, $data);
        self::assertSame('', $data->getJsonLd());
    }

    public function testEnrichSupportsHtmlFlagIconMediaSplitAndItemFields(): void
    {
        $resolver = new FaqAccordionCmsElementResolver(new BootstrapStyleNormalizer());
        $slot = new CmsSlotEntity();
        $slot->setUniqueIdentifier('slot-faq-html');
        $slot->setFieldConfig(new FieldConfigCollection([
            new FieldConfig('layoutVariant', FieldConfig::SOURCE_STATIC, 'split-media-right'),
            new FieldConfig('accordionIcon', FieldConfig::SOURCE_STATIC, 'plus'),
            new FieldConfig('allowHtml', FieldConfig::SOURCE_STATIC, true),
            new FieldConfig('mediaMobileFirst', FieldConfig::SOURCE_STATIC, true),
            new FieldConfig('items', FieldConfig::SOURCE_STATIC, [
                [
                    'question' => 'Shipping?',
                    'answer' => '<p>See <a href="/shipping">shipping details</a>.</p>',
                    'open' => true,
                    'linkLabel' => 'Learn more',
                    'linkUrl' => '/shipping',
                ],
                [
                    'question' => 'Unsafe?',
                    'answer' => 'Text',
                    'linkLabel' => 'Bad',
                    'linkUrl' => 'javascript:alert(1)',
                ],
            ]),
        ]));

        $context = new ResolverContext($this->createMock(SalesChannelContext::class), new Request());
        $resolver->enrich($slot, $context, new ElementDataCollection());

        $data = $slot->getData();
        self::assertInstanceOf(FaqAccordionStruct::class, $data);
        self::assertSame('split-media-right', $data->getLayoutVariant());
        self::assertSame('plus', $data->getAccordionIcon());
        self::assertTrue($data->isAllowHtml());
        self::assertTrue($data->isMediaMobileFirst());
        self::assertTrue($data->getItems()[0]['open']);
        self::assertSame('/shipping', $data->getItems()[0]['linkUrl']);
        self::assertSame('', $data->getItems()[1]['linkUrl']);

        $decoded = json_decode($data->getJsonLd(), true, 512, \JSON_THROW_ON_ERROR);
        self::assertIsArray($decoded);
        self::assertSame('See shipping details.', $decoded['mainEntity'][0]['acceptedAnswer']['text'] ?? null);
    }
}
