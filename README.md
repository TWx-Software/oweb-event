# OPTIGEM WEB Event Plugin

A WordPress plugin and standalone PHP application for collecting event registrations and submitting them to the OPTIGEM WEB Event REST API.

## Features

- Legacy `[oweb-form]` and form-builder `[oweb-form-created]` shortcodes.
- Elementor Forms and WPForms integrations.
- Single- and multi-participant registrations, legal guardians, invoice recipients, and custom fields.
- Optional Google reCAPTCHA v3 protection for shortcode forms.
- A standalone entry point that renders a configured form definition without WordPress.

## Requirements

- PHP 8.0 or newer with the OpenSSL extension (used to encrypt stored credentials).
- WordPress 6.6 or newer for the WordPress plugin.
- An OPTIGEM WEB account with the Event module and API access.

## Installation and configuration

Download the installable ZIP from [GitHub Releases](https://github.com/TWx-Software/oweb-event/releases), then in WordPress go to **Plugins → Add New → Upload Plugin**, select the ZIP, install it, and activate it. Use the `oweb-event-<version>.zip` release asset; GitHub's automatically generated **Source code** archives are not installable plugin packages.

Open **OPTIGEM Web Event** in the WordPress dashboard and configure the API URL, API key, client/tenant ID, and the integration used by your forms.

The API key is stored encrypted in WordPress options. Use fake credentials with the local mock API when developing; never commit production credentials.

The [plugin manual](docs/OPTIGEM_WEB_Event_Plugin__Manual.md) covers installation, the Form Creator and template manager, `[oweb-form]` and `[oweb-form-created]` shortcodes, WPForms/Elementor configuration, reCAPTCHA v3, the field reference, standalone mode, and troubleshooting. The current rendered handbook is [`OPTIGEM_WEB_Event_Plugin__Manual_v1-2.pdf`](docs/OPTIGEM_WEB_Event_Plugin__Manual_v1-2.pdf); the older `Manual_v1-1.pdf` is retained as historical documentation. The API schema is maintained by OPTIGEM; use the [official v26.2 description](https://www.optigem.com/wp-content/uploads/2026/08/OPTIGEM-WEB-Event-API-Beschreibung-v26.2.pdf) and the [Event Module page](https://www.optigem.com/produkte/optigem-web/event-modul/).

## Standalone mode

Standalone mode is retained. Configure `OWEB_API_URL`, `OWEB_API_KEY`, `OWEB_CLIENT_ID`, and `OWEB_FORM_ID` in the environment. `OWEB_FORM_ID` must refer to an available form definition. The root `index.php` displays a neutral setup notice if no valid definition is configured; it does not ship an organization-specific sample event form.

## Development and testing

```sh
composer install
composer test
composer lint
```

A real WordPress/Elementor test stack with a local mock API and Mailpit is documented in the [WordPress testing guide](https://github.com/TWx-Software/oweb-event/blob/main/testing/wordpress/README.md). It uses fake data and does not connect to OPTIGEM production.

## Release packages

Each published GitHub Release includes an installable `oweb-event-<version>.zip` and a `SHA256SUMS.txt` checksum file. Release tags must match the plugin `Version` and the WordPress `Stable tag`. Tags such as `v1.2.0-rc1` are published as prereleases. The current prerelease is [v1.2.0-rc1](https://github.com/TWx-Software/oweb-event/releases/tag/v1.2.0-rc1).

For maintainers: update the version in `oweb-event.php`, `OWEB_PLUGIN_VERSION` in `config.php`, and `Stable tag` in `readme.txt`, commit the release changes, then push a version tag (for example, `git tag -a v1.2.0-rc1 -m "Release v1.2.0-rc1"` followed by `git push origin v1.2.0-rc1`). The release workflow runs tests, builds the ZIP, and publishes the GitHub Release.

## License

GPL-2.0-or-later. See [`LICENSE`](LICENSE). OPTIGEM and other third-party marks remain the property of their respective owners.
