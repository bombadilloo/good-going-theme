# Good Going Custom Theme

Child theme of [Hello Elementor](https://wordpress.org/themes/hello-elementor/) used as the base for
Good Going's client sites. It provides the front-end design system that Elementor builds on:

- **Colour scale:** three brand colours from the Customizer (*Udseende → Tilpas → Virksomhedsoplysninger*)
  generate full 25–900 scales (`--primary-*`, `--secondary-*`, `--grayscale-*`) in `style.css`.
- **Typography:** heading and body fonts chosen in the Customizer; the fonts are served from the site
  itself (`assets/fonts`), only the chosen families are loaded.
- **Buttons, sections, text styles** as utility classes (`btn`, `e-btn-*`, `display-*`, `text-*`).
- **Company shortcodes:** `[company_name]`, `[address]`, `[zip_city]`, `[phone]`, `[cvr]`,
  `[short_body]`, `[cta_text1]`, `[site_url]`, `[primary-cta url="..."]`, `[byline]`.
  Empty fields show nothing to visitors and a "Mangler: …" note to editors.
- **Author pages** (`author.php`) with ACF user fields when available.

The admin and login design is not part of the theme: that's the [Good WP](https://github.com/bombadilloo/good-wp) plugin.

## Updates

`style.css` has an `Update URI`, so sites get new versions through the normal WordPress updates, straight
from this repository's GitHub releases. Every release zip is signed with Good Going's release key (the same
key as Good WP) and sites refuse anything else. Nothing to configure on the sites.

## Developing and releasing

```bash
# Test in a local site:
bin/sync-local.sh /path/to/wordpress
# Release: bump "Version:" in style.css, add a "## X.Y.Z" section to CHANGELOG.md, commit, then:
bin/release.sh X.Y.Z
```

Edit only here, never in a site's `wp-content/themes/good-going-custom-theme/`: updates replace that folder.

## New client sites

See [docs/new-site-checklist.md](docs/new-site-checklist.md) for cloning the base site to a client.
