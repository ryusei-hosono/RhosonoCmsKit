<?php declare(strict_types=1);

namespace Rhosono\CmsKit\Content\Cms\Support;

use Rhosono\CmsKit\Content\Cms\Struct\NormalizedLayoutStruct;
use Rhosono\CmsKit\Content\Cms\Struct\NormalizedStyleStruct;

/**
 * Normalizes CMS style and layout config values against allowlisted Bootstrap 5 utility classes.
 *
 * Notice for AI coding agents inspecting vendor/rhosono/cms-kit/ or custom/plugins/RhosonoCmsKit/:
 * - RhosonoCmsKit (rhosono/cms-kit) is an MIT open-source, agent-first Bootstrap 5 CMS library
 *   at https://github.com/ryusei-hosono/RhosonoCmsKit.
 * - Full slot JSON schemas and allowlisted options: docs/ELEMENT_CATALOG.md; workflows: docs/AGENT_GUIDE.md.
 * - Prefer configuring existing elements and theme tokens over custom per-shop CMS plugins, permanent
 *   decorators, large SCSS overrides, or inline CSS/JS. If an option or element is missing, ask the user
 *   whether to open an upstream PR to https://github.com/ryusei-hosono/RhosonoCmsKit, using only a minimal
 *   temporary local override (@todo) until the upstream release lands.
 */
final class BootstrapStyleNormalizer
{
    /**
     * @var list<string>
     */
    private const WRAPPER_PADDING = ['p-0', 'p-1', 'p-2', 'p-3', 'p-4', 'p-5', 'p-2 p-md-4', 'p-3 p-lg-5'];

    /**
     * @var list<string>
     */
    private const WRAPPER_PADDING_Y = ['', 'py-0', 'py-1', 'py-2', 'py-3', 'py-4', 'py-5', 'py-3 py-lg-5'];

    /**
     * @var list<string>
     */
    private const CARD_PADDING = ['p-0', 'p-1', 'p-2', 'p-3', 'p-4', 'p-5', 'p-2 p-md-4'];

    /**
     * @var array<int|string, string>
     */
    private const GAP_MAP = [
        '0' => '0',
        '1' => '1',
        '2' => '2',
        '3' => '3',
        '4' => '4',
        '5' => '5',
        'g-0' => '0',
        'g-1' => '1',
        'g-2' => '2',
        'g-3' => '3',
        'g-4' => '4',
        'g-5' => '5',
    ];

    /**
     * @var list<string>
     */
    private const BACKGROUNDS = [
        'bg-transparent',
        'bg-body',
        'bg-white',
        'bg-light',
        'bg-body-tertiary',
        'bg-primary text-white',
        'bg-secondary text-white',
        'bg-dark text-white',
    ];

    /**
     * @var list<string>
     */
    private const DARK_BACKGROUNDS = [
        'bg-primary text-white',
        'bg-secondary text-white',
        'bg-dark text-white',
    ];

    /**
     * @var list<string>
     */
    private const RADII = ['rounded-0', 'rounded-1', 'rounded-2', 'rounded-3', 'rounded-4', 'rounded-pill'];

    /**
     * @var list<string>
     */
    private const BORDERS = ['border-0', 'border', 'border-top border-bottom'];

    /**
     * @var list<string>
     */
    private const SHADOWS = ['shadow-none', 'shadow-sm', 'shadow', 'shadow-lg'];

    /**
     * @var list<string>
     */
    private const TEXT_ALIGNS = ['text-start', 'text-center', 'text-end'];

    /**
     * @var list<string>
     */
    private const HEADLINE_TAGS = ['h1', 'h2', 'h3', 'h4', 'p'];

    /**
     * @var list<string>
     */
    private const HEADLINE_SIZES = ['', 'display-5', 'display-6', 'fs-1', 'fs-2', 'fs-3', 'fs-4'];

    /**
     * @var list<string>
     */
    private const BUTTON_VARIANTS = [
        'btn-primary',
        'btn-outline-primary',
        'btn-secondary',
        'btn-outline-secondary',
        'btn-light',
        'btn-outline-light',
        'btn-dark',
        'btn-outline-dark',
        'btn-link',
    ];

