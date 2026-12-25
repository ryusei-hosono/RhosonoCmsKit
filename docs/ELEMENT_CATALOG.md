# Element Catalog

Complete configuration reference for `rhosono/cms-kit` (`RhosonoCmsKit`) on Shopware 6.7. Use this document when assembling `cms_page`, `cms_section`, `cms_block`, or `cms_slot` records via the Shopware DAL (`cms_page.repository`), Admin API, migrations, or Administration UI.

All field names, allowlists, regexes, and defaults below match the PHP resolvers in `src/Content/Cms/DataResolver/`, `src/Content/Cms/Support/BootstrapStyleNormalizer.php`, and the Administration defaults in `src/Resources/app/administration/src/main.js` and `src/Resources/app/administration/src/module/sw-cms/shared/`.

## 1:1 Block-to-Element Convention

Every block registered by `RhosonoCmsKit` follows the same structure:

- Block `type`: `rhosono-<slug>`
- Block `category`: `rhosono-cms`
- Block `slots`: exactly one slot with `slot: "content"`
- Slot `type`: `rhosono-<slug>` (identical to the block type)
- Slot `config`: map of field names to `{ "source": "static", "value": <val> }`

Default block wrapper values registered in the Administration UI:

```json
{
  "marginTop": "24px",
  "marginBottom": "24px",
  "marginLeft": null,
  "marginRight": null,
  "sizingMode": "boxed"
}
```

### Summary of Included Blocks

| Slug / `type` | Display modes / variants | Dynamic data sources | Slider controls | Desktop cols |
| --- | --- | --- | --- | --- |
| `rhosono-hero-split` | `layoutVariant`: `6-6`, `7-5`, `5-7`, `overlay` | Media UUIDs (`media`, `videoMedia`, `posterMedia`) | No | n/a |
| `rhosono-media-cards` | `displayMode`: `grid`, `slider`, `bento` | Manual cards or active subcategories of `parentCategoryId` | Yes (header & overlay arrows, dots) | `1..6` |
| `rhosono-product-collection` | `displayMode`: `slider`, `grid` | Per-tab `product_stream`, `category`, or manual `productIds` | Yes (overlay arrows when not `none`, dots) | `1..6` |
| `rhosono-logo-strip` | `displayMode`: `grid`, `slider`, `marquee` | Media UUIDs per item | Partial (header arrows; no dots) | `1..8` |
| `rhosono-process-steps` | `displayMode`: `grid`, `timeline`, `slider` | Media UUIDs per step | Partial (header arrows; no dots) | `1..6` |
| `rhosono-faq-accordion` | `layoutVariant`: `full`, `split-4-8` | Static Q&A items + optional `FAQPage` JSON-LD | No | n/a |
| `rhosono-reviews` | `displayMode`: `slider`, `grid` | Shopware `product_review` aggregate/items + manual fallback | Yes (header arrows, dots) | `1..4` |
| `rhosono-cta-banner` | `bannerLayout`: `split`, `centered` | Static copy and URLs | No | n/a |

---

## Shared Style Options

All 8 elements pass their style fields through `BootstrapStyleNormalizer::normalizeStyle()`. Any unknown or malformed value falls back silently to the normalizer default.

| Field | Type | Allowed values | Normalizer default | Notes |
| --- | --- | --- | --- | --- |
| `wrapperPadding` | `string` | `p-0`, `p-1`, `p-2`, `p-3`, `p-4`, `p-5`, `p-2 p-md-4`, `p-3 p-lg-5` | `p-0` | Applied to outer `<section>` |
| `wrapperPaddingY` | `string` | `""`, `py-0`, `py-1`, `py-2`, `py-3`, `py-4`, `py-5`, `py-3 py-lg-5` | `""` | Optional vertical padding override |
| `cardPadding` | `string` | `p-0`, `p-1`, `p-2`, `p-3`, `p-4`, `p-5`, `p-2 p-md-4` | `p-3` | Applied to item cards where supported |
| `gap` | `string` \| `int` | `0`, `1`, `2`, `3`, `4`, `5`, `g-0`, `g-1`, `g-2`, `g-3`, `g-4`, `g-5` | `g-3` (level `3`) | Outputs `g-<n>` for grids, `gap-<n>` for flex, and `--rhosono-rail-gap` (`0rem`, `0.25rem`, `0.5rem`, `1rem`, `1.5rem`, `3rem`) for sliders |
| `background` | `string` | `bg-transparent`, `bg-body`, `bg-white`, `bg-light`, `bg-body-tertiary`, `bg-primary text-white`, `bg-secondary text-white`, `bg-dark text-white` | `bg-transparent` | Last 3 set `style.isDarkSurface = true` |
| `borderRadius` | `string` | `rounded-0`, `rounded-1`, `rounded-2`, `rounded-3`, `rounded-4`, `rounded-pill` | `rounded-3` | Applied to wrapper, cards, and media frames |
| `border` | `string` | `border-0`, `border`, `border-top border-bottom` | `border-0` | Applied to wrapper and cards |
| `shadow` | `string` | `shadow-none`, `shadow-sm`, `shadow`, `shadow-lg` | `shadow-none` | Applied to wrapper and cards |
| `textAlign` | `string` | `text-start`, `text-center`, `text-end` | `text-start` | Applied to outer `<section>` and footer links |
| `headlineTag` | `string` | `h1`, `h2`, `h3`, `h4`, `p` | `h2` | Semantic HTML element for the headline |
| `headlineSize` | `string` | `""`, `display-5`, `display-6`, `fs-1`, `fs-2`, `fs-3`, `fs-4` | `""` | Visual heading size utility |
| `primaryButtonVariant` | `string` | `btn-primary`, `btn-outline-primary`, `btn-secondary`, `btn-outline-secondary`, `btn-light`, `btn-outline-light`, `btn-dark`, `btn-outline-dark`, `btn-link` | `btn-primary` | Combined with `btn` and `buttonSize` |
| `secondaryButtonVariant` | `string` | Same allowlist as `primaryButtonVariant` | `btn-outline-primary` | Combined with `btn` and `buttonSize` |
| `buttonSize` | `string` | `""`, `btn-sm`, `btn-lg` | `""` | Applied to primary and secondary buttons |
| `aspectRatio` | `string` | `""`, `ratio ratio-1x1`, `ratio ratio-4x3`, `ratio rhosono-ratio-4x5`, `ratio ratio-16x9`, `ratio ratio-21x9` | `""` | `rhosono-ratio-4x5` sets `--bs-aspect-ratio: 125%` |
| `objectFit` | `string` | `object-fit-cover`, `object-fit-contain` | `object-fit-cover` | Applied to media images and videos |
| `extraClasses` | `string` | Whitespace-separated tokens matching `/^[a-zA-Z0-9:_-]{1,64}$/` | `""` | Max 12 valid tokens; invalid tokens are dropped silently |
| `anchorId` | `string` | Single token matching `/^[a-zA-Z][a-zA-Z0-9_-]{0,47}$/` | `""` | Sets HTML `id` on `<section>` |

