# Paradise Reserve

Paradise Reserve is a WordPress block child theme for Twenty Twenty-Five.

## Requirements

- WordPress 6.7 or newer
- PHP 7.2 or newer
- Parent theme: `twentytwentyfive`

## Local Development

This theme is developed inside a WordPress Studio site.

From the Studio site root:

```bash
studio site status
studio wp theme activate paradise-reserve
```

Use `studio wp` instead of a standalone `wp` command when working in Studio.

## Theme Features

- Child theme styles loaded after Twenty Twenty-Five.
- Custom `theme.json` palette, typography, spacing, and template settings.
- Core block patterns and Twenty Twenty-Five starter patterns are removed.
- Feed responses include `X-Robots-Tag: noindex, follow`.
- Category archive titles omit the default `Category:` prefix.
- Block binding source: `paradise-reserve/copyright`.

Footer copyright binding example:

```html
<!-- wp:paragraph {"metadata":{"bindings":{"content":{"source":"paradise-reserve/copyright"}}},"fontSize":"small"} -->
<p class="has-small-font-size"></p>
<!-- /wp:paragraph -->
```

## Quality Checks

Useful checks from the Studio site root:

```bash
php -l wp-content/themes/paradise-reserve/functions.php
node -e "JSON.parse(require('fs').readFileSync('wp-content/themes/paradise-reserve/theme.json','utf8')); console.log('theme.json OK')"
/Users/lwangdu/.npm-global/bin/pa11y http://localhost:8894/ --standard WCAG2AA --reporter json
```

WordPress Coding Standards require WordPressCS for PHP_CodeSniffer. If `phpcs --standard=WordPress` fails because the standard is not installed, install/register WordPressCS before relying on PHPCS output.

## Notes

Do not commit Dreamweaver `_notes` folders, operating-system metadata, dependency folders, or generated build artifacts.
