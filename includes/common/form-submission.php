<?php

/**
 * Verifies the reCAPTCHA v3 token attached to a shortcode form submission.
 *
 * @param array  $post     Submitted form payload including oweb_recaptcha_token.
 * @param object $settings Plugin settings with shortcode reCAPTCHA keys, action, and minimum score.
 * @return bool
 */
function oweb_verify_shortcode_recaptcha(array $post, $settings): bool
{
    global $oweb_error_msg;

    if (empty($settings->shortcode_recaptcha_enabled)) {
        return true;
    }

    if (
        empty($settings->shortcode_recaptcha_site_key)
        || empty($settings->shortcode_recaptcha_secret_key)
    ) {
        $oweb_error_msg = __('reCAPTCHA ist nicht vollständig konfiguriert.', 'oweb-event-plugin');
        return false;
    }

    $token = isset($post['oweb_recaptcha_token']) ? sanitize_text_field($post['oweb_recaptcha_token']) : '';
    if (empty($token)) {
        $oweb_error_msg = __('reCAPTCHA konnte nicht bestätigt werden.', 'oweb-event-plugin');
        return false;
    }

    $response = OWEB_Transport::request(
        'POST',
        'https://www.google.com/recaptcha/api/siteverify',
        array('Content-Type' => 'application/x-www-form-urlencoded'),
        http_build_query(
            array(
                'secret'   => $settings->shortcode_recaptcha_secret_key,
                'response' => $token,
            )
        )
    );

    if (0 === $response['status'] || '' === $response['body']) {
        $oweb_error_msg = __('reCAPTCHA konnte nicht überprüft werden.', 'oweb-event-plugin');
        return false;
    }

    $body = json_decode($response['body'], true);
    if (empty($body['success'])) {
        $oweb_error_msg = __('reCAPTCHA-Prüfung fehlgeschlagen.', 'oweb-event-plugin');
        return false;
    }

    $expected_action = !empty($settings->shortcode_recaptcha_action) ? $settings->shortcode_recaptcha_action : OWEB_RECAPTCHA_DEFAULT_ACTION;
    if (!empty($body['action']) && $body['action'] !== $expected_action) {
        $oweb_error_msg = __('reCAPTCHA-Aktion ist ungültig.', 'oweb-event-plugin');
        return false;
    }

    $min_score = isset($settings->shortcode_recaptcha_min_score) ? floatval($settings->shortcode_recaptcha_min_score) : OWEB_RECAPTCHA_DEFAULT_MIN_SCORE;
    if (isset($body['score']) && floatval($body['score']) < $min_score) {
        $oweb_error_msg = __('reCAPTCHA-Bewertung ist zu niedrig.', 'oweb-event-plugin');
        return false;
    }

    return true;
}

function oweb_form_submit(array $post, array $tags, ?bool $shortcode_mode = null)
{
    global $oweb_error_msg;
    // Ermittle den Shortcode-Kontext sicher anhand des übergebenen Tags
    $oweb_shortcode_enabled = null === $shortcode_mode
        ? in_array('oweb_shortcode', $tags, true)
        : $shortcode_mode;
    $dryrun = false;
    $ret = 0;

    if (OWEB_WP_CONTEXT) {
        $settings = get_optigem_api_settings();
        $url = $settings->url;
        $key = $settings->key;
        $mode = $settings->mode;
        $optigem_client = $settings->optigem_client;
    } else {
        $url = OWEB_PLUGIN_API_URL;
        $key = OWEB_PLUGIN_API_KEY;
        $mode = 'shortcode';
        $oweb_shortcode_enabled = null === $shortcode_mode ? true : $shortcode_mode;
        $optigem_client = OWEB_PLUGIN_CLIENT_ID;
    }

    /**
     * Abort if no configuration is not set.
     */
    if (empty($url) || empty($key) || empty($mode) || empty($optigem_client)) {
        oweb_pr_debug("Configuration is not setup properly.\n");
        return -1;
    }

    oweb_pr_debug("OWEB SHORTCODE CONTEXT: " . ($oweb_shortcode_enabled ? 'ENABLED.' : 'DISABLED.'));

    if (
        OWEB_WP_CONTEXT
        && $oweb_shortcode_enabled
        && !oweb_verify_shortcode_recaptcha($post, $settings)
    ) {
        oweb_pr_debug('reCAPTCHA verification failed.');
        return -1;
    }

    /**
     * Create a new Reg Data object where the form data will be stored.
     */
    $regdata = new OWEB_Reg_Data($url);

    $regdata->set_api_key($key);

    if (!OWEB_WP_CONTEXT && defined('OWEB_PLUGIN_CLIENT_ID') && '' !== (string) OWEB_PLUGIN_CLIENT_ID) {
        $regdata->set_client_id((int) OWEB_PLUGIN_CLIENT_ID);
    } else {
        $regdata->set_client_id((int) $optigem_client);
    }

    if (defined('OWEB_PLUGIN_PROJNUM') && '' !== (string) OWEB_PLUGIN_PROJNUM) {
        $regdata->set_project_number((int) OWEB_PLUGIN_PROJNUM);
    }

    oweb_pr_debug('Received form submission with ' . count($post) . ' fields.');
    if (! empty($tags)) {
        oweb_pr_debug('Received ' . count($tags) . ' form tag(s).');

        if (in_array('oweb_guardian_billing', $tags)) {
            oweb_pr_debug('tag: oweb_guardian_billing detected.');

            $regdata->set_option_gb(true);
        }

        if (in_array('oweb_dryrun', $tags)) {
            oweb_pr_debug('tag: oweb_dryrun detected.');

            $dryrun = true;
        }
    }

    if ($oweb_shortcode_enabled) {
        $regdata->handle_post_data($post);
    } else {
        do_action('oweb_handle_post_data', $regdata, $post, $tags);
    }

    if (0 === $regdata->get_participant_count()) {
        $oweb_error_msg = OWEB_WP_CONTEXT
            ? __('Die Anmeldung enthält keine gültigen Teilnehmerdaten.', 'oweb-event')
            : 'Die Anmeldung enthält keine gültigen Teilnehmerdaten.';
        oweb_pr_debug('Submission rejected: no participant data.');
        return -1;
    }

    if (OWEB_DEBUG) {
        $regdata->log_data();
    }

    oweb_pr_debug('Submitting ' . $regdata->get_participant_count() . ' participant(s).');

    if ($dryrun) {
        oweb_pr_debug("dryrun enabled. Skip form transmission for now.");
        return;
    }

    $multi_project = $regdata->get_multi_project();
    if (count($multi_project) > 0) {
        oweb_pr_debug("Multi Project detected.\n");
        foreach ($multi_project as $project_number) {
            $regdata->set_project_number($project_number);

            oweb_pr_debug("Sending Data for Project Number: $project_number\n");
            if (OWEB_WP_CONTEXT) {
                $ret = OWEB_Api_Handler_WP::send_reg_data($regdata);
            } else {
                $ret = OWEB_Api_Handler_Generic::send_reg_data($regdata);
            }
        }
    } else {
        if (OWEB_WP_CONTEXT) {
            $ret = OWEB_Api_Handler_WP::send_reg_data($regdata);
        } else {
            $ret = OWEB_Api_Handler_Generic::send_reg_data($regdata);
        }
    }

    return $ret;
}