### URL Sanitization

Every URL config field (`primaryUrl`, `secondaryUrl`, `footerUrl`, `contactUrl`, `ctaUrl`, `customUrl`, `url`, `primaryLinkUrl`, `secondaryLinkUrl`) passes through `BootstrapStyleNormalizer::sanitizeUrl()`:

- Allowed: relative paths starting with `/` (protocol-relative `//` is rejected), fragment anchors starting with `#`, and URLs with scheme `http`, `https`, `mailto`, or `tel`.
- Rejected values resolve to `""`.

---

## Shared Layout & Slider Options

Elements with repeating items (`rhosono-media-cards`, `rhosono-product-collection`, `rhosono-logo-strip`, `rhosono-process-steps`, `rhosono-reviews`) pass layout fields through `BootstrapStyleNormalizer::normalizeLayout()`.

Horizontal sliders use native CSS Flexbox scroll snap with `RhosonoRailSlider` rather than `tiny-slider` or any external slider library; see [SLIDER_ARCHITECTURE.md](SLIDER_ARCHITECTURE.md).

| Field | Type | Allowed values / range | Normalizer default | Notes |
| --- | --- | --- | --- | --- |
| `displayMode` | `string` | Element-specific allowlist (see per-element tables) | Element-specific | Invalid values fall back to the element default |
| `colsMobile` | `int` | `1..2` | `1` | Clamped; maps to `row-cols-<n>` and `--rhosono-cols-xs` |
| `colsTablet` | `int` | `1..4` | `2` | Clamped; maps to `row-cols-md-<n>` and `--rhosono-cols-md` |
| `colsDesktop` | `int` | `1..6` (`1..8` on `rhosono-logo-strip`, `1..4` on `rhosono-reviews`) | `min(4, maxDesktopCols)` | Clamped. Grid `row-cols-lg-*` caps at `6`; slider `--rhosono-cols-lg` supports up to `8` |
| `sliderPeek` | `bool` | `true`, `false` | `true` | When `true`, slider CSS vars add `+0.3333` visible columns so the next card peeks in (`1.3333`, `2.3333`, `3.3333`, etc.) |
| `sliderPeekFade` | `bool` | `true`, `false` | `true` | Forced to `false` when `sliderPeek` is `false`. Adds `.is-peek` (`opacity: var(--rhosono-cms-peek-opacity, 0.6)`) to partially visible edge cards |
| `sliderArrows` | `string` | `header`, `overlay`, `none` | `header` | See per-element notes below for template arrow placement |
| `sliderDots` | `bool` | `true`, `false` | `false` | Rendered by `rhosono-media-cards`, `rhosono-product-collection`, and `rhosono-reviews` |
| `sliderLoop` | `bool` | `true`, `false` | `false` | Passed to `RhosonoRailSlider` via `data-rhosono-rail-options` (no DOM cloning) |
| `sliderDrag` | `bool` | `true`, `false` | `true` | Enables desktop mouse pointer-drag (`pointerType === 'mouse'`, `6px` threshold, post-drag click suppression) in `RhosonoRailSlider` via `data-rhosono-rail-options` |

Templates also pass `dotLabelTemplate` in `data-rhosono-rail-options` (localized from the `rhosonoCmsKit.slider.goToSlide` snippet using `%index%` and `%total%` placeholders) so pagination dots carry translated `aria-label` strings.

How `sliderPeek` affects `--rhosono-cols-*` and `--rhosono-gaps-*`:

- `sliderPeek: true`: `--rhosono-cols-lg: <colsDesktop>.3333; --rhosono-gaps-lg: <colsDesktop>;` (same rule for `xs` and `md`).
- `sliderPeek: false`: `--rhosono-cols-lg: <colsDesktop>; --rhosono-gaps-lg: max(0, <colsDesktop> - 1);`.

---

## Theme CSS Custom Properties

Defined in `src/Resources/app/storefront/src/scss/base.scss` under `:root`. Override them in your theme SCSS to match brand colors or timing without editing plugin files.

| Variable | Default | Controls |
| --- | --- | --- |
| `--rhosono-cms-star-color` | `var(--bs-warning, #f59e0b)` | Filled star color in `rhosono-reviews` |
| `--rhosono-cms-star-bg` | `var(--bs-border-color, #d1d5db)` | Unfilled star background color in `rhosono-reviews` |
| `--rhosono-cms-scrim-end` | `rgba(15, 23, 42, 0.72)` | Bottom color stop of `.rhosono-hero-scrim` and `.rhosono-card-scrim` overlay gradients |
| `--rhosono-cms-marquee-duration` | `32s` | Animation loop duration for `rhosono-logo-strip` in `marquee` mode |
| `--rhosono-cms-peek-opacity` | `0.6` | Opacity of `.rhosono-rail__item.is-peek` edge cards when `sliderPeek` and `sliderPeekFade` are enabled |

Scoped runtime CSS variables emitted by templates (do not redefine globally):

