=== OPTIGEM.Web Events Plugin ===
Contributors: twxsoftware
Tags: event registration, events, optigem, optigem.web
Requires at least: 6.6
Tested up to: 7.1
Stable tag: 1.2.0-rc1
License: GPLv2 or later

The OPTIGEM.Web Event Plug enables website vistors to submit registrations for one or multiple OPTIGEM.Web events/projects.

== Description ==
This OPTIGEM.Web Event Plugin adds a web form to the website which will register a participant or a set of participants
to an OPTIGEM.Web Event by feeding the OPTIGEM.Web Event Plugin REST API.

= Dynamic Web Form Creation from Shortcode =
* Generate a dynamic web form directly by adding a shortcode to your wordpress page.

= Register one or more participants at a time or legal Gardians =
* The plugin supports all features of the OPTIGEM.Web Event API of Version 26.2 (and remains compatible with older Event API versions starting at 24.1 where those fields are supported).

= Form Builder and Templates =
* Build forms from reusable rows in the Form Creator and publish them with the `[oweb-form-created]` shortcode.
* Manage shipped system templates and import, export, or reuse user templates.

= Google reCAPTCHA v3 (optional) =
* Optionally protect shortcode forms with reCAPTCHA v3 and a configurable score threshold and action.

= Standalone Mode =
* Run the form renderer without WordPress using `OWEB_API_URL`, `OWEB_API_KEY`, `OWEB_CLIENT_ID`, and `OWEB_FORM_ID`.

= Requirements =
* PHP 8.0 or newer with the OpenSSL extension; no Composer runtime dependencies. HTTP requests use the WordPress HTTP API, cURL, or PHP streams.

= Contact us =
* [Get free help from us here](https://twx-software.de/help)
* [Find out more about us](https://twx-software.de)

== Installation ==
1. Download the `oweb-event-<version>.zip` installable asset from [GitHub Releases](https://github.com/TWx-Software/oweb-event/releases).
2. In WordPress, go to **Plugins > Add New > Upload Plugin**, select the ZIP, and click **Install Now**.
3. Activate the OPTIGEM.Web Event plugin through the 'Plugins' menu.
4. Configure the plugin and add the `[oweb-form]` shortcode to your WordPress page.

Use the versioned ZIP attached to a release. GitHub's automatically generated 'Source code' archives are not installable WordPress plugin packages.

== Changelog ==

= 1.2.0-rc1 =
* Add a row-based form builder and template manager.
* Add reusable form definitions and WordPress/file-backed template storage.
* Add OPTIGEM API v26.2 billing and invoice-recipient support.
* Add shortcode reCAPTCHA v3 verification and configurable score threshold.
* Improve shortcode, Elementor, and WPForms submission handling.
* Add test coverage and a local WordPress/mock API development environment.
* Add an automated GitHub release workflow for installable, versioned plugin ZIPs and SHA256 checksums.
* Document release downloads and ZIP installation in WordPress.
* Update the handbook and readme for Form Creator, templates, reCAPTCHA v3, standalone mode, and the 1.2.0-rc1 field reference.
* Publish the first public release candidate.

= 1.1.1-rc6 =
* Add Google reCAPTCHA v3 protection for shortcode forms
* Add reCAPTCHA admin settings (enabled, site/secret key, min score, action)
* Add client-side reCAPTCHA token generation via JS
* Add server-side reCAPTCHA verification on form submission
* Add centralized reCAPTCHA defaults (OWEB_RECAPTCHA_DEFAULT_MIN_SCORE, OWEB_RECAPTCHA_DEFAULT_ACTION)
* Add sanitize callback for plugin settings
* Update documentation (manual v1.2 PDF, docs restructuring)

= 1.1.1-rc5 =
* Add comprehensive user manual covering all 3 integration modes
* Add screenshots and CSS styles to manual
* Add API description in txt format for AI
* Fix: Normalise field-name casing and use data-map in all submission paths

= 1.1.1-rc4 =
* Fix: Make $client and $api_key explicitly nullable in reg-data
* Fix: Add null checks for ATB checkbox DOM elements in JS
* Fix: Reliably detect shortcode context for submissions
* Add file name and line number to debug output
* Change definition of globals to recommended approach
* Remove JetFormBuilder and rename shortcode mode in admin

= 1.1.1-rc3 =
* Fix: Update admin menu titles to uppercase "OPTIGEM"
* Fix: Validate all ATB checkboxes and show errors
* Fix: Ensure unique IDs for cloned form elements
* Fix: Correct call to oweb_form_submit

= 1.1.1-rc2 =
* Add Elementor templates with multi-user and billing registrations
* Add API description PDF documentation

= 1.1.1-rc1 =
* Fix: Replace var_dumps with new pr_debug in WPForms integration
* Fix: pr_debug crash on null object
* Fix: Remove var_dump output in Elementor integration

= 1.1.0-rc1 =
* Add Elementor forms integration (first full-featured version)
* Add WPForms integration
* Add template system (Elementor & WPForms templates)
* Add form submission restructuring and reformat
* Change debug logging to use PHP error_log
* Remove legacy code
* Add PHPCS coding style configuration

= vy-1.0.0-rc4 =
* Fix: Custom object treatment only once at finalization
* Fix: Missing custom object in class reg-data
* Fix: Wrong handling of project_number in dynamic form
* Fix: Check for element before accessing in JS
* Prevent guardian registration when guardian is same person
* Change dynamic form button text

= vy-1.0.0-rc3 =
* Add form__select CSS class for select boxes
* Move OWEB_PLUGIN_CLIENT_ID to shortcode configuration
* Introduce global OWEB_PLUGIN_API_KEY

= vy-1.0.0-rc2 =
* Introduce <participant> key for participant identification
* Add __LINE__ debugging for participant handling
* CSS improvements (label padding, grid layout, select arrows, separators)
* Fix: Check if array key exists before accessing it in form-init

= 1.0.0-rc1 =
* Create custom forms from shortcode
* Option to use custom static HTML forms
