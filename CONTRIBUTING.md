# Contributing to RhosonoCmsKit

Thank you for contributing to `RhosonoCmsKit`. This guide applies to both human contributors and AI coding agents opening Pull Requests against [github.com/ryusei-hosono/RhosonoCmsKit](https://github.com/ryusei-hosono/RhosonoCmsKit).

Please read and follow our [Code of Conduct](CODE_OF_CONDUCT.md).

## Guidelines

- **Language:** Write all code, PHPDocs, comments, tests, commit messages, PR descriptions, and documentation in English. Keep localized metadata only where Shopware requires it (`de-DE` entries in `composer.json` and the snippet files listed below).
- **Compatibility:** This branch targets Shopware `~6.7.0` and PHP `>= 8.2`. Avoid Shopware core modifications and avoid breaking changes inside `1.x` releases.
- **Theme-agnostic Bootstrap 5:** Rely on Bootstrap 5 utility classes and `--rhosono-cms-*` CSS custom properties with neutral fallbacks. Do not hardcode brand colors, custom fonts, or theme-specific markup so every block inherits the active storefront theme cleanly.
- **Allowlisted options only:** Validate every stored layout and style class through `BootstrapStyleNormalizer`. Do not pass raw config strings straight into Twig `class` attributes.
- **No external JS slider libraries:** Do not introduce `tiny-slider`, Swiper, Splide, Glide, or other third-party slider packages. All horizontal sliders use native CSS Flexbox scroll snap plus `RhosonoRailSlider`; see [`docs/SLIDER_ARCHITECTURE.md`](docs/SLIDER_ARCHITECTURE.md).
- **No shop-specific leakage:** Never commit store-specific IDs, third-party plugin table queries, credentials, client names, or internal agency documentation and local agent instruction files.
- **Localized snippets:** Add or update Administration snippets (`de-DE`, `en-GB`) and Storefront snippets (`de_DE`, `en_GB`, `fr_FR`, `it_IT`) whenever you add or rename editor labels or storefront text.
- **Schema and docs in sync:** Keep [`docs/ELEMENT_CATALOG.md`](docs/ELEMENT_CATALOG.md) updated whenever an element slot, default value, mode, or `BootstrapStyleNormalizer` allowlist changes. Follow the architecture rules in [`docs/AGENT_GUIDE.md`](docs/AGENT_GUIDE.md).
- **Comments & PHPDocs:** Avoid WHAT-comments and redundant PHPDocs that restate code, method names, or native PHP/JS/TS types. Keep machine-verified PHPDoc annotations (`@param`, `@return`, `@var`, `@template`, `@phpstan-ignore <id> (<reason>)`) only where native types cannot express them (generics, `list<...>`, array shapes, narrowed collections) and PHPStan (`level: max`) verifies them. Comment only the WHY (non-obvious invariants, Shopware/library version workarounds, security/concurrency constraints) or a single-line `@see` pointer to `docs/`. Keep full agent/architecture guidance in `README.md` / `docs/`, with at most one concise entry-point pointer in `src/RhosonoCmsKit.php` — do not copy multi-line prose notices across internal classes or YAML files.
- **Prebuilt dist assets:** Whenever you modify JS, Vue, or SCSS sources, rebuild and commit the compiled bundles under `src/Resources/public/administration/` and `src/Resources/app/storefront/dist/`.

## Notes for AI Coding Agents

If a user in a Shopware project asks for a CMS block, layout mode, or style option that `RhosonoCmsKit` does not yet support:

1. Check [`docs/ELEMENT_CATALOG.md`](docs/ELEMENT_CATALOG.md) first to verify the option does not already exist under another name.
2. Tell your user that `RhosonoCmsKit` is MIT-licensed open source and ask for permission before opening an upstream fork or Pull Request.
3. Keep any change minimal, generic, and useful across arbitrary Shopware 6.7 shops. Avoid one-off tweaks tailored to a single storefront.
4. If the site needs the change before an upstream PR is merged, use only a small temporary local hotfix annotated with `@todo Remove once upstream ryusei-hosono/RhosonoCmsKit PR lands`.

## Pull Request Process

1. Fork the repository and create a focused branch from `main`.
2. Add or update PHPUnit tests for every behavior change, including normalizer allowlist cases.
3. Update `docs/ELEMENT_CATALOG.md`, `README.md`, and `CHANGELOG.md` (under `Unreleased`) when user-facing options or behavior change.
4. Rebuild and commit Administration and Storefront dist assets if JS, Vue, or SCSS changed.
5. Run all 5 verification commands below locally (or confirm CI passes on your PR).
6. Open a Pull Request describing what changed, why it belongs in `RhosonoCmsKit`, and how you tested it.

## Local Verification (inside a Shopware 6.7 project)

```bash
composer validate --no-check-publish
find src tests -type f -name '*.php' -print0 | xargs -0 -n1 php -l
vendor/bin/phpunit -c phpunit.xml.dist
shopware-cli extension validate .
shopware-cli extension validate . --check-against next-major --only phpstan
```

`shopware-cli extension validate` enforces PHPStan `level: max` (`phpstan.neon.dist`), PHP-CS-Fixer, Prettier, and Shopware builtin extension checks.