- `--rhosono-cols-xs`, `--rhosono-gaps-xs`, `--rhosono-cols-md`, `--rhosono-gaps-md`, `--rhosono-cols-lg`, `--rhosono-gaps-lg`, `--rhosono-rail-gap` (rail slider track)
- `--rhosono-logo-height` (`rhosono-logo-strip` max logo height in `px`)
- `--rhosono-star-fill` (`rhosono-reviews` star fill percentage, `0%` to `100%`)

---

## Per-Element Reference

Where the Administration UI inserts a different initial value than the PHP resolver fallback (for omitted keys in raw DAL payloads), both defaults are listed.

### 1. `rhosono-hero-split`

Split hero section with text, optional CTA buttons, optional KPI row, and image or muted looping video. Also supports a full-width overlay layout with a bottom gradient scrim.

- Data source: static copy plus optional media UUIDs (`media`, `videoMedia`, `posterMedia`).
- If `videoMedia` is set, `<video autoplay muted loop playsinline preload="metadata">` renders instead of `media`; `poster` uses `posterMedia` if present, otherwise `media`.
- `eagerLoad: true` sets `loading="eager"` and `fetchpriority="high"` on the hero image.

| Field | Type | Allowed values | PHP default | Admin UI default |
| --- | --- | --- | --- | --- |
| `layoutVariant` | `string` | `6-6`, `7-5`, `5-7`, `overlay` | `6-6` | `6-6` |
| `mediaPosition` | `string` | `right`, `left` | `right` | `right` |
| `eagerLoad` | `bool` | `true`, `false` | `true` | `true` |
| `kicker` | `string` | Any text | `""` | `""` |
| `headline` | `string` | Any text | `""` | `""` |
| `text` | `string` | Plain text (`nl2br` rendered) | `""` | `""` |
| `primaryLabel` | `string` | Any text | `""` | `""` |
| `primaryUrl` | `string` | Sanitized URL | `""` | `""` |
| `secondaryLabel` | `string` | Any text | `""` | `""` |
| `secondaryUrl` | `string` | Sanitized URL | `""` | `""` |
| `badgeTitle` | `string` | Any text (split layouts) | `""` | `""` |
| `badgeSubtitle` | `string` | Any text (split layouts) | `""` | `""` |
| `imageAlt` | `string` | Any text (falls back to media alt or `headline`) | `""` | `""` |
| `media` | `string\|null` | Valid media UUID | `null` | `null` |
| `videoMedia` | `string\|null` | Valid media UUID | `null` | `null` |
| `posterMedia` | `string\|null` | Valid media UUID | `null` | `null` |
| `kpis` | `array` | List of `{ value, label }` (empty pairs ignored) | `[]` | `[]` |

Shared style overrides in Admin UI: `headlineTag: "h1"`, `aspectRatio: "ratio ratio-4x3"`. (`cardPadding` is not used by this template.)

Nested `kpis[]` item shape:

```json
{ "value": "48 h", "label": "Average dispatch" }
```

Copy-pasteable `cms_slot.config` payload:

```json
{
  "layoutVariant": { "source": "static", "value": "6-6" },
  "mediaPosition": { "source": "static", "value": "right" },
  "eagerLoad": { "source": "static", "value": true },
  "kicker": { "source": "static", "value": "New Season" },
  "headline": { "source": "static", "value": "Built for daily use" },
  "text": { "source": "static", "value": "Short summary explaining the main offer." },
  "primaryLabel": { "source": "static", "value": "Browse catalog" },
  "primaryUrl": { "source": "static", "value": "/catalog" },
  "secondaryLabel": { "source": "static", "value": "Learn more" },
  "secondaryUrl": { "source": "static", "value": "#details" },
  "badgeTitle": { "source": "static", "value": "In stock" },
  "badgeSubtitle": { "source": "static", "value": "Ships within 24 h" },
  "imageAlt": { "source": "static", "value": "Hero product scene" },
  "media": { "source": "static", "value": null },
  "videoMedia": { "source": "static", "value": null },
  "posterMedia": { "source": "static", "value": null },
  "kpis": {
    "source": "static",
    "value": [
      { "value": "15,000+", "label": "Orders shipped" },
      { "value": "4.8 / 5", "label": "Customer rating" }
    ]
  },
  "anchorId": { "source": "static", "value": "hero" },
  "wrapperPadding": { "source": "static", "value": "p-0" },
  "wrapperPaddingY": { "source": "static", "value": "" },
  "cardPadding": { "source": "static", "value": "p-3" },
  "gap": { "source": "static", "value": "g-3" },
  "background": { "source": "static", "value": "bg-transparent" },
  "borderRadius": { "source": "static", "value": "rounded-3" },
  "border": { "source": "static", "value": "border-0" },
  "shadow": { "source": "static", "value": "shadow-none" },
  "textAlign": { "source": "static", "value": "text-start" },
  "headlineTag": { "source": "static", "value": "h1" },
  "headlineSize": { "source": "static", "value": "" },
  "primaryButtonVariant": { "source": "static", "value": "btn-primary" },
  "secondaryButtonVariant": { "source": "static", "value": "btn-outline-primary" },
  "buttonSize": { "source": "static", "value": "" },
  "aspectRatio": { "source": "static", "value": "ratio ratio-4x3" },
  "objectFit": { "source": "static", "value": "object-fit-cover" },
  "extraClasses": { "source": "static", "value": "" }
}
```

---

### 2. `rhosono-media-cards`

Image/category cards rendered as a responsive Bootstrap grid, horizontal rail slider (with peek + fade), or 3-column bento grid.

- Data source modes (`sourceMode`):
  - `manual`: uses `items[]`, resolving `mediaId` and `categoryId` entities. If `title` is empty and `categoryId` resolves, uses the translated category name. If `mediaId` is empty, falls back to the category's media.
  - `subcategories`: ignores `items[]` and loads up to `maxItems` (`1..24`) active child categories of `parentCategoryId`, sorted by `name ASC`.
