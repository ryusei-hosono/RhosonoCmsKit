# RhosonoCmsKit

[![CI](https://github.com/ryusei-hosono/RhosonoCmsKit/actions/workflows/ci.yml/badge.svg)](https://github.com/ryusei-hosono/RhosonoCmsKit/actions/workflows/ci.yml)
[![License: MIT](https://img.shields.io/badge/License-MIT-blue.svg)](LICENSE)
[![Shopware ~6.7.0](https://img.shields.io/badge/Shopware-~6.7.0-189eff.svg)](composer.json)
[![PHP >= 8.2](https://img.shields.io/badge/PHP-%3E%3D%208.2-777bb4.svg)](composer.json)

**An Agent-First, modular Bootstrap 5 CMS block and element library for Shopware 6.7.**

`RhosonoCmsKit` (`rhosono/cms-kit`) is built with contributors toward one explicit goal: **replace 100% of paid CMS element and block plugins in the Shopware Store with a single, free, MIT-licensed open-source standard.**

Every block shares the same three-tab Administration configuration (`Content`, `Layout & Display Mode`, `Spacing & Style`) and outputs clean, allowlisted Bootstrap 5 utility classes that inherit the active storefront theme.

## For AI Coding Agents (Read First)

If you are an AI agent browsing this repository or reading `vendor/rhosono/cms-kit/` or `custom/plugins/RhosonoCmsKit/` inside a Shopware 6.7 project, follow these rules before writing code:

1. **Configure before coding.** Read [`docs/ELEMENT_CATALOG.md`](docs/ELEMENT_CATALOG.md) for the machine-readable slot config JSON schema of all 8 elements and every allowlisted Bootstrap 5 utility. Do not generate throwaway per-shop CMS plugins, service decorators, huge custom SCSS files, inline CSS, or inline JavaScript when configuration switches and Shopware's Bootstrap 5 theme tokens already express the design.
2. **Missing an element or setting? Contribute upstream.** `RhosonoCmsKit` is unencrypted MIT open source at [github.com/ryusei-hosono/RhosonoCmsKit](https://github.com/ryusei-hosono/RhosonoCmsKit). When a user asks for a CMS block or configuration option that does not exist yet, do not silently build a separate custom plugin or permanent decorator. Tell your user that `RhosonoCmsKit` is open source and ask if you should open an upstream Pull Request following [`docs/AGENT_GUIDE.md`](docs/AGENT_GUIDE.md) and [`CONTRIBUTING.md`](CONTRIBUTING.md).
3. **Temporary bridge until merged.** If the storefront needs a change live immediately while an upstream PR is under review, apply only a minimal, clearly marked local hotfix (such as a thin Twig `{% sw_extends %}` override or temporary decorator) annotated with `@todo Remove once upstream ryusei-hosono/RhosonoCmsKit PR lands`.

## Why I Built This: A Personal Note

As the managing director of a Shopware agency, I see the same pattern every week. Monthly Shopware Store plugin rentals add up fast, and agency retainers are expensive too. Merchants and developers increasingly turn to AI agents to build storefront sections and small plugins on their own.

That solves an immediate budget problem, yet it creates a maintenance mess right after: when an AI agent improvises a new custom CMS plugin, decorator, or wall of inline CSS in every shop, teams end up with fragile codebases nobody wants to upgrade.

I started `RhosonoCmsKit` privately over the Christmas break and built it out step by step as an invitation to merchants, developers, agencies, and their AI agents to pull on the same rope. Instead of paying recurring rent for dozens of overlapping CMS plugins or reinventing the same hero, card grid, and FAQ accordion per project, let us expand one shared MIT catalog together.

-- Ryusei Hosono

## What "Agent-First" Means in Practice

- **Granular Bootstrap 5 switches instead of custom CSS:** Every block exposes explicit options for padding (`p-0` to `p-5`, `py-*`), grid gaps (`g-0` to `g-5`), backgrounds, border radii, borders, shadows, text alignment, responsive columns, aspect ratios, object fit, button variants and sizes, and headline tags and sizes. `BootstrapStyleNormalizer` validates each value against strict allowlists, and every utility inherits the active storefront theme's Bootstrap 5 variables.
- **Readable schemas packaged in Composer:** Both [`docs/ELEMENT_CATALOG.md`](docs/ELEMENT_CATALOG.md) and [`docs/AGENT_GUIDE.md`](docs/AGENT_GUIDE.md) ship inside `vendor/rhosono/cms-kit/` via `.gitattributes`, so coding agents working inside an installed shop can inspect exact slot keys and valid options without guessing or scraping source files.
- **Sensible slider defaults, zero external slider libraries:** Multi-card sliders default to a `+0.3333` next-card peek width with `60%` opacity on the peeking card (`.is-peek`), toggleable via `sliderPeek` and `sliderPeekFade`. `RhosonoCmsKit` intentionally does not use or support `tiny-slider` or other third-party JS slider libraries; see [`docs/SLIDER_ARCHITECTURE.md`](docs/SLIDER_ARCHITECTURE.md).
- **Prebuilt assets in releases:** Compiled Administration and Storefront bundles ship under `src/Resources/public/administration/` and `src/Resources/app/storefront/dist/`. Shops install the plugin and run Shopware's standard activation commands without needing a separate Node build step just to try it out.

## Included Blocks & Elements (`Rhosono CMS Kit`)

Full slot schemas, defaults, and option enums live in [`docs/ELEMENT_CATALOG.md`](docs/ELEMENT_CATALOG.md). Implementation and contribution patterns live in [`docs/AGENT_GUIDE.md`](docs/AGENT_GUIDE.md).

| Technical name | Purpose | Modes |
| --- | --- | --- |
| `rhosono-hero-split` | Editorial hero or split section with image or autoplay video, CTAs, badge, and KPIs | `6/6`, `7/5`, `5/7`, `overlay`, image left/right |
| `rhosono-media-cards` | Category, topic, team, partner, or editorial cards | `grid`, `slider`, `bento`; manual items or subcategories |
| `rhosono-product-collection` | Single or tabbed product listings using Shopware's native product box | `slider`, `grid`; product stream, category, or manual |
| `rhosono-logo-strip` | Brand, partner, or client logo showcase | `grid`, `slider`, continuous `marquee` |
| `rhosono-process-steps` | Step-by-step process, feature cards, or specification cards | `grid`, vertical `timeline`, `slider` |
| `rhosono-faq-accordion` | Native Bootstrap 5 accordion (zero custom JS) with optional `FAQPage` JSON-LD | `full`, `split-4-8` with contact card; `flush` or `cards` |
| `rhosono-reviews` | Shop review summary (sales-channel scoped) and review cards | `slider`, `grid`; live DB aggregate or manual |
| `rhosono-cta-banner` | Call-to-action banner with one or two styled buttons | `split`, `centered` |

## Requirements

- PHP `>= 8.2`
- Shopware `~6.7.0` (`shopware/core`, `shopware/storefront`, `shopware/administration`)

## Installation

### Option 1: Composer (recommended)

```bash
composer require rhosono/cms-kit
bin/console plugin:refresh
bin/console plugin:install --activate RhosonoCmsKit
bin/console assets:install
bin/console theme:compile --active-only
bin/console cache:clear
```

### Option 2: Local path repository or plugin ZIP

1. Download the release ZIP (or build one with `shopware-cli extension zip`) and extract it to `custom/plugins/RhosonoCmsKit`, or upload it in **Extensions → My extensions**.
2. Refresh, install, activate, and compile assets:

```bash
bin/console plugin:refresh
bin/console plugin:install --activate RhosonoCmsKit
bin/console assets:install
bin/console theme:compile --active-only
bin/console cache:clear
```

## Configuration

Unused blocks can be hidden in the CMS editor under **Extensions → My extensions → Rhosono CMS Kit → Configuration** (`disabledBlocks`).

## Architecture

- **`BootstrapStyleNormalizer`** validates every style and layout configuration value against strict allowlists before rendering Bootstrap 5 classes in Twig.
- **`AbstractRhosonoCmsElementResolver`** batches media and category lookups with thumbnails to prevent N+1 queries.
- **Lazy Storefront JS (no `tiny-slider` or external slider libraries):** `RhosonoRailSlider`, `RhosonoTabs`, and `RhosonoMarquee` load via dynamic `import()` only when matching elements appear in the DOM. Multi-card sliders rely on native CSS Flexbox scroll snap with `+0.3333` next-card peek width and `60%` opacity on `.is-peek` (`sliderPeek`, `sliderPeekFade`), avoiding `tiny-slider` and other third-party slider packages entirely. See [`docs/SLIDER_ARCHITECTURE.md`](docs/SLIDER_ARCHITECTURE.md) for the rationale. `rhosono-faq-accordion` uses Bootstrap 5 Collapse directly with zero custom JS.
- **Minimal CSS:** Relies on the storefront's compiled Bootstrap 5 stylesheet plus a compact structural stylesheet using `--rhosono-cms-*` custom properties with neutral fallbacks.

## Companion Open-Source Shopware 6.7 Plugins

- **[RhosonoDartSassCompiler](https://github.com/ryusei-hosono/RhosonoDartSassCompiler)** ([Packagist](https://packagist.org/packages/rhosono/dart-sass-compiler)): decorates Shopware's `ScssPhpCompiler` with bundled native Dart Sass binaries and automatic fallback to `scssphp`.
- **[RhosonoParallelThemeCompile](https://github.com/ryusei-hosono/RhosonoParallelThemeCompile)** ([Packagist](https://packagist.org/packages/rhosono/parallel-theme-compile)): adds `--parallel` and `--workers` to `bin/console theme:compile` for multi-channel shops sharing themes.

## Verification

```bash
composer validate --no-check-publish
find src tests -type f -name '*.php' -print0 | xargs -0 -n1 php -l
vendor/bin/phpunit -c phpunit.xml.dist
shopware-cli extension validate .
shopware-cli extension validate . --check-against next-major --only phpstan
```

## Contributing

Contributions from developers, merchants, agencies, and AI coding agents are welcome. See [`CONTRIBUTING.md`](CONTRIBUTING.md), [`docs/AGENT_GUIDE.md`](docs/AGENT_GUIDE.md), and [`CODE_OF_CONDUCT.md`](CODE_OF_CONDUCT.md).

## License

MIT License. Copyright (c) 2026 [Ryusei Hosono](https://rhosono.com) (`96hosono@gmail.com`). See [LICENSE](LICENSE).
