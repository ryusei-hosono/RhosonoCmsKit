# Slider Architecture Decision

`RhosonoCmsKit` intentionally does not use or support `tiny-slider` or any third-party JavaScript slider library (such as Swiper, Splide, or Glide). All horizontal rails across `rhosono-media-cards`, `rhosono-product-collection`, `rhosono-logo-strip`, `rhosono-process-steps`, and `rhosono-reviews` use native CSS Flexbox scroll snap paired with a single lazy-loaded enhancement plugin, `RhosonoRailSlider` (`src/Resources/app/storefront/src/plugin/rhosono-rail-slider.plugin.js`).

This decision applies to all `RhosonoCmsKit` blocks and contributors.

## Summary

| Concern | Third-party JS sliders (`tiny-slider`, Swiper, Splide) | Native CSS Scroll Snap + `RhosonoRailSlider` |
| --- | --- | --- |
| Extra JS bundle | Loads a full slider library into every page that uses it | Small, lazy-loaded `PluginBaseClass` loaded via dynamic `import()` |
| Maintenance status | Shopware's bundled `tiny-slider` (`2.9.4`) stopped upstream releases in 2021 | Maintained inside this repository with zero external slider dependencies |
| Initial layout / CLS | Wraps DOM nodes at runtime and writes inline pixel widths after hydration | Exact card widths and `+0.3333` peek render immediately from CSS |
| Touch and trackpad | JS touch listeners can fight OS inertia or diagonal scrolling | Native browser `overflow-x: auto` with `scroll-snap-type: x mandatory` |
| Product card integrity | Seamless-loop cloning duplicates forms, IDs, and event bindings | No DOM cloning; loop wraps between start and end positions |
| Accessibility | Often requires workarounds for focus, target sizes, and nested roles | Built for WAI-ARIA APG carousel semantics, WCAG 2.2 / BFSG, and RTL |

## Reasons Behind This Decision

### 1. Extra JS Payload and Upgrade Weight

Bundling an external carousel library ships thousands of lines of JavaScript that duplicate scrolling behavior browsers already implement in native code. It also ties plugin updates to third-party release cycles, bundler quirks, and breaking changes across Shopware major versions.

### 2. Shopware's `tiny-slider` (`2.9.4`) Is Unmaintained

Shopware 6 still ships `tiny-slider` `2.9.4` in core for backward compatibility with `BaseSliderPlugin` and `ProductSliderPlugin`, but upstream `tiny-slider` development stopped in 2021. Shopware itself has to carry `patch-package` patches at build time to keep it working. Depending on `tiny-slider` would lock `RhosonoCmsKit` onto an unmaintained dependency that we cannot fix cleanly upstream. `RhosonoCmsKit` declines to depend on or support `tiny-slider`.

### 3. Zero Cumulative Layout Shift (CLS)

JavaScript-driven sliders like `tiny-slider` mutate the DOM on initialization by wrapping tracks in generated containers (such as `.tns-outer` and `.tns-slider`) and computing inline pixel widths after JavaScript executes. Before hydration finishes, cards flash at the wrong size or jump horizontally.

In `RhosonoCmsKit`, card sizing happens purely in CSS (`src/Resources/app/storefront/src/scss/base.scss`):

```scss
.rhosono-rail {
    display: flex;
    gap: var(--rhosono-rail-gap);
    overflow-x: auto;
    overscroll-behavior-inline: contain;
    scroll-snap-type: x mandatory;

    &__item {
        --rhosono-gap-total: calc(var(--rhosono-rail-gap) * var(--rhosono-gaps));
        flex: 0 0 calc((100% - var(--rhosono-gap-total)) / var(--rhosono-cols));
        min-width: 0;
        scroll-snap-align: start;
    }
}
```

When `sliderPeek` is enabled (the default), `BootstrapStyleNormalizer` emits `--rhosono-cols-*` as `n.3333` (for example `1.3333` on mobile, `2.3333` on tablet, `3.3333` or `4.3333` on desktop) and `--rhosono-gaps-*` as `n`. The browser renders the exact card width and the `+0.3333` next-card peek on first paint before any JavaScript loads, producing zero CLS from slider initialization.

### 4. Trackpad, Scrollpad, and Mobile Touch Ergonomics

Using native `overflow-x: auto`, `scroll-snap-type: x mandatory`, and `overscroll-behavior-inline: contain` lets the operating system and browser handle scrolling directly:

- Full native inertia and momentum on iOS, Android, and laptop trackpads or scrollpads.
- No JavaScript touch-event hijacking or diagonal scroll locks when users scroll vertically down a page.
- `overscroll-behavior-inline: contain` prevents horizontal scroll gestures inside a rail from triggering accidental browser back-swipe or forward-swipe navigation.

### 5. Mouse, Keyboard, and WCAG 2.2 / BFSG Accessibility

