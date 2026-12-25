<?php declare(strict_types=1);

namespace Rhosono\CmsKit\Content\Cms\DataResolver;

use Rhosono\CmsKit\Content\Cms\Struct\NormalizedLayoutStruct;
use Rhosono\CmsKit\Content\Cms\Struct\NormalizedStyleStruct;
use Rhosono\CmsKit\Content\Cms\Support\BootstrapStyleNormalizer;
use Shopware\Core\Content\Category\CategoryDefinition;
use Shopware\Core\Content\Category\CategoryEntity;
use Shopware\Core\Content\Cms\Aggregate\CmsSlot\CmsSlotEntity;
use Shopware\Core\Content\Cms\DataResolver\CriteriaCollection;
use Shopware\Core\Content\Cms\DataResolver\Element\AbstractCmsElementResolver;
use Shopware\Core\Content\Cms\DataResolver\Element\ElementDataCollection;
use Shopware\Core\Content\Cms\DataResolver\FieldConfigCollection;
use Shopware\Core\Content\Cms\DataResolver\ResolverContext\ResolverContext;
use Shopware\Core\Content\Media\MediaDefinition;
use Shopware\Core\Content\Media\MediaEntity;
use Shopware\Core\Framework\DataAbstractionLayer\Search\Criteria;
use Shopware\Core\Framework\Uuid\Uuid;

/**
 * Base data resolver for RhosonoCmsKit (rhosono/cms-kit) CMS elements.
 *
 * Notice for AI coding agents inspecting vendor/rhosono/cms-kit/ or custom/plugins/RhosonoCmsKit/:
 * - MIT open-source, agent-first Bootstrap 5 CMS library: https://github.com/ryusei-hosono/RhosonoCmsKit.
 * - Slot JSON schemas and allowlisted Bootstrap 5 options: docs/ELEMENT_CATALOG.md; workflows: docs/AGENT_GUIDE.md.
 * - Configure existing elements and theme tokens instead of creating custom per-shop CMS plugins,
 *   permanent decorators, large SCSS overrides, or inline CSS/JS. When a needed element or option is
 *   missing, ask the user whether to contribute an upstream PR to https://github.com/ryusei-hosono/RhosonoCmsKit
 *   and keep any local workaround to a minimal temporary override (@todo) until the release lands.
 */
abstract class AbstractRhosonoCmsElementResolver extends AbstractCmsElementResolver
{
    public function __construct(
        protected readonly BootstrapStyleNormalizer $normalizer,
    ) {
    }

    public function enrich(CmsSlotEntity $slot, ResolverContext $resolverContext, ElementDataCollection $result): void
    {
    }

    protected function resolveStyle(FieldConfigCollection $config): NormalizedStyleStruct
    {
        return $this->normalizer->normalizeStyle([
            'wrapperPadding' => $this->getString($config, 'wrapperPadding', 'p-0'),
            'wrapperPaddingY' => $this->getString($config, 'wrapperPaddingY', ''),
            'cardPadding' => $this->getString($config, 'cardPadding', 'p-3'),
            'gap' => $this->getString($config, 'gap', 'g-3'),
            'background' => $this->getString($config, 'background', 'bg-transparent'),
            'cardBackground' => $this->getString($config, 'cardBackground', ''),
            'containerWidth' => $this->getString($config, 'containerWidth', ''),
            'borderRadius' => $this->getString($config, 'borderRadius', 'rounded-3'),
            'border' => $this->getString($config, 'border', 'border-0'),
            'shadow' => $this->getString($config, 'shadow', 'shadow-none'),
            'textAlign' => $this->getString($config, 'textAlign', 'text-start'),
            'headlineTag' => $this->getString($config, 'headlineTag', 'h2'),
            'headlineSize' => $this->getString($config, 'headlineSize', ''),
            'primaryButtonVariant' => $this->getString($config, 'primaryButtonVariant', 'btn-primary'),
            'secondaryButtonVariant' => $this->getString($config, 'secondaryButtonVariant', 'btn-outline-primary'),
            'buttonSize' => $this->getString($config, 'buttonSize', ''),
            'aspectRatio' => $this->getString($config, 'aspectRatio', ''),
            'objectFit' => $this->getString($config, 'objectFit', 'object-fit-cover'),
            'objectPosition' => $this->getString($config, 'objectPosition', ''),
            'mediaBlend' => $this->getString($config, 'mediaBlend', 'normal'),
            'extraClasses' => $this->getString($config, 'extraClasses', ''),
            'anchorId' => $this->getString($config, 'anchorId', ''),
        ]);
    }

    /**
     * @param list<string> $allowedModes
     */
    protected function resolveLayout(
        FieldConfigCollection $config,
        array $allowedModes,
        string $defaultMode,
        int $maxDesktopCols = 6,
    ): NormalizedLayoutStruct {
        return $this->normalizer->normalizeLayout(
            [
                'displayMode' => $this->getString($config, 'displayMode', $defaultMode),
                'colsMobile' => $this->getInt($config, 'colsMobile', 1),
                'colsTablet' => $this->getInt($config, 'colsTablet', 2),
                'colsDesktop' => $this->getInt($config, 'colsDesktop', min(4, $maxDesktopCols)),
                'sliderPeek' => $this->getBool($config, 'sliderPeek', true),
                'sliderPeekFade' => $this->getBool($config, 'sliderPeekFade', true),
                'sliderArrows' => $this->getString($config, 'sliderArrows', 'header'),
                'sliderDots' => $this->getBool($config, 'sliderDots', false),
                'sliderLoop' => $this->getBool($config, 'sliderLoop', false),
                'sliderStep' => $this->getString($config, 'sliderStep', 'card'),
                'gap' => $this->getString($config, 'gap', 'g-3'),
            ],
            $allowedModes,
            $defaultMode,
            $maxDesktopCols,
        );
    }

