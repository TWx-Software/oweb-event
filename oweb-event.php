<?php

/**
 * Plugin Name: Optigem Web Event Plugin
 * Description: Event registration plugin for Optigem Web Rest API by TWx Software
 * Author: Heinrich Toews (TWx Software)
 * Author URI: https://twx-software.de
 * Version: 1.1.2-rc1
 * License: GPL-2.0-or-later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: oweb-event-plugin
 */

$GLOBALS['oweb_success_msg'] = null;
$GLOBALS['oweb_error_msg'] = null;

// Sicherheitscheck: Verhindert direkten Zugriff
if ( ! defined( 'WPINC' ) ) {
    die;
}

define('OWEB_PLUGIN_BASENAME', plugin_basename(__FILE__));
define( 'OWEB_RECAPTCHA_DEFAULT_MIN_SCORE', 0.5 );
define( 'OWEB_RECAPTCHA_DEFAULT_ACTION', 'oweb_shortcode_submit' );

// Include the admin class file
require_once plugin_dir_path( __FILE__ ) . 'includes/class-optigem-admin.php';
require_once plugin_dir_path( __FILE__ ) . 'includes/admin/class-oweb-form-creator-admin.php';
require_once plugin_dir_path( __FILE__ ) . 'includes/admin/class-oweb-template-admin.php';

// Initialize the admin interface if in the admin area
if ( is_admin() ) {
    new OWeb_Admin();
    new OWEB_Form_Creator_Admin();
    new OWEB_Template_Admin();
}

/**
 * Encrypts a plaintext value using AES-256-GCM with wp_salt('auth') as the key.
 *
 * @param string $plaintext
 * @return string Encrypted value prefixed with OWEB_ENC_PREFIX
 */
function oweb_encrypt(string $plaintext): string {
    $key = wp_salt('auth');
    $iv = openssl_random_pseudo_bytes(12);
    $tag = '';
    $ciphertext = openssl_encrypt($plaintext, 'aes-256-gcm', $key, OPENSSL_RAW_DATA, $iv, $tag);
    return OWEB_ENC_PREFIX . base64_encode($iv . $tag . $ciphertext);
}

/**
 * Decrypts a value previously encrypted by oweb_encrypt().
 *
 * @param string $stored Encrypted value with OWEB_ENC_PREFIX
 * @return string Decrypted plaintext, or empty string on failure
 */
function oweb_decrypt(string $stored): string {
    if (!str_starts_with($stored, OWEB_ENC_PREFIX)) {
        return $stored;
    }
    $key = wp_salt('auth');
    $decoded = base64_decode(substr($stored, strlen(OWEB_ENC_PREFIX)), true);
    if ($decoded === false || strlen($decoded) < 28) {
        return '';
    }
    $iv = substr($decoded, 0, 12);
    $tag = substr($decoded, 12, 16);
    $ciphertext = substr($decoded, 28);
    $plaintext = openssl_decrypt($ciphertext, 'aes-256-gcm', $key, OPENSSL_RAW_DATA, $iv, $tag);
    return $plaintext !== false ? $plaintext : '';
}

/**
 * Helper function to retrieve the stored API settings anywhere in your code.
 *
 * @return object { url: string, key: string }
 */
function get_optigem_api_settings() {
    $options = get_option('optigem_web_event_settings');
    $api_url = isset($options['api_url']) ? esc_url_raw($options['api_url']) : '';
    $raw_key = isset($options['api_key']) ? $options['api_key'] : '';
    $api_key = !empty($raw_key) ? oweb_decrypt($raw_key) : '';
    $integration_mode = isset($options['integration_mode']) ? sanitize_text_field($options['integration_mode']) : 'shortcode';
    $optigem_client = isset($options['optigem_client']) ? sanitize_text_field($options['optigem_client']) : '';
    $shortcode_recaptcha_enabled = isset($options['shortcode_recaptcha_enabled']) ? ( '1' === $options['shortcode_recaptcha_enabled'] ) : false;
    $shortcode_recaptcha_site_key = isset($options['shortcode_recaptcha_site_key']) ? sanitize_text_field($options['shortcode_recaptcha_site_key']) : '';
    $raw_recaptcha_secret = isset($options['shortcode_recaptcha_secret_key']) ? $options['shortcode_recaptcha_secret_key'] : '';
    $shortcode_recaptcha_secret_key = !empty($raw_recaptcha_secret) ? oweb_decrypt($raw_recaptcha_secret) : '';
    $shortcode_recaptcha_min_score = isset($options['shortcode_recaptcha_min_score']) ? floatval($options['shortcode_recaptcha_min_score']) : OWEB_RECAPTCHA_DEFAULT_MIN_SCORE;
    $shortcode_recaptcha_action = isset($options['shortcode_recaptcha_action']) ? sanitize_key($options['shortcode_recaptcha_action']) : OWEB_RECAPTCHA_DEFAULT_ACTION;

    return (object) [
        'url' => $api_url,
        'key' => $api_key,
        'mode' => $integration_mode,
        'optigem_client' => $optigem_client,
        'shortcode_recaptcha_enabled' => $shortcode_recaptcha_enabled,
        'shortcode_recaptcha_site_key' => $shortcode_recaptcha_site_key,
        'shortcode_recaptcha_secret_key' => $shortcode_recaptcha_secret_key,
        'shortcode_recaptcha_min_score' => $shortcode_recaptcha_min_score,
        'shortcode_recaptcha_action' => $shortcode_recaptcha_action,
    ];
}

require_once __DIR__ . '/load.php';

/**
 * Register main scripts and styles.
 */
add_action('wp_enqueue_scripts', 'oweb_enqueue_scripts_and_style');
function oweb_enqueue_scripts_and_style()
{
    wp_enqueue_style('oweb-styles', oweb_plugin_url('css/oweb-styles.css'), false, oweb_asset_version());
    wp_enqueue_script('oweb-scripts', oweb_plugin_url('js/oweb-event.js'), false, oweb_asset_version());
}

/**
 * Appends the git hash to the plugin version shown on the plugins list page.
 *
 * The Version field in the plugin header is static, so in development mode the
 * current commit hash is appended via the all_plugins filter to make it easy to
 * tell which revision is deployed.
 *
 * @param array $plugins List of installed plugins.
 * @return array
 */
add_filter('all_plugins', 'oweb_plugin_version_with_git_hash');
function oweb_plugin_version_with_git_hash($plugins)
{
    if (!OWEB_DEV) {
        return $plugins;
    }

    $hash = oweb_git_head();
    if ('' === $hash) {
        return $plugins;
    }

    foreach ($plugins as $key => $data) {
        if (isset($data['Name']) && 'Optigem Web Event Plugin' === $data['Name']) {
            $plugins[$key]['Version'] .= '-' . substr($hash, 0, 7);
            break;
        }
    }

    return $plugins;
}

/**
 * Register WP shortcodes.
 */
add_action('plugins_loaded', 'oweb', 10, 0);
function oweb()
{
    add_shortcode('oweb-form', 'oweb_form_init');
    add_shortcode('oweb-form-created', 'oweb_form_created_shortcode');
}

/**
 * Renders a stored form definition by id.
 *
 * Use in the editor: [oweb-form-created id="my-form"]
 *
 * @param array $atts
 * @return string
 */
function oweb_form_created_shortcode($atts)
{
    $id = isset($atts['id']) ? sanitize_key($atts['id']) : '';

    if ('' === $id) {
        return '';
    }

    return oweb_render_form_definition($id);
}