`RhosonoRailSlider` layers progressive enhancement on top of the native scroll container:

- **Exact `card` and `page` stepping (`sliderStep`):** Measures actual slide pitch from `offsetLeft` differences between adjacent slides (with width plus gap fallback) so stepping by one card or one full visible page lands cleanly on snap points in both LTR and RTL layouts.
- **Optional desktop mouse pointer-drag (`sliderDrag`, default `true`):** Adds `is-draggable` (`cursor: grab`) and handles pointer dragging exclusively when `event.pointerType === 'mouse'` and `event.button === 0`, ignoring interactive controls (`button`, `input`, `textarea`, `select`, `label`, `[role="button"]`). Dragging engages after a `6px` horizontal threshold (`is-dragging` removes snap and text selection during the drag), native `dragstart` ghosting is cancelled, and a capturing `click` handler suppresses accidental link clicks for `120ms` after releasing a drag.
- **Keyboard navigation:** Supports `ArrowLeft`, `ArrowRight`, `Home` (logical start), and `End` (logical end) while ignoring keystrokes inside form fields or `[contenteditable="true"]` elements.
- **Focus management:** Listens to `focusin` and scrolls `:focus-visible` targets into view (`scrollIntoView({ inline: 'nearest', block: 'nearest' })`). Both the scrollable track and pagination dots expose visible `:focus-visible` outlines.
- **WAI-ARIA carousel semantics:** Places `role="region"`, localized `aria-roledescription`, and `aria-label` on the outer carousel container (inside the tabpanel for `rhosono-product-collection` so it never conflicts with `role="tabpanel"`), without duplicating `role="group"` / `aria-roledescription="carousel"` on the inner track. Each slide carries `role="group"`, localized `aria-roledescription`, and a localized position label (`%index% of %total%`).
- **Accessible pagination dots:** Dots sit inside a `role="group"` container with a localized `aria-label`. Each button provides a `24x24px` (`1.5rem x 1.5rem`) hit target meeting WCAG 2.2 target-size guidance around a centered `0.625rem` visual dot, receives a localized `aria-label` via `dotLabelTemplate`, and sets `aria-current="true"` on the active stop.
- **Layout-thrash-free peek dimming (`.is-peek`):** Uses `IntersectionObserver` (`{ root: track, threshold: [0, 0.92, 1] }`) to toggle `.is-peek` when `entry.intersectionRatio < 0.92`, falling back to a single measurement pass when `IntersectionObserver` is unavailable. Scroll control updates are throttled through `requestAnimationFrame` instead of running synchronous `getBoundingClientRect()` loops on every scroll event.
- **RTL awareness:** Normalizes scroll coordinates to logical `0..maxScroll` values so `ArrowLeft`/`ArrowRight`, `Home`/`End`, loop wraparound, disabled arrow states, and active dot tracking work in right-to-left storefronts.
- **Reduced motion:** Respects `prefers-reduced-motion: reduce` in both CSS (`scroll-behavior: auto` and disabled opacity transitions) and JS scroll calls.
- **Complete `destroy()` teardown:** Removes track, element, button, and `window` pointer listeners, disconnects `ResizeObserver` and `IntersectionObserver`, cancels any pending `requestAnimationFrame`, and removes `is-draggable` and `is-dragging` classes.

### 6. No DOM Cloning Bugs on Shopware Product Cards

Third-party sliders often implement infinite scrolling by cloning the first and last slides into the DOM. On Shopware product cards (`component/product/card/box.html.twig`), cloning causes real bugs:

- Duplicate `id` attributes and broken `<label for="...">` associations inside buy forms.
- Broken wishlist toggle states when one copy updates and the clone stays stale.
- Double-initialized or conflicting Add-to-Cart and variant plugins.
- Duplicate impression or click events in analytics scripts.

`RhosonoCmsKit` omits DOM cloning intentionally. When `sliderLoop` is enabled, reaching the end wraps smoothly back to logical position `0` (and vice versa) using real DOM nodes only.

## Contributor and AI-Agent Policy

- Do not open Pull Requests that introduce `tiny-slider`, Swiper, Splide, Glide, Slick, Flickity, or any other third-party JavaScript slider dependency.
- Do not swap `RhosonoRailSlider` for Shopware's core `BaseSliderPlugin` or `ProductSliderPlugin`.
- When a slider feature is missing (such as new stepping rules, control placements, keyboard shortcuts, or ARIA improvements), extend `RhosonoRailSlider` and `src/Resources/app/storefront/src/scss/base.scss` directly while preserving `rhosono:rail-refresh`, `rhosono:rail-step`, and `rhosono:rail-state` event contracts with `RhosonoTabs`.

---

Maintainer: Ryusei Hosono (`96hosono@gmail.com`, [https://rhosono.com](https://rhosono.com)).
