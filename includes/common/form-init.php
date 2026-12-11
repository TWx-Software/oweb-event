<?php

global $oweb_success_msg;
global $oweb_error_msg;

if (OWEB_WP_CONTEXT == true) {

/**
 * Add Google Fonts & Icons
 */
add_action('wp_head', function () { ?>
    <link
        href="https://fonts.googleapis.com/icon?family=Material+Icons|Material+Icons+Outlined|Material+Icons+Round|Material+Icons+Sharp|Material+Icons+Two+Tone"
        rel="stylesheet" />
    <?php
    global $oweb_success_msg;
    global $oweb_error_msg;
    if ($oweb_success_msg != null) { ?>
        <style>
            .success-msg {
                display: block;
            }
        </style>
    <?php
    }
    global $oweb_error_msg;
    if ($oweb_error_msg != null) { ?>
        <style>
            .error-msg {
                display: block;
            }
        </style>
    <?php
    }
    ?>
<?php });

}

if (OWEB_WP_CONTEXT && function_exists('add_action')) {
    add_action('init', 'oweb_handle_form_submission');
}

/**
 * Handles a submitted shortcode form.
 *
 * Works in both contexts: in WordPress this runs on 'init', in a standalone
 * deployment the entry point calls it directly before any output is emitted.
 */
function oweb_handle_form_submission()
{
    if (empty($_POST['oweb-reg-form'])) {
        return;
    }

    $wp_context = OWEB_WP_CONTEXT && function_exists('wp_verify_nonce');
    $logged_in = ! $wp_context || ! function_exists('is_user_logged_in') || is_user_logged_in();

    if (
        oweb_csrf_requires_verification($wp_context, $logged_in)
        && ! oweb_csrf_verify(
            isset($_POST['_wpnonce']) ? sanitize_text_field($_POST['_wpnonce']) : '',
            'oweb_form_action'
        )
    ) {
        global $oweb_error_msg;
        $oweb_error_msg = __('CSRF-Schutz: Ungültiger Nonce.', 'oweb-event-plugin');
        oweb_set_form_postback($_POST);
        return;
    }

    $result = oweb_form_submit($_POST, ['oweb_shortcode']);
    if ( is_numeric( $result ) && $result < 0 ) {
        oweb_set_form_postback( $_POST );
    }
}

/**
 * Collection of functions related to the presentation of forms
 */

/**
 * Draw the web form.
 *
 * Use shortcode in the form: [oweb-form index="example"] Some Title [/oweb-form]
 *
 * Legacy attribute syntax is parsed into an OWEB_Form_Definition and rendered
 * through the shared OWEB_Renderer, so [oweb-form] and [oweb-form-created]
 * use exactly the same code path.
 *
 * Called during 'plugins_loaded' action hook.
 */
function oweb_form_init($atts_user, $content = null)
{
    if (!is_array($atts_user)) {
        $atts_user = [];
    }

    $definition = OWEB_Legacy_Shortcode_Parser::parse($atts_user);

    if (null === $content) {
        $content = 'OPTIGEM WEB Event Registration';
    }

    return OWEB_Renderer::render($definition, $content);
}
