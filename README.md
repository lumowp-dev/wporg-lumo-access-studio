# Lumo Content Restriction

Control access to WordPress content by login state, user role or selected user, with configurable redirects.

[Install from WordPress.org](https://wordpress.org/plugins/lumo-access-studio/) · [Product information at LumoWP](https://lumowp.com/product/lumo-content-restriction-plugin-control-your-wordpress-page-access-with-user-role-permissions-protected-content/)

## Included features

- Set global and post-type access rules, with overrides for individual posts and pages.
- Allow selected roles or user accounts to view content.
- Configure redirects and hide restricted items from supported public listings.

## Requirements

- WordPress 6.0 or newer.
- PHP 7.4 or newer.
- This plugin does not protect direct media-file URLs or provide paid memberships.
- Exclude protected pages from shared page and CDN caches.

## Installation

Install and update the free plugin through [WordPress.org](https://wordpress.org/plugins/lumo-access-studio/). The [published plugin readme](plugin/readme.txt) contains setup instructions, screenshots, external-service disclosures where applicable, and the changelog.

For a manual source installation, copy the contents of this repository's `plugin/` directory into `wp-content/plugins/lumo-access-studio/`, then activate the plugin in WordPress. GitHub's repository ZIP contains additional repository files; use the WordPress.org ZIP for a normal dashboard upload.

## Source and contributions

The `plugin/` directory matches the public WordPress.org distribution for version 2.10.11. See [release-source.json](release-source.json) for the package checksum and per-file manifest. WordPress.org remains the installation and update channel; GitHub contains the corresponding public source.

For a bug report, include the plugin, WordPress and PHP versions, relevant dependencies and clear reproduction steps. Remove API keys, customer records and other private data. Pull requests are welcome; a merge here does not automatically publish an update to WordPress.org.

## License

GPL-2.0-or-later, as declared in the plugin's published headers and readme. Existing copyright and third-party notices are preserved. See [LICENSE](LICENSE).
