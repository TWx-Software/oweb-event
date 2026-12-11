<?php
/**
 * Shared test bootstrap for the core and standalone test suites.
 *
 * This bootstrap deliberately loads only the WP-free part of the plugin. It
 * provides minimal stubs for the handful of WordPress functions the renderer
 * touches, so the renderer can be exercised without a WordPress installation.
 *
 * The WP integration suite (tests/WP, Phase 4) will use the real WordPress
 * test framework instead and is not loaded by this file.
 */

error_reporting( E_ALL );

define( 'OWEB_WP_CONTEXT', false );
define( 'OWEB_DEBUG', false );
define( 'OWEB_PLUGIN', __DIR__ . '/../load.php' );
define( 'OWEB_PLUGIN_DIR', dirname( OWEB_PLUGIN ) );
define( 'OWEB_PLUGIN_BASENAME', 'oweb-event/oweb-event.php' );

define( 'OWEB_PLUGIN_API_URL', 'https://api.example.test/registrations' );
define( 'OWEB_PLUGIN_API_KEY', 'test-key' );
define( 'OWEB_PLUGIN_CLIENT_ID', '42' );
define( 'OWEB_PLUGIN_PROJNUM', '' );

require_once OWEB_PLUGIN_DIR . '/config.php';

$GLOBALS['oweb_success_msg'] = null;
$GLOBALS['oweb_error_msg']   = null;

require_once OWEB_PLUGIN_DIR . '/includes/common/functions.php';
require_once OWEB_PLUGIN_DIR . '/includes/class-oweb-reg-data.php';
require_once OWEB_PLUGIN_DIR . '/includes/class-oweb-person.php';
require_once OWEB_PLUGIN_DIR . '/includes/class-oweb-participant.php';
require_once OWEB_PLUGIN_DIR . '/includes/interface-oweb-api.php';
require_once OWEB_PLUGIN_DIR . '/includes/class-oweb-transport.php';
require_once OWEB_PLUGIN_DIR . '/includes/class-oweb-api-handler-generic.php';
require_once OWEB_PLUGIN_DIR . '/includes/class-oweb-api-handler-wp.php';
require_once OWEB_PLUGIN_DIR . '/includes/common/form-submission.php';
require_once OWEB_PLUGIN_DIR . '/includes/common/form-init.php';
require_once OWEB_PLUGIN_DIR . '/includes/core/interface-oweb-form-store.php';
require_once OWEB_PLUGIN_DIR . '/includes/core/class-oweb-form-definition.php';
require_once OWEB_PLUGIN_DIR . '/includes/core/class-oweb-legacy-shortcode-parser.php';
require_once OWEB_PLUGIN_DIR . '/includes/core/class-oweb-renderer.php';
require_once OWEB_PLUGIN_DIR . '/includes/core/class-oweb-form-store-file.php';

if ( ! function_exists( '__' ) ) {
    function __( $text, $domain = null ) {
        return $text;
    }
}

if ( ! function_exists( 'esc_html' ) ) {
    function esc_html( $text ) {
        return htmlspecialchars( (string) $text, ENT_QUOTES, 'UTF-8' );
    }
}

if ( ! function_exists( 'esc_attr' ) ) {
    function esc_attr( $text ) {
        return htmlspecialchars( (string) $text, ENT_QUOTES, 'UTF-8' );
    }
}