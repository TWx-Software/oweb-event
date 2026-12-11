<?php

/**
 * Optigem WEB Plugin Configuration
 *
 * All constants are defined with a guard so they can be overridden by the
 * environment (e.g. by a standalone deployment or a test bootstrap) before
 * this file is loaded.
 */

if ( ! defined( 'OWEB_REQUIRED_WP_VERSION' ) ) {
    define( 'OWEB_REQUIRED_WP_VERSION', '6.6' );
}

if ( ! defined( 'OWEB_TEXT_DOMAIN' ) ) {
    define( 'OWEB_TEXT_DOMAIN', 'oweb-event' );
}

if ( ! defined( 'OWEB_USE_STATIC_FORMS' ) ) {
    define( 'OWEB_USE_STATIC_FORMS', false );
}

/**
 * True when running inside WordPress, false in standalone deployments.
 * Set this to false (e.g. in the standalone entry point or a test bootstrap)
 * before config.php is loaded.
 */
if ( ! defined( 'OWEB_WP_CONTEXT' ) ) {
    define( 'OWEB_WP_CONTEXT', true );
}

if ( ! defined( 'OWEB_DEBUG' ) ) {
    define( 'OWEB_DEBUG', false );
}

/**
 * True when the plugin runs in a development environment. In development mode
 * asset versions are suffixed with the current git hash so that browsers never
 * serve a stale cached script or style sheet. Can be forced with the OWEB_DEV
 * environment variable; otherwise it follows WP_DEBUG when WordPress is loaded.
 */
if ( ! defined( 'OWEB_DEV' ) ) {
    $oweb_env = getenv( 'OWEB_DEV' );
    if ( false !== $oweb_env ) {
        define( 'OWEB_DEV', in_array( strtolower( $oweb_env ), array( '1', 'true', 'yes', 'on' ), true ) );
    } elseif ( defined( 'WP_DEBUG' ) && WP_DEBUG ) {
        define( 'OWEB_DEV', true );
    } else {
        define( 'OWEB_DEV', false );
    }
}

if ( ! defined( 'OWEB_PLUGIN_VERSION' ) ) {
    define( 'OWEB_PLUGIN_VERSION', '1.1.2-rc1' );
}

if ( ! defined( 'OWEB_ENC_PREFIX' ) ) {
    define( 'OWEB_ENC_PREFIX', '!oweb_enc!' );
}

if ( ! defined( 'OWEB_RECAPTCHA_DEFAULT_MIN_SCORE' ) ) {
    define( 'OWEB_RECAPTCHA_DEFAULT_MIN_SCORE', 0.5 );
}

if ( ! defined( 'OWEB_RECAPTCHA_DEFAULT_ACTION' ) ) {
    define( 'OWEB_RECAPTCHA_DEFAULT_ACTION', 'oweb_shortcode_submit' );
}

/**
 * Directory the file-based form store writes to and reads from.
 * Relative paths are resolved against the plugin root.
 */
if ( ! defined( 'OWEB_FORM_DEFINITIONS_DIR' ) ) {
    define( 'OWEB_FORM_DEFINITIONS_DIR', 'forms/definitions' );
}

/**
 * Directory of the shipped, read-only form templates. These are version
 * controlled with the plugin and cannot be edited or deleted through the UI.
 * Relative paths are resolved against the plugin root.
 */
if ( ! defined( 'OWEB_TEMPLATES_DIR' ) ) {
    define( 'OWEB_TEMPLATES_DIR', 'forms/templates' );
}

/**
 * Directory of user managed form templates (standalone fallback). In a
 * WordPress deployment the user template store lives under the uploads
 * directory instead, see oweb_user_templates_dir().
 * Relative paths are resolved against the plugin root.
 */
if ( ! defined( 'OWEB_USER_TEMPLATES_DIR' ) ) {
    define( 'OWEB_USER_TEMPLATES_DIR', 'forms/user-templates' );
}

/**
 * Standalone (non-WordPress) configuration.
 *
 * These constants are only used when OWEB_WP_CONTEXT is false. Each one can be
 * provided by the deployment environment, either by defining the constant
 * before config.php is loaded or by setting the matching environment
 * variable.
 */

if ( ! defined( 'OWEB_PLUGIN_API_URL' ) ) {
    $oweb_env = getenv( 'OWEB_API_URL' );
    define( 'OWEB_PLUGIN_API_URL', false !== $oweb_env ? $oweb_env : '' );
}

if ( ! defined( 'OWEB_PLUGIN_API_KEY' ) ) {
    $oweb_env = getenv( 'OWEB_API_KEY' );
    define( 'OWEB_PLUGIN_API_KEY', false !== $oweb_env ? $oweb_env : '' );
}

if ( ! defined( 'OWEB_PLUGIN_CLIENT_ID' ) ) {
    $oweb_env = getenv( 'OWEB_CLIENT_ID' );
    define( 'OWEB_PLUGIN_CLIENT_ID', false !== $oweb_env ? $oweb_env : '' );
}

if ( ! defined( 'OWEB_PLUGIN_PROJNUM' ) ) {
    $oweb_env = getenv( 'OWEB_PROJNUM' );
    define( 'OWEB_PLUGIN_PROJNUM', false !== $oweb_env ? $oweb_env : '' );
}

if ( ! defined( 'OWEB_PLUGIN_FORM_ID' ) ) {
    $oweb_env = getenv( 'OWEB_FORM_ID' );
    define( 'OWEB_PLUGIN_FORM_ID', false !== $oweb_env ? $oweb_env : '' );
}

unset( $oweb_env );