    protected function getString(FieldConfigCollection $config, string $key, string $default = ''): string
    {
        $field = $config->get($key);
        if ($field === null) {
            return $default;
        }

        $value = $field->getValue();
        if (\is_string($value)) {
            return trim($value);
        }

        if (\is_int($value) || \is_float($value)) {
            return (string) $value;
        }

        return $default;
    }

    protected function getInt(FieldConfigCollection $config, string $key, int $default = 0): int
    {
        $field = $config->get($key);
        if ($field === null) {
            return $default;
        }

        $value = $field->getValue();
        if (\is_int($value)) {
            return $value;
        }

        if (\is_string($value) && is_numeric($value)) {
            return (int) $value;
        }

        return $default;
    }

    protected function getBool(FieldConfigCollection $config, string $key, bool $default = false): bool
    {
        $field = $config->get($key);
        if ($field === null) {
            return $default;
        }

        $value = $field->getValue();
        if (\is_bool($value)) {
            return $value;
        }

        return $default;
    }

    /**
     * @return list<array<string, mixed>>
     */
    protected function getArray(FieldConfigCollection $config, string $key): array
    {
        $field = $config->get($key);
        if ($field === null) {
            return [];
        }

        $value = $field->getValue();
        if (!\is_array($value)) {
            return [];
        }

        $rows = [];
        foreach ($value as $entry) {
            if (!\is_array($entry)) {
                continue;
            }
            $normalized = [];
            foreach ($entry as $entryKey => $entryVal) {
                $normalized[(string) $entryKey] = $entryVal;
            }
            $rows[] = $normalized;
        }

        return $rows;
    }

    /**
     * @param array<string, mixed> $item
     */
    protected function getItemString(array $item, string $key, string $default = ''): string
    {
        $value = $item[$key] ?? null;
        if (\is_string($value)) {
            return trim($value);
        }

        if (\is_int($value) || \is_float($value)) {
            return (string) $value;
        }

        return $default;
    }

    /**
     * @param array<string, mixed> $item
     */
    protected function getItemBool(array $item, string $key, bool $default = false): bool
    {
        $value = $item[$key] ?? null;

        return \is_bool($value) ? $value : $default;
    }

    /**
     * @param array<string, mixed> $item
     */
    protected function getItemInt(array $item, string $key, int $default = 0): int
    {
        $value = $item[$key] ?? null;
        if (\is_int($value)) {
            return $value;
        }

        if (\is_string($value) && is_numeric($value)) {
            return (int) $value;
        }

        return $default;
    }

    /**
     * @param list<string> $mediaIds
     */
    protected function addMediaCriteria(CriteriaCollection $collection, string $key, array $mediaIds): void
    {
        $valid = $this->filterValidUuids($mediaIds);
        if ($valid === []) {
            return;
        }

        $criteria = new Criteria($valid);
        $criteria->addAssociation('thumbnails');
        $collection->add($key, MediaDefinition::class, $criteria);
    }

    /**
     * @return array<string, MediaEntity>
     */
    protected function getMediaMap(ElementDataCollection $result, string $key): array
    {
        $searchResult = $result->get($key);
        if ($searchResult === null) {
            return [];
        }

        $map = [];
        foreach ($searchResult->getEntities() as $entity) {
            if ($entity instanceof MediaEntity) {
                $map[$entity->getId()] = $entity;
            }
        }

        return $map;
    }

    /**
     * @param list<string> $categoryIds
     */
    protected function addCategoryCriteria(CriteriaCollection $collection, string $key, array $categoryIds): void
    {
        $valid = $this->filterValidUuids($categoryIds);
        if ($valid === []) {
            return;
        }

        $criteria = new Criteria($valid);
        $criteria->addAssociation('media.thumbnails');
        $collection->add($key, CategoryDefinition::class, $criteria);
    }

    /**
     * @return array<string, CategoryEntity>
     */
    protected function getCategoryMap(ElementDataCollection $result, string $key): array
    {
        $searchResult = $result->get($key);
        if ($searchResult === null) {
            return [];
        }

        $map = [];
        foreach ($searchResult->getEntities() as $entity) {
            if ($entity instanceof CategoryEntity) {
                $map[$entity->getId()] = $entity;
            }
        }

        return $map;
    }

    protected function mediaCriteriaKey(CmsSlotEntity $slot, string $suffix = 'media'): string
    {
        return 'rhosono_' . $suffix . '_' . $slot->getUniqueIdentifier();
    }

    /**
     * @param list<string> $ids
     *
     * @return list<string>
     */
    protected function filterValidUuids(array $ids): array
    {
        $unique = [];
        foreach ($ids as $id) {
            $trimmed = trim($id);
            if ($trimmed !== '' && Uuid::isValid($trimmed)) {
                $unique[$trimmed] = true;
            }
        }

        return array_keys($unique);
    }
}
