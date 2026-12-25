# Changelog

All notable changes to this project will be documented in this file.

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
