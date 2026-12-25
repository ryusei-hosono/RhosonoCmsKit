# Changelog

All notable changes to this project will be documented in this file.

## [1.2.0] - 2026-12-26

### Added

- Shared `sliderDrag` option (default `true`) enabling desktop mouse pointer-drag on horizontal rails with a `6px` drag threshold and post-drag click suppression.
- `RhosonoRailSlider` performance, accessibility, and RTL upgrades: `requestAnimationFrame`-throttled scroll updates, `IntersectionObserver` `.is-peek` dimming (no synchronous scroll reflows), RTL logical scroll handling, `Home`/`End` keyboard navigation, WCAG 2.2 `24x24px` pagination dots with `aria-current="true"` and localized `dotLabelTemplate` labels, WAI-ARIA carousel/slide region semantics across all 5 slider elements, and consistent overlay arrow support on all 5 sliders.
- [`docs/SLIDER_ARCHITECTURE.md`](docs/SLIDER_ARCHITECTURE.md) documenting why `RhosonoCmsKit` uses native CSS scroll snap and `RhosonoRailSlider` instead of `tiny-slider` or third-party JavaScript slider libraries.
- Code comments and PHPDocs guidelines in `CONTRIBUTING.md` (cross-referenced from `docs/AGENT_GUIDE.md`).

### Changed

- Replaced duplicated multi-line agent-notice blocks in `BootstrapStyleNormalizer`, `AbstractRhosonoCmsElementResolver`, and `services.yaml` with concise `@see` pointers while keeping `RhosonoCmsKit.php` as the single bootstrap entry-point pointer; removed redundant `MediaCardSourceProviderInterface::getLabel()` docblock.

## [1.1.0] - 2026-12-26

### Added

- Shared `cardBackground`, `containerWidth` (`container`, `container-lg`, `rhosono-container-narrow`), `objectPosition`, `mediaBlend` (`normal`, `multiply`), and `sliderStep` (`card`, `page`) options.
- `RhosonoRailSlider`: 1-card stepping default, keyboard `ArrowLeft`/`ArrowRight` navigation, `focusin` scroll-into-view, ARIA carousel attributes, `destroy()` cleanup, and `overscroll-behavior-inline: contain`.
- `RhosonoTabs`: configurable active/inactive button classes and shared header arrow forwarding via `rhosono:rail-step` / `rhosono:rail-state`.
- `rhosono-hero-split`: `4-8`/`8-4` variants, `bullets[]`, `mediaUrl`/`mediaOpenInNewTab`, `badgeUrl`/`badgePosition`, `kickerStyle` (`badge`/`plain`), `mobileMediaFirst`, `mediaEdgeToEdge`, `loadOriginalImage`, natural height when `aspectRatio` is empty, and `decoding="sync"` when `eagerLoad` is enabled.
- `rhosono-media-cards`: `MediaCardSourceProviderInterface` tagged extension point (`rhosono_cms_kit.media_card_source_provider`) with manual fallback, `cardStyle: 'tile'`, `mediaMaxHeight`, `headerLinkLabel`/`headerLinkUrl`/`headerLinkOpenInNewTab`, `showLinkArrow`, per-item `objectFit`/`mediaBlend`/`imageUrl`, missing-media placeholder, frameless card padding support, and responsive bento featured span (`>=576px`) + larger `sizes`.
- `rhosono-product-collection`: fixed `sliderArrows: 'header'` (for single and multi-tab rails), `headerLink*`, `footer*`, `footnote*`, `emptyMessage` + localized empty snippet, `tabsLayout` (`inline`/`below`), `requireCoverImage`, `fallbackToLatest`, and forwarded `objectFit` to `box.html.twig`.
- `rhosono-logo-strip`: `itemStyle` (`logo`/`link-tile`), `itemMinHeight`, `headerLink*`, `showLinkArrow`, multi-word wrapping, slider dots, and `colsTablet` max raised to `5`.
- `rhosono-process-steps`: slider dots, ARIA carousel attributes, `sliderStep`, and `containerWidth`.
- `rhosono-faq-accordion`: `allowHtml` (rendered with `sw_sanitize` while keeping `strip_tags()` for `FAQPage` JSON-LD), `accordionIcon` (`chevron`/`plus`), `split-media-right`/`split-media-left` with single or dual collage media + `mediaMobileFirst`, and per-item `open`, `linkLabel`, and `linkUrl`.
- `rhosono-reviews`: `primaryLinkOpenInNewTab`/`secondaryLinkOpenInNewTab` (default `false`), `aggregateScope` (`sales_channel`/`all`), `summaryLayout` (`inline`/`bar`), and locale-aware decimal formatting.
- `rhosono-cta-banner`: `dual` two-column info/CTA layout with `highlight*`, `secondaryKicker`/`secondaryHeadline`/`secondaryText`, `showDivider`, and `actionsLayout` (`inline`/`stacked`).

## [1.0.0] - 2026-12-26

### Added

- Initial public release targeting Shopware `~6.7.0` and PHP `>=8.2`.
- Agent-First documentation shipped in Composer dist packages (`docs/AGENT_GUIDE.md` and `docs/ELEMENT_CATALOG.md`), covering machine-readable slot config schemas, allowlisted Bootstrap 5 utilities, and upstream contribution guidance.
- Centralized `BootstrapStyleNormalizer` enforcing allowlisted Bootstrap 5 utility classes for padding (`p-0` to `p-5`, `py-*`), gaps (`g-0` to `g-5`), backgrounds, borders, radii, shadows, text alignment, aspect ratios, object fit, responsive columns, button styles, and headline tags/sizes.
- Shared 3-tab Administration configuration UI (`Content`, `Layout & Display Mode`, `Spacing & Style`) with human-readable labels showing exact Bootstrap 5 class names in parentheses.
- Eight modular CMS blocks and elements under the `Rhosono CMS Kit` category:
  - `rhosono-hero-split`
  - `rhosono-media-cards`
  - `rhosono-product-collection`
  - `rhosono-logo-strip`
  - `rhosono-process-steps`
  - `rhosono-faq-accordion` (native Bootstrap 5 collapse + optional `FAQPage` JSON-LD)
  - `rhosono-reviews`
  - `rhosono-cta-banner`
- System configuration option (`disabledBlocks`) to hide unused blocks in the CMS editor per shop.
- Three lazily loaded Storefront JavaScript plugins (`RhosonoRailSlider`, `RhosonoTabs`, `RhosonoMarquee`).
- Default `+0.3333` next-card peek width and `60%` opacity peek fade (`.is-peek`) on multi-card sliders, toggleable per element via `sliderPeek` and `sliderPeekFade`.
