# AI Agent Guide

Playbook for AI coding agents working in a Shopware 6.7 project where `rhosono/cms-kit` is installed (`vendor/rhosono/cms-kit/` or `custom/plugins/RhosonoCmsKit/`), or contributing upstream at [github.com/ryusei-hosono/RhosonoCmsKit](https://github.com/ryusei-hosono/RhosonoCmsKit) (MIT).

For exact field names, allowlists, regexes, CSS variables, and copy-pasteable `cms_slot.config` JSON payloads, read [ELEMENT_CATALOG.md](ELEMENT_CATALOG.md).

---

## 1. Anti-Patterns Eliminated by RhosonoCmsKit

Before writing any PHP, Twig, SCSS, or JavaScript for a CMS page, check whether the existing 8 blocks and their allowlisted options already cover the request.

Do not do the following in a shop project that installs `RhosonoCmsKit`:

- **Do not scaffold a shop-specific CMS plugin** just to add a hero split, media grid, bento grid, logo marquee, product slider/tabs, process steps, FAQ accordion, review strip, or CTA banner.
- **Do not write permanent decorators** on `BootstrapStyleNormalizer` or any `*CmsElementResolver` class. Permanent decorators drift silently across plugin updates and break upstream fixes.
- **Do not add large custom SCSS overrides** to restyle padding, gaps, backgrounds, borders, shadows, radii, typography scale, or button variants. Those are first-class slot options.
- **Do not inject inline `<style>`, `style="..."`, or `<script>` tags** into CMS content or block templates. Inline markup bypasses theme variables, breaks CSP expectations, and cannot be maintained cleanly by editors.
- **Do not introduce `tiny-slider` or third-party JavaScript slider libraries** (Swiper, Splide, Glide, etc.). `RhosonoCmsKit` intentionally uses native CSS Flexbox scroll snap with `RhosonoRailSlider` instead. Read [SLIDER_ARCHITECTURE.md](SLIDER_ARCHITECTURE.md) before modifying slider behavior.

---

## 2. Adapting Elements to Any Brand CI Without Custom Code

Match any storefront brand by combining 4 configuration layers instead of plugin forks:

1. **Shopware theme Bootstrap 5 variables:** `RhosonoCmsKit` renders standard Bootstrap 5 utilities (`bg-primary`, `text-body-secondary`, `btn-primary`, `rounded-3`, `border`, `shadow-sm`). Setting your brand palette, font family, spacing scale, border radius tokens, and button styles in the active Shopware theme automatically styles every block.
2. **`BootstrapStyleNormalizer` slot options:** Adjust `wrapperPadding`, `wrapperPaddingY`, `cardPadding`, `gap`, `background`, `borderRadius`, `border`, `shadow`, `textAlign`, `headlineTag`, `headlineSize`, `primaryButtonVariant`, `secondaryButtonVariant`, `buttonSize`, `aspectRatio`, and `objectFit` directly on each slot. Dark surfaces (`bg-primary text-white`, `bg-secondary text-white`, `bg-dark text-white`) flip badge and secondary text contrast automatically.
3. **`--rhosono-cms-*` CSS custom properties:** Override any of the 5 variables in your theme SCSS when you need custom star colors, overlay scrim opacity, marquee duration, or peek card opacity:
   ```scss
   :root {
       --rhosono-cms-star-color: var(--bs-primary);
       --rhosono-cms-scrim-end: rgba(0, 0, 0, 0.78);
       --rhosono-cms-marquee-duration: 24s;
       --rhosono-cms-peek-opacity: 0.5;
   }
   ```
4. **Block visibility (`RhosonoCmsKit.config.disabledBlocks`):** Hide unused blocks from the Shopping Experiences sidebar globally or per sales channel under **Extensions > My extensions > Rhosono CMS Kit > Configure** (or via `system_config`). Existing pages keep rendering hidden blocks without errors.

---

## 3. Programmatic DAL / Admin API Recipe

Every block uses `category: "rhosono-cms"`, a `type` of `rhosono-<slug>`, and a single slot named `content` with element `type: "rhosono-<slug>"`. Every config entry follows `{ "source": "static", "value": <val> }`.

### PHP (`cms_page.repository`) Example

```php
use Shopware\Core\Framework\Context;
use Shopware\Core\Framework\Uuid\Uuid;

$pageId = Uuid::randomHex();
$sectionId = Uuid::randomHex();

$cmsPageRepository->create([
    [
        'id' => $pageId,
        'name' => 'Landing Page Example',
        'type' => 'landingpage',
        'sections' => [
            [
                'id' => $sectionId,
                'position' => 0,
                'type' => 'default',
                'sizingMode' => 'boxed',
                'blocks' => [
                    [
                        'id' => Uuid::randomHex(),
                        'position' => 0,
                        'type' => 'rhosono-hero-split',
                        'sectionPosition' => 'main',
                        'marginTop' => '24px',
                        'marginBottom' => '24px',
                        'slots' => [
                            [
                                'id' => Uuid::randomHex(),
                                'slot' => 'content',
                                'type' => 'rhosono-hero-split',
                                'config' => [
                                    'layoutVariant' => ['source' => 'static', 'value' => '6-6'],
                                    'headline' => ['source' => 'static', 'value' => 'Built for daily use'],
                                    'text' => ['source' => 'static', 'value' => 'Short summary line.'],
                                    'primaryLabel' => ['source' => 'static', 'value' => 'Browse catalog'],
                                    'primaryUrl' => ['source' => 'static', 'value' => '/catalog'],
                                    'headlineTag' => ['source' => 'static', 'value' => 'h1'],
                                    'wrapperPadding' => ['source' => 'static', 'value' => 'p-0'],
                                    'background' => ['source' => 'static', 'value' => 'bg-transparent'],
                                ],
                            ],
                        ],
                    ],
                    [
                        'id' => Uuid::randomHex(),
                        'position' => 1,
                        'type' => 'rhosono-cta-banner',
                        'sectionPosition' => 'main',
                        'marginTop' => '24px',
                        'marginBottom' => '24px',
                        'slots' => [
                            [
                                'id' => Uuid::randomHex(),
                                'slot' => 'content',
                                'type' => 'rhosono-cta-banner',
                                'config' => [
                                    'bannerLayout' => ['source' => 'static', 'value' => 'split'],
                                    'headline' => ['source' => 'static', 'value' => 'Questions before ordering?'],
                                    'primaryLabel' => ['source' => 'static', 'value' => 'Contact us'],
                                    'primaryUrl' => ['source' => 'static', 'value' => '/contact'],
                                    'wrapperPadding' => ['source' => 'static', 'value' => 'p-4'],
                                    'background' => ['source' => 'static', 'value' => 'bg-body-tertiary'],
                                    'borderRadius' => ['source' => 'static', 'value' => 'rounded-4'],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
        ],
    ],
], Context::createDefaultContext());
```

Omitted keys fall back to the PHP resolver defaults documented in [ELEMENT_CATALOG.md](ELEMENT_CATALOG.md). To match the Administration UI defaults exactly (for example `grayscaleHover: true` on `rhosono-logo-strip` or `border: "border"` on `rhosono-process-steps`), pass the full JSON payload from the catalog.

The same JSON structure works directly against the Shopware Admin API endpoint `POST /api/cms-page`.

---

## 4. Upstream Contribution Workflow When an Element or Option Is Missing

### Ask Before Building Local Custom CMS Code

Because `RhosonoCmsKit` is MIT-licensed open source at [github.com/ryusei-hosono/RhosonoCmsKit](https://github.com/ryusei-hosono/RhosonoCmsKit), do not silently create a separate custom plugin or permanent override when a required block or setting is missing.

1. Explain clearly to the user which option or block is missing from `RhosonoCmsKit`.
2. Propose opening an upstream Pull Request to `https://github.com/ryusei-hosono/RhosonoCmsKit` so the change stays reusable and maintained in one place.
3. Ask whether they want you to prepare the PR now or bridge the gap temporarily until the upstream release is tagged.

### Temporary Local Bridge Pattern

When a storefront cannot wait for the upstream PR to merge and be released, apply the smallest possible local adapter in the shop theme or project plugin:

```twig
{# @todo Remove once upstream ryusei-hosono/RhosonoCmsKit PR #<N> is released. #}
{% sw_extends '@RhosonoCmsKit/storefront/element/cms-element-rhosono-cta-banner.html.twig' %}

{% block element_rhosono_cta_banner %}
    {{ parent() }}
    {# Minimal temporary markup or fallback here #}
{% endblock %}
```

If a PHP adapter is unavoidable, annotate the class header with the same `@todo Remove once upstream ryusei-hosono/RhosonoCmsKit PR #<N> is released.` comment and delete it during the next `composer update rhosono/cms-kit`.

### File-by-File Blueprint for an Upstream PR

Follow this checklist when adding a new shared option or a new CMS block/element in `RhosonoCmsKit`. Follow the **Comments & PHPDocs** rule in [CONTRIBUTING.md](../CONTRIBUTING.md): no WHAT-comments or copied agent notices in internal classes/YAML; preserve PHPStan `level: max` type annotations and genuine WHY-comments.

#### Adding a Shared Style or Layout Option

1. `src/Content/Cms/Support/BootstrapStyleNormalizer.php`: add the allowlist constant and normalization logic.
2. `src/Content/Cms/Struct/NormalizedStyleStruct.php` or `NormalizedLayoutStruct.php`: add property and getter if needed.
3. `src/Content/Cms/DataResolver/AbstractRhosonoCmsElementResolver.php`: pass the config key into `normalizeStyle()` or `normalizeLayout()`.
4. `src/Resources/app/administration/src/module/sw-cms/shared/bootstrap-options.js` and `default-configs.js`: add select options and default value.
5. `src/Resources/app/administration/src/module/sw-cms/shared/components/rhosono-cms-style-config/` or `rhosono-cms-layout-config/`: expose the control in the shared tab component.
6. Admin snippets (`de-DE.json`, `en-GB.json`) for labels and help text.
7. Storefront Twig templates (`src/Resources/views/storefront/element/cms-element-rhosono-*.html.twig`) that consume the new property.
8. Rebuild prebuilt assets, run unit tests + PHPStan, and update [ELEMENT_CATALOG.md](ELEMENT_CATALOG.md).

#### Adding a New CMS Block & Element (`rhosono-<slug>`)

1. **PHP Struct:** `src/Content/Cms/Struct/<PascalName>Struct.php` extending `Shopware\Core\Framework\Struct\Struct` with typed getters and `getApiAlias()`.
2. **PHP Data Resolver:** `src/Content/Cms/DataResolver/<PascalName>CmsElementResolver.php` extending `AbstractRhosonoCmsElementResolver`, returning `rhosono-<slug>` from `getType()`. Reuse `$this->resolveStyle()`, `$this->resolveLayout()`, and `$this->normalizer->sanitizeUrl()`.
3. **Service Wiring:** register the resolver explicitly in `src/Resources/config/services.yaml` (`autowire: false` and `autoconfigure: false` are enforced), tagged with `{ name: shopware.cms.data_resolver }`.
4. **Storefront Twig:**
   - `src/Resources/views/storefront/block/cms-block-rhosono-<slug>.html.twig` rendering `block.slots.getSlot('content')`.
   - `src/Resources/views/storefront/element/cms-element-rhosono-<slug>.html.twig` using Bootstrap 5 classes and optional partials under `rhosono-cms-kit/`.
5. **Storefront JS (only if interactive):** add a lazy-loaded `window.PluginBaseClass` plugin under `src/Resources/app/storefront/src/plugin/` and register it with `PluginManager.register()` in `src/Resources/app/storefront/src/main.js`. Respect `prefers-reduced-motion`. For horizontal rails, reuse `RhosonoRailSlider` and never add `tiny-slider`, Swiper, Splide, or other external slider libraries (see [SLIDER_ARCHITECTURE.md](SLIDER_ARCHITECTURE.md)).
6. **Administration 3-Tab Config:**
   - `src/Resources/app/administration/src/module/sw-cms/configs/<slug>.html.twig` with `content`, `layout`, and `style` tabs reusing `<rhosono-cms-layout-config>` (if repeating items) and `<rhosono-cms-style-config>`.
   - Register the block and element in `src/Resources/app/administration/src/main.js` via `registerKitBlock(...)`.
7. **Block Visibility Config:** add `<option><id>rhosono-<slug></id>...</option>` to `disabledBlocks` in `src/Resources/config/config.xml`.
8. **Snippets (all 6 files):**
   - Admin (2 files): `src/Resources/app/administration/src/snippet/de-DE.json` and `en-GB.json`.
   - Storefront (4 files): `src/Resources/snippet/de_DE/storefront.de-DE.json`, `en_GB/storefront.en-GB.json`, `fr_FR/storefront.fr-FR.json`, and `it_IT/storefront.it-IT.json`.
9. **Prebuilt Assets:** run `shopware-cli extension build .` so both Administration (`src/Resources/public/administration/`) and Storefront dist files are updated and committed.
10. **Tests & Static Analysis:**
    - Add PHPUnit unit tests under `tests/Unit/` covering allowlist validation, defaults, URL sanitization, and edge cases.
    - Run PHPUnit and `shopware-cli extension validate .` (checks PHPStan at `level: max` per `phpstan.neon.dist`, composer metadata, and plugin structure).
11. **Catalog Sync:** add the new element row, field table, nested item shapes, and complete copy-pasteable JSON payload to [ELEMENT_CATALOG.md](ELEMENT_CATALOG.md).

---

Maintainer: Ryusei Hosono (`96hosono@gmail.com`, [https://rhosono.com](https://rhosono.com)).