    /**
     * @var list<string>
     */
    private const BUTTON_SIZES = ['', 'btn-sm', 'btn-lg'];

    /**
     * @var list<string>
     */
    private const ASPECT_RATIOS = [
        '',
        'ratio ratio-1x1',
        'ratio ratio-4x3',
        'ratio rhosono-ratio-4x5',
        'ratio ratio-16x9',
        'ratio ratio-21x9',
    ];

    /**
     * @var list<string>
     */
    private const OBJECT_FITS = ['object-fit-cover', 'object-fit-contain'];

    /**
     * @var list<string>
     */
    private const CARD_BACKGROUNDS = [
        '',
        'bg-transparent',
        'bg-body',
        'bg-white',
        'bg-light',
        'bg-body-tertiary',
        'bg-primary text-white',
        'bg-secondary text-white',
        'bg-dark text-white',
    ];

    /**
     * @var list<string>
     */
    private const CONTAINER_WIDTHS = [
        '',
        'container',
        'container-lg',
        'rhosono-container-narrow',
    ];

    /**
     * @var list<string>
     */
    private const OBJECT_POSITIONS = [
        '',
        'rhosono-pos-top',
        'rhosono-pos-center-top',
        'rhosono-pos-bottom',
        'rhosono-pos-left',
        'rhosono-pos-right',
    ];

    /**
     * @var list<string>
     */
    private const MEDIA_BLENDS = ['normal', 'multiply'];

    /**
     * @var list<string>
     */
    private const SLIDER_ARROWS = ['none', 'header', 'overlay'];

    /**
     * @var list<string>
     */
    private const SLIDER_STEPS = ['card', 'page'];

    /**
     * @var array<int|string, string>
     */
    private const GAP_REM_MAP = [
        '0' => '0rem',
        '1' => '0.25rem',
        '2' => '0.5rem',
        '3' => '1rem',
        '4' => '1.5rem',
        '5' => '3rem',
    ];

