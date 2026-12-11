<?php

define('OWEB_PLUGIN', __FILE__);
define('OWEB_PLUGIN_DIR', dirname(OWEB_PLUGIN));

require_once OWEB_PLUGIN_DIR . '/config.php';

require_once OWEB_PLUGIN_DIR . '/includes/common/functions.php';
require_once OWEB_PLUGIN_DIR . '/includes/class-oweb-reg-data.php';
require_once OWEB_PLUGIN_DIR . '/includes/class-oweb-person.php';
require_once OWEB_PLUGIN_DIR . '/includes/class-oweb-participant.php';
require_once OWEB_PLUGIN_DIR . '/includes/interface-oweb-api.php';
require_once OWEB_PLUGIN_DIR . '/includes/class-oweb-transport.php';
require_once OWEB_PLUGIN_DIR . '/includes/class-oweb-api-handler-wp.php';
require_once OWEB_PLUGIN_DIR . '/includes/class-oweb-api-handler-generic.php';
require_once OWEB_PLUGIN_DIR . '/includes/common/form-submission.php';
require_once OWEB_PLUGIN_DIR . '/includes/common/form-init.php';

/**
 * Core (WP-free) definition model, parser, renderer and stores.
 */
require_once OWEB_PLUGIN_DIR . '/includes/core/interface-oweb-form-store.php';
require_once OWEB_PLUGIN_DIR . '/includes/core/class-oweb-form-definition.php';
require_once OWEB_PLUGIN_DIR . '/includes/core/class-oweb-legacy-shortcode-parser.php';
require_once OWEB_PLUGIN_DIR . '/includes/core/class-oweb-renderer.php';
require_once OWEB_PLUGIN_DIR . '/includes/core/class-oweb-form-store-file.php';

if ( OWEB_WP_CONTEXT ) {
    require_once OWEB_PLUGIN_DIR . '/includes/core/class-oweb-form-store-wp.php';
}

if ( OWEB_WP_CONTEXT ) {
	/**
	 * Load the active form integration after WordPress has loaded pluggable
	 * functions, including wp_salt() used to decrypt saved API settings.
	 */
	function oweb_load_form_integration(): void {
		$settings = get_optigem_api_settings();
		if ( 'wpforms' === $settings->mode ) {
			require_once OWEB_PLUGIN_DIR . '/includes/integrations/wpforms.php';
		}
		if ( 'elementor' === $settings->mode ) {
			require_once OWEB_PLUGIN_DIR . '/includes/integrations/elementor.php';
		}
	}

	add_action( 'plugins_loaded', 'oweb_load_form_integration', 20 );
}