- In `bento` mode, cards always render with `cardStyle: "overlay"`, and the first card or any card with `featured: true` spans 2x2 columns at `>= 992px`.

| Field | Type | Allowed values | PHP default | Admin UI default |
| --- | --- | --- | --- | --- |
| `headline` | `string` | Any text | `""` | `""` |
| `subtitle` | `string` | Any text | `""` | `""` |
| `footerLabel` | `string` | Any text | `""` | `""` |
| `footerUrl` | `string` | Sanitized URL | `""` | `""` |
| `cardStyle` | `string` | `below`, `overlay`, `horizontal` | `below` | `below` |
| `sourceMode` | `string` | `manual`, `subcategories` | `manual` | `manual` |
| `parentCategoryId` | `string\|null` | Valid category UUID (for `subcategories`) | `null` | `null` |
| `maxItems` | `int` | `1..24` (clamped) | `8` | `8` |
| `items` | `array` | List of card objects (see below) | `[]` | `[]` |
| `displayMode` | `string` | `grid`, `slider`, `bento` | `grid` | `grid` |

Shared defaults overridden in Admin UI: `cardPadding: "p-0"`, `aspectRatio: "ratio ratio-4x3"`. Layout defaults: `colsMobile: 1`, `colsTablet: 2`, `colsDesktop: 4` (max `6`), `sliderPeek: true`, `sliderPeekFade: true`, `sliderArrows: "header"`, `sliderDots: false`, `sliderLoop: false`.

Nested `items[]` object shape:

```json
{
  "badge": "New",
  "title": "Outdoor Gear",
  "description": "Short teaser line.",
  "mediaId": null,
  "alt": "Outdoor Gear",
  "categoryId": null,
  "customUrl": "/outdoor",
  "ctaLabel": "Explore",
  "openInNewTab": false,
  "featured": false
}
```

Copy-pasteable `cms_slot.config` payload:

```json
{
  "headline": { "source": "static", "value": "Shop by category" },
  "subtitle": { "source": "static", "value": "" },
  "footerLabel": { "source": "static", "value": "View all categories" },
  "footerUrl": { "source": "static", "value": "/categories" },
  "cardStyle": { "source": "static", "value": "below" },
  "sourceMode": { "source": "static", "value": "manual" },
  "parentCategoryId": { "source": "static", "value": null },
  "maxItems": { "source": "static", "value": 8 },
  "items": {
    "source": "static",
    "value": [
      {
        "badge": "",
        "title": "Category A",
        "description": "Short description.",
        "mediaId": null,
        "alt": "Category A",
        "categoryId": null,
        "customUrl": "/category-a",
        "ctaLabel": "Open",
        "openInNewTab": false,
        "featured": true
      }
    ]
  },
  "displayMode": { "source": "static", "value": "grid" },
  "colsMobile": { "source": "static", "value": 1 },
  "colsTablet": { "source": "static", "value": 2 },
  "colsDesktop": { "source": "static", "value": 4 },
  "sliderPeek": { "source": "static", "value": true },
  "sliderPeekFade": { "source": "static", "value": true },
  "sliderArrows": { "source": "static", "value": "header" },
  "sliderDots": { "source": "static", "value": false },
  "sliderLoop": { "source": "static", "value": false },
  "anchorId": { "source": "static", "value": "" },
  "wrapperPadding": { "source": "static", "value": "p-0" },
  "wrapperPaddingY": { "source": "static", "value": "" },
  "cardPadding": { "source": "static", "value": "p-0" },
  "gap": { "source": "static", "value": "g-3" },
  "background": { "source": "static", "value": "bg-transparent" },
  "borderRadius": { "source": "static", "value": "rounded-3" },
  "border": { "source": "static", "value": "border-0" },
  "shadow": { "source": "static", "value": "shadow-none" },
  "textAlign": { "source": "static", "value": "text-start" },
  "headlineTag": { "source": "static", "value": "h2" },
  "headlineSize": { "source": "static", "value": "" },
  "primaryButtonVariant": { "source": "static", "value": "btn-primary" },
  "secondaryButtonVariant": { "source": "static", "value": "btn-outline-primary" },
  "buttonSize": { "source": "static", "value": "" },
  "aspectRatio": { "source": "static", "value": "ratio ratio-4x3" },
  "objectFit": { "source": "static", "value": "object-fit-cover" },
  "extraClasses": { "source": "static", "value": "" }
}
```

---

### 3. `rhosono-product-collection`

Single-list or tabbed product showcase rendering Shopware's standard `component/product/card/box.html.twig` in a slider or grid.

- Data source: each entry in `tabs[]` chooses its own `sourceType`:
  - `product_stream`: applies the dynamic product group referenced by `productStreamId` (uses `enrichCriteria()` when available, falling back to `buildFilters()` on older Shopware 6.7.x releases).
  - `category`: filters by `categoriesRo.id = categoryId`.
  - `manual`: loads the exact UUID list in `productIds` (does not apply `sorting` or `ProductAvailableFilter`).
- When `deduplicateVariants` is `true`, the resolver first queries `parentId = null`. If zero results match for `product_stream` or `category`, it retries filtering `displayGroup != null`.
- `respectCloseout` only filters closeout products when both the slot field AND `core.listing.hideCloseoutProductsWhenOutOfStock` are enabled.
- When `tabs[]` has more than one entry, tab buttons render and switch panels via the `RhosonoTabs` JS plugin.
- In `slider` mode, prev/next arrows render as overlay buttons whenever `sliderArrows != "none"`.

| Field | Type | Allowed values | PHP default | Admin UI default |
| --- | --- | --- | --- | --- |
| `headline` | `string` | Any text | `""` | `""` |
| `subtitle` | `string` | Any text | `""` | `""` |
| `boxLayout` | `string` | `standard`, `image`, `minimal` | `standard` | `standard` |
| `respectCloseout` | `bool` | `true`, `false` | `true` | `true` |
| `deduplicateVariants` | `bool` | `true`, `false` | `true` | `true` |
| `tabs` | `array` | List of tab objects (see below) | `[]` | `[]` |
| `displayMode` | `string` | `slider`, `grid` | `slider` | `slider` |