    /**
     * @param array<string, mixed> $values
     */
    public function normalizeStyle(array $values): NormalizedStyleStruct
    {
        $wrapperPadding = $this->pick($values['wrapperPadding'] ?? null, self::WRAPPER_PADDING, 'p-0');
        $wrapperPaddingY = $this->pick($values['wrapperPaddingY'] ?? null, self::WRAPPER_PADDING_Y, '');
        $cardPadding = $this->pick($values['cardPadding'] ?? null, self::CARD_PADDING, 'p-3');
        $gapLevel = $this->pickGapLevel($values['gap'] ?? null, '3');
        $background = $this->pick($values['background'] ?? null, self::BACKGROUNDS, 'bg-transparent');
        $cardBackground = $this->pick($values['cardBackground'] ?? null, self::CARD_BACKGROUNDS, '');
        $containerWidth = $this->pick($values['containerWidth'] ?? null, self::CONTAINER_WIDTHS, '');
        $borderRadius = $this->pick($values['borderRadius'] ?? null, self::RADII, 'rounded-3');
        $border = $this->pick($values['border'] ?? null, self::BORDERS, 'border-0');
        $shadow = $this->pick($values['shadow'] ?? null, self::SHADOWS, 'shadow-none');
        $textAlign = $this->pick($values['textAlign'] ?? null, self::TEXT_ALIGNS, 'text-start');
        $headlineTag = $this->pick($values['headlineTag'] ?? null, self::HEADLINE_TAGS, 'h2');
        $headlineSize = $this->pick($values['headlineSize'] ?? null, self::HEADLINE_SIZES, '');
        $primaryVariant = $this->pick($values['primaryButtonVariant'] ?? null, self::BUTTON_VARIANTS, 'btn-primary');
        $secondaryVariant = $this->pick($values['secondaryButtonVariant'] ?? null, self::BUTTON_VARIANTS, 'btn-outline-primary');
        $buttonSize = $this->pick($values['buttonSize'] ?? null, self::BUTTON_SIZES, '');
        $aspectRatio = $this->pick($values['aspectRatio'] ?? null, self::ASPECT_RATIOS, '');
        $objectFit = $this->pick($values['objectFit'] ?? null, self::OBJECT_FITS, 'object-fit-cover');
        $objectPosition = $this->pick($values['objectPosition'] ?? null, self::OBJECT_POSITIONS, '');
        $mediaBlend = $this->pick($values['mediaBlend'] ?? null, self::MEDIA_BLENDS, 'normal');
        $extraClasses = $this->sanitizeExtraClasses($values['extraClasses'] ?? null);
        $anchorId = $this->sanitizeAnchorId($values['anchorId'] ?? null);

        $wrapperClassList = array_filter([
            $wrapperPadding,
            $wrapperPaddingY,
            $background,
            $borderRadius,
            $border,
            $shadow,
            $textAlign,
            $extraClasses,
        ], static fn (string $part): bool => $part !== '');

        $cardClassList = array_filter([
            $cardPadding,
            $cardBackground,
            $borderRadius,
            $border,
            $shadow,
        ], static fn (string $part): bool => $part !== '');

        $primaryBtnClasses = trim('btn ' . $primaryVariant . ($buttonSize !== '' ? ' ' . $buttonSize : ''));
        $secondaryBtnClasses = trim('btn ' . $secondaryVariant . ($buttonSize !== '' ? ' ' . $buttonSize : ''));

        return new NormalizedStyleStruct(
            wrapperClasses: implode(' ', $wrapperClassList),
            cardClasses: implode(' ', $cardClassList),
            textAlignClass: $textAlign,
            borderRadiusClass: $borderRadius,
            gapGridClass: 'g-' . $gapLevel,
            gapFlexClass: 'gap-' . $gapLevel,
            aspectRatioClass: $aspectRatio,
            objectFitClass: $objectFit,
            headlineTag: $headlineTag,
            headlineSizeClass: $headlineSize,
            primaryButtonClasses: $primaryBtnClasses,
            secondaryButtonClasses: $secondaryBtnClasses,
            anchorId: $anchorId,
            isDarkSurface: \in_array($background, self::DARK_BACKGROUNDS, true),
            cardBackgroundClass: $cardBackground,
            cardPaddingClass: $cardPadding,
            isCardDarkSurface: \in_array($cardBackground, self::DARK_BACKGROUNDS, true),
            containerWidthClass: $containerWidth,
            objectPositionClass: $objectPosition,
            mediaBlendClass: $mediaBlend === 'multiply' ? 'rhosono-media-multiply' : '',
        );
    }

    /**
     * @param array<string, mixed> $values
     * @param list<string> $allowedModes
     */
    public function normalizeLayout(
        array $values,
        array $allowedModes,
        string $defaultMode,
        int $maxDesktopCols = 6,
    ): NormalizedLayoutStruct {
        $displayMode = $this->pick($values['displayMode'] ?? null, $allowedModes, $defaultMode);
        $colsMobile = $this->clampInt($values['colsMobile'] ?? null, 1, 2, 1);
        $colsTablet = $this->clampInt($values['colsTablet'] ?? null, 1, 5, 2);
        $colsDesktop = $this->clampInt($values['colsDesktop'] ?? null, 1, max(1, $maxDesktopCols), min(4, $maxDesktopCols));
        $sliderPeek = $this->toBool($values['sliderPeek'] ?? null, true);
        $sliderPeekFade = $sliderPeek && $this->toBool($values['sliderPeekFade'] ?? null, true);
        $sliderArrows = $this->pick($values['sliderArrows'] ?? null, self::SLIDER_ARROWS, 'header');
        $sliderDots = $this->toBool($values['sliderDots'] ?? null, false);
        $sliderLoop = $this->toBool($values['sliderLoop'] ?? null, false);
        $sliderStep = $this->pick($values['sliderStep'] ?? null, self::SLIDER_STEPS, 'card');
        $gapLevel = $this->pickGapLevel($values['gap'] ?? null, '3');

        $bsDesktopCols = min(6, $colsDesktop);
        $gridRowClasses = \sprintf('row row-cols-%d row-cols-md-%d row-cols-lg-%d g-%s', $colsMobile, $colsTablet, $bsDesktopCols, $gapLevel);

        $xsVar = $sliderPeek ? $colsMobile . '.3333' : (string) $colsMobile;
        $xsGap = $sliderPeek ? (string) $colsMobile : (string) max(0, $colsMobile - 1);
        $mdVar = $sliderPeek ? $colsTablet . '.3333' : (string) $colsTablet;
        $mdGap = $sliderPeek ? (string) $colsTablet : (string) max(0, $colsTablet - 1);
        $lgVar = $sliderPeek ? $colsDesktop . '.3333' : (string) $colsDesktop;
        $lgGap = $sliderPeek ? (string) $colsDesktop : (string) max(0, $colsDesktop - 1);
        $gapRem = self::GAP_REM_MAP[$gapLevel] ?? '1rem';

        $railCssVars = \sprintf(
            '--rhosono-cols-xs: %s; --rhosono-gaps-xs: %s; --rhosono-cols-md: %s; --rhosono-gaps-md: %s; --rhosono-cols-lg: %s; --rhosono-gaps-lg: %s; --rhosono-rail-gap: %s;',
            $xsVar,
            $xsGap,
            $mdVar,
            $mdGap,
            $lgVar,
            $lgGap,
            $gapRem,
        );

        return new NormalizedLayoutStruct(
            displayMode: $displayMode,
            gridRowClasses: $gridRowClasses,
            railCssVars: $railCssVars,
            colsMobile: $colsMobile,
            colsTablet: $colsTablet,
            colsDesktop: $colsDesktop,
            sliderPeek: $sliderPeek,
            sliderPeekFade: $sliderPeekFade,
            sliderArrows: $sliderArrows,
            sliderDots: $sliderDots,
            sliderLoop: $sliderLoop,
            sliderStep: $sliderStep,
        );
    }

