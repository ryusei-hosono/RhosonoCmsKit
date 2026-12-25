## Summary

Describe the change, affected CMS block(s) or options, and why it belongs in `RhosonoCmsKit`.

## Verification

- [ ] `composer validate --no-check-publish`
- [ ] `php -l` passes on changed PHP files
- [ ] `vendor/bin/phpunit -c phpunit.xml.dist` passes
- [ ] `shopware-cli extension validate .` passes (including PHPStan `level: max`)
- [ ] `shopware-cli extension validate . --check-against next-major --only phpstan` passes
- [ ] `docs/ELEMENT_CATALOG.md` is updated to match any changed config keys, defaults, or allowlisted utilities
- [ ] Prebuilt Admin (`src/Resources/public/administration/`) and Storefront (`src/Resources/app/storefront/dist/`) assets are rebuilt and committed if JS/Vue/SCSS changed
- [ ] Admin (`de-DE`, `en-GB`) and Storefront (`de_DE`, `en_GB`, `fr_FR`, `it_IT`) snippets are updated if labels or UI text changed
- [ ] Zero store-specific branding, client names, or hardcoded store IDs added
