# Contributing

Thanks for considering a contribution to OPTIGEM WEB Event Plugin.

## Development setup

- Use PHP 8.0+ and Composer.
- Run `composer install` to install development tools.
- Run `composer test` and `composer lint` before opening a pull request.
- For end-to-end WordPress testing, follow [`testing/wordpress/README.md`](testing/wordpress/README.md) and use only fake data and the local mock API.

## Pull requests

- Open a focused feature or fix branch and submit a pull request to `master`.
- Include or update tests for behavior changes.
- Describe the user impact and how you tested the change.
- Never include API keys, personal registration data, local `.env` files, or generated test artifacts.
- Use concise, scoped commit subjects in the WordPress style, e.g. `Forms: Preserve shortcode values after errors.`

## Scope

The plugin communicates with OPTIGEM WEB. Please avoid adding vendor-owned API documents, logos, or event/customer-specific examples unless their redistribution rights are clear. Link to OPTIGEM’s canonical API documentation where possible.