Shared defaults overridden in Admin UI: `cardPadding: "p-0"`. Layout defaults: `colsMobile: 1`, `colsTablet: 2`, `colsDesktop: 4` (max `6`), `sliderPeek: true`, `sliderPeekFade: true`, `sliderArrows: "header"`, `sliderDots: false`, `sliderLoop: false`. (`cardPadding`, `aspectRatio`, `objectFit`, and button options are hidden in the Admin UI for this element.)

Nested `tabs[]` object shape:

```json
{
  "key": "bestsellers",
  "label": "Bestsellers",
  "sourceType": "product_stream",
  "productStreamId": "01900000000000000000000000000001",
  "categoryId": null,
  "productIds": [],
  "sorting": "newest",
  "limit": 10
}
```

- `key`: sanitized with `sanitizeAnchorId()`; falls back to `tab-<1-based-index>`.
- `sourceType`: `product_stream` (default), `category`, or `manual`.
- `sorting`: `newest` (`releaseDate DESC`, `createdAt DESC`; default), `name_asc` (`name ASC`), or `cheapest` (`cheapestPrice ASC`). Ignored for `manual`.
- `limit`: clamped to `1..24` (default `10`).

Copy-pasteable `cms_slot.config` payload:

```json
{
  "headline": { "source": "static", "value": "Featured products" },
  "subtitle": { "source": "static", "value": "" },
  "boxLayout": { "source": "static", "value": "standard" },
  "respectCloseout": { "source": "static", "value": true },
  "deduplicateVariants": { "source": "static", "value": true },
  "tabs": {
    "source": "static",
    "value": [
      {
        "key": "new-arrivals",
        "label": "New arrivals",
        "sourceType": "product_stream",
        "productStreamId": null,
        "categoryId": null,
        "productIds": [],
        "sorting": "newest",
        "limit": 10
      }
    ]
  },
  "displayMode": { "source": "static", "value": "slider" },
  "colsMobile": { "source": "static", "value": 1 },
  "colsTablet": { "source": "static", "value": 2 },
  "colsDesktop": { "source": "static", "value": 4 },
  "sliderPeek": { "source": "static", "value": true },
  "sliderPeekFade": { "source": "static", "value": true },
  "sliderArrows": { "source": "static", "value": "header" },
  "sliderDots": { "source": "static", "value": false },
  "sliderLoop": { "source": "static", "value": false },
  "anchorId": { "source": "static", "value": "" },
  "wrapperPadding": { "source": "static", "value": "p-0" },
  "wrapperPaddingY": { "source": "static", "value": "" },
  "cardPadding": { "source": "static", "value": "p-0" },
  "gap": { "source": "static", "value": "g-3" },
  "background": { "source": "static", "value": "bg-transparent" },
  "borderRadius": { "source": "static", "value": "rounded-3" },
  "border": { "source": "static", "value": "border-0" },
  "shadow": { "source": "static", "value": "shadow-none" },
  "textAlign": { "source": "static", "value": "text-start" },
  "headlineTag": { "source": "static", "value": "h2" },
  "headlineSize": { "source": "static", "value": "" },
  "primaryButtonVariant": { "source": "static", "value": "btn-primary" },
  "secondaryButtonVariant": { "source": "static", "value": "btn-outline-primary" },
  "buttonSize": { "source": "static", "value": "" },
  "aspectRatio": { "source": "static", "value": "" },
  "objectFit": { "source": "static", "value": "object-fit-cover" },
  "extraClasses": { "source": "static", "value": "" }
}
```

---

### 4. `rhosono-logo-strip`

Partner, brand, or certification logos in a grid, horizontal rail slider, or continuous CSS marquee.

- Data source: `items[]` with optional media UUIDs. Entries where both `name` and resolved `media` are empty are skipped.
- In `marquee` mode, the track duplicates `items[]` (marking the second pass `aria-hidden="true"`), pauses on hover/focus, and disables animation under `prefers-reduced-motion: reduce`. Speed is controlled by `--rhosono-cms-marquee-duration` (default `32s`).
- In `slider` mode, the template renders `header` arrows only (no overlay arrows or dot pagination).
- `colsDesktop` accepts up to `8` (slider CSS var supports `8.3333` / `8`; grid `row-cols-lg-*` caps at `6`).

| Field | Type | Allowed values | PHP default | Admin UI default |
| --- | --- | --- | --- | --- |
| `headline` | `string` | Any text | `""` | `""` |
| `footerLabel` | `string` | Any text | `""` | `""` |
| `footerUrl` | `string` | Sanitized URL | `""` | `""` |
| `grayscaleHover` | `bool` | `true`, `false` | `false` | `true` |
| `logoMaxHeight` | `int` | `24..120` (clamped, px) | `48` | `48` |
| `items` | `array` | List of logo objects (see below) | `[]` | `[]` |
| `displayMode` | `string` | `grid`, `slider`, `marquee` | `grid` | `grid` |

Layout defaults differ between PHP fallback and Admin UI:

| Field | PHP fallback | Admin UI default |
| --- | --- | --- |
| `colsMobile` | `1` | `2` |
| `colsTablet` | `2` | `3` |
| `colsDesktop` | `4` | `6` |

Nested `items[]` object shape:

```json
{
  "name": "Partner Name",
  "mediaId": null,
  "url": "https://example.com",
  "openInNewTab": false
}
```

Copy-pasteable `cms_slot.config` payload:

```json
{
  "headline": { "source": "static", "value": "Brands we carry" },
  "footerLabel": { "source": "static", "value": "" },
  "footerUrl": { "source": "static", "value": "" },
  "grayscaleHover": { "source": "static", "value": true },
  "logoMaxHeight": { "source": "static", "value": 48 },
  "items": {
    "source": "static",
    "value": [
      {
        "name": "Partner A",
        "mediaId": null,
        "url": "https://example.com",
        "openInNewTab": true
      }
    ]
  },
  "displayMode": { "source": "static", "value": "grid" },
  "colsMobile": { "source": "static", "value": 2 },
  "colsTablet": { "source": "static", "value": 3 },
  "colsDesktop": { "source": "static", "value": 6 },
  "sliderPeek": { "source": "static", "value": true },
  "sliderPeekFade": { "source": "static", "value": true },
  "sliderArrows": { "source": "static", "value": "header" },
  "sliderDots": { "source": "static", "value": false },
  "sliderLoop": { "source": "static", "value": false },
  "anchorId": { "source": "static", "value": "" },
  "wrapperPadding": { "source": "static", "value": "p-0" },
  "wrapperPaddingY": { "source": "static", "value": "" },
  "cardPadding": { "source": "static", "value": "p-3" },
  "gap": { "source": "static", "value": "g-3" },
  "background": { "source": "static", "value": "bg-transparent" },
  "borderRadius": { "source": "static", "value": "rounded-3" },
  "border": { "source": "static", "value": "border-0" },
  "shadow": { "source": "static", "value": "shadow-none" },
  "textAlign": { "source": "static", "value": "text-start" },
  "headlineTag": { "source": "static", "value": "h2" },
  "headlineSize": { "source": "static", "value": "" },
  "primaryButtonVariant": { "source": "static", "value": "btn-primary" },
  "secondaryButtonVariant": { "source": "static", "value": "btn-outline-primary" },
  "buttonSize": { "source": "static", "value": "" },
  "aspectRatio": { "source": "static", "value": "" },
  "objectFit": { "source": "static", "value": "object-fit-cover" },
  "extraClasses": { "source": "static", "value": "" }
}
```

---

### 5. `rhosono-process-steps`

Numbered steps, badge pills, or media-led step cards in a grid, vertical timeline, or horizontal rail slider. Each step can include a key/value specification list with optional monospace styling.

- Data source: `steps[]` with optional media UUIDs. Steps where `title`, `text`, and `specs` are all empty are skipped.
- When `indicatorStyle` is `number` and a step's `badge` is empty, the resolver fills it automatically as zero-padded two-digit strings (`"01"`, `"02"`, etc.).
- In `slider` mode, the template renders `header` arrows only (no overlay arrows or dot pagination).

| Field | Type | Allowed values | PHP default | Admin UI default |
| --- | --- | --- | --- | --- |
| `headline` | `string` | Any text | `""` | `""` |
| `lead` | `string` | Any text | `""` | `""` |
| `indicatorStyle` | `string` | `number`, `pill`, `media`, `none` | `number` | `number` |
| `ctaLabel` | `string` | Any text | `""` | `""` |
| `ctaUrl` | `string` | Sanitized URL | `""` | `""` |
| `steps` | `array` | List of step objects (see below) | `[]` | `[]` |
| `displayMode` | `string` | `grid`, `timeline`, `slider` | `grid` | `grid` |

Shared defaults differing between PHP fallback and Admin UI:

| Field | PHP fallback | Admin UI default |
| --- | --- | --- |
| `colsDesktop` | `4` | `3` |
| `cardPadding` | `p-3` | `p-4` |
| `border` | `border-0` | `border` |
| `background` | `bg-transparent` | `bg-body` |

Nested `steps[]` object shape (including `specs[]`):

```json
{
  "badge": "",
  "title": "Measure and cut",
  "text": "Enter exact dimensions in the configurator.",
  "mediaId": null,
  "specs": [
    { "label": "Tolerance", "value": "+/- 0.5 mm", "monospace": true }
  ],
  "url": "/guide",
  "linkLabel": "Read guide"
}
```

Copy-pasteable `cms_slot.config` payload:

```json
{
  "headline": { "source": "static", "value": "How it works" },
  "lead": { "source": "static", "value": "From selection to delivery." },
  "indicatorStyle": { "source": "static", "value": "number" },
  "ctaLabel": { "source": "static", "value": "" },
  "ctaUrl": { "source": "static", "value": "" },
  "steps": {
    "source": "static",
    "value": [
      {
        "badge": "",
        "title": "Choose specs",
        "text": "Select size and finish.",
        "mediaId": null,
        "specs": [
          { "label": "Lead time", "value": "3-5 days", "monospace": false }
        ],
        "url": "",
        "linkLabel": ""
      }
    ]
  },
  "displayMode": { "source": "static", "value": "grid" },
  "colsMobile": { "source": "static", "value": 1 },
  "colsTablet": { "source": "static", "value": 2 },
  "colsDesktop": { "source": "static", "value": 3 },
  "sliderPeek": { "source": "static", "value": true },
  "sliderPeekFade": { "source": "static", "value": true },
  "sliderArrows": { "source": "static", "value": "header" },
  "sliderDots": { "source": "static", "value": false },
  "sliderLoop": { "source": "static", "value": false },
  "anchorId": { "source": "static", "value": "" },
  "wrapperPadding": { "source": "static", "value": "p-0" },
  "wrapperPaddingY": { "source": "static", "value": "" },
  "cardPadding": { "source": "static", "value": "p-4" },
  "gap": { "source": "static", "value": "g-3" },
  "background": { "source": "static", "value": "bg-body" },
  "borderRadius": { "source": "static", "value": "rounded-3" },
  "border": { "source": "static", "value": "border" },
  "shadow": { "source": "static", "value": "shadow-none" },
  "textAlign": { "source": "static", "value": "text-start" },
  "headlineTag": { "source": "static", "value": "h2" },
  "headlineSize": { "source": "static", "value": "" },
  "primaryButtonVariant": { "source": "static", "value": "btn-primary" },
  "secondaryButtonVariant": { "source": "static", "value": "btn-outline-primary" },
  "buttonSize": { "source": "static", "value": "" },
  "aspectRatio": { "source": "static", "value": "" },
  "objectFit": { "source": "static", "value": "object-fit-cover" },
  "extraClasses": { "source": "static", "value": "" }
}
```

---

### 6. `rhosono-faq-accordion`

