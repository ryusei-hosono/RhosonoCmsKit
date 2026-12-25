<?php declare(strict_types=1);

namespace Rhosono\CmsKit\Content\Cms\DataResolver;

use Rhosono\CmsKit\Content\Cms\Struct\FaqAccordionStruct;
use Shopware\Core\Content\Cms\Aggregate\CmsSlot\CmsSlotEntity;
use Shopware\Core\Content\Cms\DataResolver\CriteriaCollection;
use Shopware\Core\Content\Cms\DataResolver\Element\ElementDataCollection;
use Shopware\Core\Content\Cms\DataResolver\ResolverContext\ResolverContext;

final class FaqAccordionCmsElementResolver extends AbstractRhosonoCmsElementResolver
{
    /**
     * @var list<string>
     */
    private const LAYOUT_VARIANTS = ['full', 'split-4-8', 'split-media-right', 'split-media-left'];

    /**
     * @var list<string>
     */
    private const ACCORDION_STYLES = ['flush', 'cards'];

    /**
     * @var list<string>
     */
    private const ACCORDION_ICONS = ['chevron', 'plus'];

    public function getType(): string
    {
        return 'rhosono-faq-accordion';
    }

    public function collect(CmsSlotEntity $slot, ResolverContext $resolverContext): ?CriteriaCollection
    {
        $config = $slot->getFieldConfig();
        $ids = [
            $this->getString($config, 'mediaId'),
            $this->getString($config, 'secondaryMediaId'),
        ];

        $collection = new CriteriaCollection();
        $this->addMediaCriteria($collection, $this->mediaCriteriaKey($slot, 'faq_media'), $ids);

        return $collection->all() !== [] ? $collection : null;
    }

    public function enrich(CmsSlotEntity $slot, ResolverContext $resolverContext, ElementDataCollection $result): void
    {
        $config = $slot->getFieldConfig();
        $mediaMap = $this->getMediaMap($result, $this->mediaCriteriaKey($slot, 'faq_media'));

        $layoutRaw = $this->getString($config, 'layoutVariant', 'full');
        $layoutVariant = \in_array($layoutRaw, self::LAYOUT_VARIANTS, true) ? $layoutRaw : 'full';

        $styleRaw = $this->getString($config, 'accordionStyle', 'flush');
        $accordionStyle = \in_array($styleRaw, self::ACCORDION_STYLES, true) ? $styleRaw : 'flush';

        $iconRaw = $this->getString($config, 'accordionIcon', 'chevron');
        $accordionIcon = \in_array($iconRaw, self::ACCORDION_ICONS, true) ? $iconRaw : 'chevron';

        $items = [];
        $schemaEntries = [];

        foreach ($this->getArray($config, 'items') as $item) {
            $question = $this->getItemString($item, 'question');
            $answer = $this->getItemString($item, 'answer');
            if ($question === '' || $answer === '') {
                continue;
            }

            $openRaw = $item['open'] ?? null;
            $open = \is_bool($openRaw) ? $openRaw : null;

            $items[] = [
                'question' => $question,
                'answer' => $answer,
                'open' => $open,
                'linkLabel' => $this->getItemString($item, 'linkLabel'),
                'linkUrl' => $this->normalizer->sanitizeUrl($this->getItemString($item, 'linkUrl')),
            ];

            $schemaEntries[] = [
                '@type' => 'Question',
                'name' => trim(strip_tags($question)),
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => trim(strip_tags($answer)),
                ],
            ];
        }

        $jsonLd = '';
        if ($this->getBool($config, 'emitJsonLd', true) && $schemaEntries !== []) {
            $payload = [
                '@context' => 'https://schema.org',
                '@type' => 'FAQPage',
                'mainEntity' => $schemaEntries,
            ];
            $encoded = json_encode(
                $payload,
                \JSON_UNESCAPED_UNICODE | \JSON_UNESCAPED_SLASHES | \JSON_HEX_TAG | \JSON_HEX_AMP | \JSON_HEX_APOS | \JSON_HEX_QUOT,
            );
            $jsonLd = \is_string($encoded) ? $encoded : '';
        }

        $mediaId = $this->getString($config, 'mediaId');
        $secondaryMediaId = $this->getString($config, 'secondaryMediaId');

        $slot->setData(new FaqAccordionStruct(
            style: $this->resolveStyle($config),
            layoutVariant: $layoutVariant,
            accordionStyle: $accordionStyle,
            firstOpen: $this->getBool($config, 'firstOpen', true),
            allowMultiple: $this->getBool($config, 'allowMultiple', false),
            headline: $this->getString($config, 'headline'),
            lead: $this->getString($config, 'lead'),
            contactLabel: $this->getString($config, 'contactLabel'),
            contactValue: $this->getString($config, 'contactValue'),
            contactUrl: $this->normalizer->sanitizeUrl($this->getString($config, 'contactUrl')),
            items: $items,
            jsonLd: $jsonLd,
            allowHtml: $this->getBool($config, 'allowHtml', false),
            accordionIcon: $accordionIcon,
            media: $mediaMap[$mediaId] ?? null,
            mediaAlt: $this->getString($config, 'mediaAlt'),
            secondaryMedia: $mediaMap[$secondaryMediaId] ?? null,
            secondaryMediaAlt: $this->getString($config, 'secondaryMediaAlt'),
            mediaMobileFirst: $this->getBool($config, 'mediaMobileFirst', false),
        ));
    }
}
