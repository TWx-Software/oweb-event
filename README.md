# OPTIGEM WEB Event Plugin

A WordPress plugin and standalone PHP application for collecting event registrations and submitting them to the OPTIGEM WEB Event REST API.

## Features

- Legacy `[oweb-form]` and form-builder `[oweb-form-created]` shortcodes.
- Elementor Forms and WPForms integrations.
- Single- and multi-participant registrations, legal guardians, invoice recipients, and custom fields.
- Optional Google reCAPTCHA v3 protection for shortcode forms.
- A standalone entry point that renders a configured form definition without WordPress.

## Requirements

- PHP 8.0 or newer.
- WordPress 6.6 or newer for the WordPress plugin.
- An OPTIGEM WEB account with the Event module and API access.

## Installation and configuration

Install the plugin in `wp-content/plugins/oweb-event` and activate it. Open **OPTIGEM Web Event** in the WordPress dashboard and configure the API URL, API key, client/tenant ID, and the integration used by your forms.

The API key is stored encrypted in WordPress options. Use fake credentials with the local mock API when developing; never commit production credentials.

For `[oweb-form]` syntax, Elementor/WPForms setup, and examples, see the [plugin manual](docs/OPTIGEM_WEB_Event_Plugin__Manual.md). The API schema is maintained by OPTIGEM; use the [official v26.2 description](https://www.optigem.com/wp-content/uploads/2026/08/OPTIGEM-WEB-Event-API-Beschreibung-v26.2.pdf) and the [Event Module page](https://www.optigem.com/produkte/optigem-web/event-modul/).

## Standalone mode

Standalone mode is retained. Configure `OWEB_API_URL`, `OWEB_API_KEY`, `OWEB_CLIENT_ID`, and `OWEB_FORM_ID` in the environment. `OWEB_FORM_ID` must refer to an available form definition. The root `index.php` displays a neutral setup notice if no valid definition is configured; it does not ship an organization-specific sample event form.

## Development and testing

```sh
composer install
composer test
composer lint
```

A real WordPress/Elementor test stack with a local mock API and Mailpit is documented in [`testing/wordpress/README.md`](testing/wordpress/README.md). It uses fake data and does not connect to OPTIGEM production.

## License

GPL-2.0-or-later. See [`LICENSE`](LICENSE). OPTIGEM and other third-party marks remain the property of their respective owners.