Bootstrap 5 accordion supporting full-width and sidebar split (`col-lg-4` / `col-lg-8`) layouts, flush or card item styling, and automatic `FAQPage` JSON-LD output.

- Data source: static `items[]`. Items missing either `question` or `answer` are dropped.
- When `emitJsonLd` is `true` and at least one valid item exists, the resolver emits JSON-LD (`@type: "FAQPage"`) using `strip_tags()` on questions and answers and safe escaping flags (`JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT`).

| Field | Type | Allowed values | PHP default | Admin UI default |
| --- | --- | --- | --- | --- |
| `layoutVariant` | `string` | `full`, `split-4-8` | `full` | `full` |
| `accordionStyle` | `string` | `flush`, `cards` | `flush` | `flush` |
| `firstOpen` | `bool` | `true`, `false` | `true` | `true` |
| `allowMultiple` | `bool` | `true`, `false` | `false` | `false` |
| `emitJsonLd` | `bool` | `true`, `false` | `true` | `true` |
| `headline` | `string` | Any text | `""` | `""` |
| `lead` | `string` | Any text | `""` | `""` |
| `contactLabel` | `string` | Any text | `""` | `""` |
| `contactValue` | `string` | Any text | `""` | `""` |
| `contactUrl` | `string` | Sanitized URL | `""` | `""` |
| `items` | `array` | List of `{ question, answer }` | `[]` | `[]` |

Shared defaults overridden in Admin UI: `cardPadding: "p-0"`. (`cardPadding` and button options are hidden in the Admin UI.)

Copy-pasteable `cms_slot.config` payload:

```json
{
  "layoutVariant": { "source": "static", "value": "full" },
  "accordionStyle": { "source": "static", "value": "flush" },
  "firstOpen": { "source": "static", "value": true },
  "allowMultiple": { "source": "static", "value": false },
  "emitJsonLd": { "source": "static", "value": true },
  "headline": { "source": "static", "value": "Frequently asked questions" },
  "lead": { "source": "static", "value": "" },
  "contactLabel": { "source": "static", "value": "Need help?" },
  "contactValue": { "source": "static", "value": "support@example.com" },
  "contactUrl": { "source": "static", "value": "mailto:support@example.com" },
  "items": {
    "source": "static",
    "value": [
      {
        "question": "How long does shipping take?",
        "answer": "Orders placed before 14:00 leave the warehouse the same business day."
      }
    ]
  },
  "anchorId": { "source": "static", "value": "faq" },
  "wrapperPadding": { "source": "static", "value": "p-0" },
  "wrapperPaddingY": { "source": "static", "value": "" },
  "cardPadding": { "source": "static", "value": "p-0" },
  "gap": { "source": "static", "value": "g-3" },
  "background": { "source": "static", "value": "bg-transparent" },
  "borderRadius": { "source": "static", "value": "rounded-3" },
  "border": { "source": "static", "value": "border-0" },
  "shadow": { "source": "static", "value": "shadow-none" },
  "textAlign": { "source": "static", "value": "text-start" },
  "headlineTag": { "source": "static", "value": "h2" },
  "headlineSize": { "source": "static", "value": "" },
  "primaryButtonVariant": { "source": "static", "value": "btn-primary" },
  "secondaryButtonVariant": { "source": "static", "value": "btn-outline-primary" },
  "buttonSize": { "source": "static", "value": "" },
  "aspectRatio": { "source": "static", "value": "" },
  "objectFit": { "source": "static", "value": "object-fit-cover" },
  "extraClasses": { "source": "static", "value": "" }
}
```

---

### 7. `rhosono-reviews`

Aggregate star rating header paired with review cards in a horizontal rail slider or grid.

- Data source:
  - `aggregateSource`: `shopware` queries `AVG(points)` and `COUNT(*)` from `product_review` (`status = 1` and matching `sales_channel_id`), falling back to `fallbackRating` and `fallbackCount` when no reviews exist or the query fails. `manual` always uses the fallback fields.
  - `itemsSource`: `shopware` fetches up to `maxItems` (`1..18`) latest approved rows from `product_review`. If that returns zero rows (or `itemsSource` is `manual`), the resolver reads `reviews[]`.
- Star ratings render via CSS fill width (`--rhosono-star-fill`). Header links render with `target="_blank" rel="noopener noreferrer"`.
- In `slider` mode, the template renders `header` arrows and `sliderDots` (no overlay arrows).

| Field | Type | Allowed values | PHP default | Admin UI default |
| --- | --- | --- | --- | --- |
| `headline` | `string` | Any text | `""` | `""` |
| `subheading` | `string` | Any text | `""` | `""` |
| `showAggregate` | `bool` | `true`, `false` | `true` | `true` |
| `aggregateSource` | `string` | `shopware`, `manual` | `shopware` | `shopware` |
| `itemsSource` | `string` | `manual`, `shopware` | `manual` | `manual` |
| `fallbackRating` | `float` | `0.0..5.0` (clamped) | `0.0` | `4.8` |
| `fallbackCount` | `int` | `>= 0` (clamped) | `0` | `0` |
| `maxItems` | `int` | `1..18` (clamped) | `6` | `6` |
| `primaryLinkLabel` | `string` | Any text | `""` | `""` |
| `primaryLinkUrl` | `string` | Sanitized URL | `""` | `""` |
| `secondaryLinkLabel` | `string` | Any text | `""` | `""` |
| `secondaryLinkUrl` | `string` | Sanitized URL | `""` | `""` |
| `reviews` | `array` | List of review objects (see below) | `[]` | `[]` |
| `displayMode` | `string` | `slider`, `grid` | `slider` | `slider` |

Shared defaults differing between PHP fallback and Admin UI:

| Field | PHP fallback | Admin UI default |
| --- | --- | --- |
| `colsDesktop` | `4` (max `4`) | `3` (max `4`) |
| `cardPadding` | `p-3` | `p-4` |
| `border` | `border-0` | `border` |
| `background` | `bg-transparent` | `bg-body` |