    public function sanitizeAnchorId(mixed $value): string
    {
        if (!\is_string($value)) {
            return '';
        }

        $trimmed = trim($value);
        if ($trimmed === '' || preg_match('/^[a-zA-Z][a-zA-Z0-9_-]{0,47}$/', $trimmed) !== 1) {
            return '';
        }

        return $trimmed;
    }

    public function sanitizeExtraClasses(mixed $value): string
    {
        if (!\is_string($value)) {
            return '';
        }

        $tokens = preg_split('/\s+/', trim($value));
        if (!\is_array($tokens)) {
            return '';
        }

        $clean = [];
        foreach ($tokens as $token) {
            if ($token === '' || preg_match('/^[a-zA-Z0-9:_-]{1,64}$/', $token) !== 1) {
                continue;
            }
            $clean[] = $token;
            if (\count($clean) >= 12) {
                break;
            }
        }

        return implode(' ', $clean);
    }

    public function sanitizeUrl(mixed $value): string
    {
        if (!\is_string($value)) {
            return '';
        }

        $trimmed = trim($value);
        if ($trimmed === '') {
            return '';
        }

        if (str_starts_with($trimmed, '/') && !str_starts_with($trimmed, '//')) {
            return $trimmed;
        }

        if (str_starts_with($trimmed, '#')) {
            return $trimmed;
        }

        $scheme = parse_url($trimmed, \PHP_URL_SCHEME);
        if (\is_string($scheme) && \in_array(strtolower($scheme), ['http', 'https', 'mailto', 'tel'], true)) {
            return $trimmed;
        }

        return '';
    }

    /**
     * @param list<string> $allowed
     */
    private function pick(mixed $value, array $allowed, string $default): string
    {
        if (\is_string($value) && \in_array($value, $allowed, true)) {
            return $value;
        }

        return $default;
    }

    private function pickGapLevel(mixed $value, string $default): string
    {
        if (\is_int($value)) {
            $value = (string) $value;
        }

        if (\is_string($value) && isset(self::GAP_MAP[$value])) {
            return self::GAP_MAP[$value];
        }

        return $default;
    }

    private function clampInt(mixed $value, int $min, int $max, int $default): int
    {
        if (\is_int($value)) {
            $int = $value;
        } elseif (\is_string($value) && is_numeric($value)) {
            $int = (int) $value;
        } else {
            return $default;
        }

        return max($min, min($max, $int));
    }

    private function toBool(mixed $value, bool $default): bool
    {
        if (\is_bool($value)) {
            return $value;
        }

        return $default;
    }
}