Nested `reviews[]` object shape (entries where both `author` and `content` are empty are skipped; `rating` clamped to `0.0..5.0`):

```json
{
  "author": "Alex M.",
  "rating": 5,
  "title": "Solid build quality",
  "content": "Arrived well packaged and matched the dimensions.",
  "meta": "2026-12-01"
}
```

Copy-pasteable `cms_slot.config` payload:

```json
{
  "headline": { "source": "static", "value": "Customer reviews" },
  "subheading": { "source": "static", "value": "" },
  "showAggregate": { "source": "static", "value": true },
  "aggregateSource": { "source": "static", "value": "shopware" },
  "itemsSource": { "source": "static", "value": "manual" },
  "fallbackRating": { "source": "static", "value": 4.8 },
  "fallbackCount": { "source": "static", "value": 0 },
  "maxItems": { "source": "static", "value": 6 },
  "primaryLinkLabel": { "source": "static", "value": "" },
  "primaryLinkUrl": { "source": "static", "value": "" },
  "secondaryLinkLabel": { "source": "static", "value": "" },
  "secondaryLinkUrl": { "source": "static", "value": "" },
  "reviews": {
    "source": "static",
    "value": [
      {
        "author": "Alex M.",
        "rating": 5,
        "title": "Fast shipping",
        "content": "Clean finish and accurate sizing.",
        "meta": "Verified buyer"
      }
    ]
  },
  "displayMode": { "source": "static", "value": "slider" },
  "colsMobile": { "source": "static", "value": 1 },
  "colsTablet": { "source": "static", "value": 2 },
  "colsDesktop": { "source": "static", "value": 3 },
  "sliderPeek": { "source": "static", "value": true },
  "sliderPeekFade": { "source": "static", "value": true },
  "sliderArrows": { "source": "static", "value": "header" },
  "sliderDots": { "source": "static", "value": false },
  "sliderLoop": { "source": "static", "value": false },
  "anchorId": { "source": "static", "value": "" },
  "wrapperPadding": { "source": "static", "value": "p-0" },
  "wrapperPaddingY": { "source": "static", "value": "" },
  "cardPadding": { "source": "static", "value": "p-4" },
  "gap": { "source": "static", "value": "g-3" },
  "background": { "source": "static", "value": "bg-body" },
  "borderRadius": { "source": "static", "value": "rounded-3" },
  "border": { "source": "static", "value": "border" },
  "shadow": { "source": "static", "value": "shadow-none" },
  "textAlign": { "source": "static", "value": "text-start" },
  "headlineTag": { "source": "static", "value": "h2" },
  "headlineSize": { "source": "static", "value": "" },
  "primaryButtonVariant": { "source": "static", "value": "btn-primary" },
  "secondaryButtonVariant": { "source": "static", "value": "btn-outline-primary" },
  "buttonSize": { "source": "static", "value": "" },
  "aspectRatio": { "source": "static", "value": "" },
  "objectFit": { "source": "static", "value": "object-fit-cover" },
  "extraClasses": { "source": "static", "value": "" }
}
```

---

### 8. `rhosono-cta-banner`

Closing call-to-action banner with kicker badge, headline, body copy, and up to 2 buttons in either a split or centered layout.

- Data source: static copy and sanitized URLs. No database lookups or media associations.

| Field | Type | Allowed values | PHP default | Admin UI default |
| --- | --- | --- | --- | --- |
| `bannerLayout` | `string` | `split`, `centered` | `split` | `split` |
| `kicker` | `string` | Any text | `""` | `""` |
| `headline` | `string` | Any text | `""` | `""` |
| `text` | `string` | Plain text (`nl2br` rendered) | `""` | `""` |
| `primaryLabel` | `string` | Any text | `""` | `""` |
| `primaryUrl` | `string` | Sanitized URL | `""` | `""` |
| `secondaryLabel` | `string` | Any text | `""` | `""` |
| `secondaryUrl` | `string` | Sanitized URL | `""` | `""` |

Shared defaults differing between PHP fallback and Admin UI:

| Field | PHP fallback | Admin UI default |
| --- | --- | --- |
| `wrapperPadding` | `p-0` | `p-4` |
| `background` | `bg-transparent` | `bg-body-tertiary` |
| `borderRadius` | `rounded-3` | `rounded-4` |

Copy-pasteable `cms_slot.config` payload:

```json
{
  "bannerLayout": { "source": "static", "value": "split" },
  "kicker": { "source": "static", "value": "Ready to start?" },
  "headline": { "source": "static", "value": "Talk to our team" },
  "text": { "source": "static", "value": "Send us your requirements and get a quote within one business day." },
  "primaryLabel": { "source": "static", "value": "Request quote" },
  "primaryUrl": { "source": "static", "value": "/contact" },
  "secondaryLabel": { "source": "static", "value": "Browse FAQ" },
  "secondaryUrl": { "source": "static", "value": "#faq" },
  "anchorId": { "source": "static", "value": "cta" },
  "wrapperPadding": { "source": "static", "value": "p-4" },
  "wrapperPaddingY": { "source": "static", "value": "" },
  "cardPadding": { "source": "static", "value": "p-3" },
  "gap": { "source": "static", "value": "g-3" },
  "background": { "source": "static", "value": "bg-body-tertiary" },
  "borderRadius": { "source": "static", "value": "rounded-4" },
  "border": { "source": "static", "value": "border-0" },
  "shadow": { "source": "static", "value": "shadow-none" },
  "textAlign": { "source": "static", "value": "text-start" },
  "headlineTag": { "source": "static", "value": "h2" },
  "headlineSize": { "source": "static", "value": "" },
  "primaryButtonVariant": { "source": "static", "value": "btn-primary" },
  "secondaryButtonVariant": { "source": "static", "value": "btn-outline-primary" },
  "buttonSize": { "source": "static", "value": "" },
  "aspectRatio": { "source": "static", "value": "" },
  "objectFit": { "source": "static", "value": "object-fit-cover" },
  "extraClasses": { "source": "static", "value": "" }
}
```
