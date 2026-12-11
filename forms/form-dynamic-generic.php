<div class="status-msgs">
    <p class="error-msg">
        <?php global $oweb_error_msg;
        echo esc_html($oweb_error_msg); ?>
    </p>
    <p class="success-msg">
        <?php global $oweb_success_msg;
        echo esc_html($oweb_success_msg); ?>
    </p>
</div>

<?php
$oweb_recaptcha_settings = oweb_get_shortcode_recaptcha_form_settings();
$oweb_form_postback_json = json_encode(
    $oweb_form_postback_data,
    JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP
);

if ( $oweb_recaptcha_settings['enabled'] ) {
    ?>
    <script src="https://www.google.com/recaptcha/api.js?render=<?php echo esc_attr( $oweb_recaptcha_settings['site_key'] ); ?>"></script>
    <?php
}
?>

<form
    class="reg-form"
    id="oweb-event-form_form"
    method="post"
    action=""
    data-recaptcha-enabled="<?php echo esc_attr( $oweb_recaptcha_settings['enabled'] ? '1' : '0' ); ?>"
    data-recaptcha-site-key="<?php echo esc_attr( $oweb_recaptcha_settings['site_key'] ); ?>"
    data-recaptcha-action="<?php echo esc_attr( $oweb_recaptcha_settings['action'] ); ?>"
    data-recaptcha-load-error="<?php echo esc_attr( $oweb_recaptcha_settings['load_error'] ); ?>"
    data-recaptcha-verify-error="<?php echo esc_attr( $oweb_recaptcha_settings['verify_error'] ); ?>"
    data-oweb-form-id="<?php echo esc_attr( $form_instance_id ); ?>"
    data-oweb-postback="<?php echo esc_attr( false === $oweb_form_postback_json ? '{}' : $oweb_form_postback_json ); ?>"
>
    <input type="hidden" name="oweb-reg-form" value="oweb-reg-form">
    <input type="hidden" name="oweb_form_id" value="<?php echo esc_attr( $form_instance_id ); ?>">
    <input type="hidden" name="oweb_recaptcha_token" value="">
    <?php oweb_csrf_field('oweb_form_action', '_wpnonce'); ?>

    <!-- The wrapper element for one participant -->
    <div class="participant_wrapper" id="participant_wrapper">
        <fieldset class="form__field" id="form__field">
            <!-- <legend class="form__legend">Teilnehmer</legend> -->

            <!-- The first/default participant data -->
            <div class="cont_personal_data">
                <!-- form__item_normal -->
                <div class="form__item_grid">
                    <?php

                    $submit_button_text = "Einreichen";
                    $single_person_mode = false;

                    /**
                     * Render a single legacy form field including all key
                     * prefixes (ir_, lg, fix_, r_, g_) and the special value
                     * encodings (s-atb, s-atb-accepted, s-box, s-text, plain).
                     *
                     * Shared by the participant loop and the trailing billing
                     * block so both render identically.
                     */
                    if (!function_exists('oweb_render_legacy_field')) {
                        function oweb_render_legacy_field($key, $value)
                        {
                            $guardian_prefix = "";
                            $invoice_recipient_prefix = "";
                            $legal_guardian_prefix = "";
                            $required = "";
                            $required_asterix = "";
                            $fixed_field = false;

                            if (str_starts_with($key, "ir_")) {
                                /* remove the prefix 'ir_' */
                                $key = substr_replace($key, '', 0, 3);
                                $invoice_recipient_prefix = "ir_";
                            }

                            if (preg_match('/^lg(\d*)_/', $key, $m)) {
                                /* remove the prefix 'lg[<n>]_' */
                                $key = substr($key, strlen($m[0]));
                                $legal_guardian_prefix = $m[0];
                            }

                            if (str_starts_with($key, "fix_")) {
                                /* remove the prefix 'fix_' */
                                $key = substr_replace($key, '', 0, 4);
                                $fixed_field = true;
                            }

                            if (str_starts_with($key, "r_")) {
                                /* remove the prefix 'r_' */
                                $key = substr_replace($key, '', 0, 2);
                                $required = " required";
                                $required_asterix = " *";
                            }

                            if (str_starts_with($key, "g_")) {
                                /* remove the prefix 'g_' */
                                $key = substr_replace($key, '', 0, 2);
                                $guardian_prefix = "g_";
                            }

                            if (str_starts_with($value, 's-atb:')) {
                                $atb_link = str_replace('s-atb:', '', $value);
                                echo '<div class="form__item_atb" id="atb_container">';
                                echo '<div class="form__item_radio">';
                                echo '<input id="atb-checkbox" type="checkbox">';
                                echo '<label for="atb-checkbox">Ich habe die <a href="' . $atb_link . '" target="_blank">Datenschutzbestimmungen</a> gelesen und stimme ihnen zu' . $required_asterix . '</label>';
                                echo '<input type="hidden" id="s-atb-input" name="' . $key . '" value="">';
                                echo '</div>';
                                echo '<div style="display:none; margin: 20px 0px 20px 20px; color:red" id="agree_chk_error">Bitte der Datenschutzbestimmung zustimmen!</div>';
                                echo '</div>';
                                return;
                            }

                            if (str_starts_with($value, 's-atb-accepted:')) {
                                $atb_text = str_replace('s-atb-accepted:', '', $value);
                                echo '<div id="atb-text" class="form__item_atbtext" hidden>';
                                echo '<label style="padding-right: 10px" for="atb-checkbox1">' . $atb_text . $required_asterix . '</label>';
                                $item = OWEB_Participant::get_item($key);
                                echo '<input type="' . $item[2] . '" class="form__input" name="' . $item[0] . '" id="atb-checkbox1" placeholder="Hier bestätigen' . $required_asterix . '">';
                                echo '</div>';
                                return;
                            }

                            if ($item = OWEB_Participant::get_item($key)) {
                                $item_name = $invoice_recipient_prefix . $legal_guardian_prefix . $guardian_prefix . $item[0];
                                if (str_starts_with($value, 's-box:')) {
                                    $tmp = str_replace('s-box:', '', $value);
                                    $a = oweb_parse_custom($tmp);
                                    if ($a) {
                                        echo '<div class="form_date_wrapper">';
                                        echo '<label for="' . $item_name . '">' . $a['title'] . ':</label>';
                                        echo '<select class="form__input form__select" name="' . $item_name . '" id="' . $item_name . '"' . $required . '>';
                                        foreach ($a as $key_a => $value_a) {
                                            if ('title' == $key_a) {
                                                continue;
                                            } else {
                                                echo '<option value="' . $key_a . '">' . $value_a . '</option>';
                                            }
                                        }
                                        echo '</select>';
                                        echo '</div>';
                                    }
                                    return;
                                }

                                if (str_starts_with($value, 's-text:')) {
                                    $tmp = str_replace('s-text:', '', $value);
                                    $a = oweb_parse_custom($tmp);
                                    if ($a) {
                                        $input_type = isset($a['type']) ? $a['type'] : $item[2];
                                        $input_type = in_array($input_type, array('text', 'date', 'email', 'tel', 'number', 'url'), true) ? $input_type : 'text';
                                        echo '<div class="form_date_wrapper">';
                                        echo '<label for="' . $item_name . '">' . urldecode($a['title']) . $required_asterix . ':</label>';
                                        foreach ($a as $key_a => $value_a) {
                                            if ('title' == $key_a || 'type' == $key_a) {
                                                continue;
                                            } else {
                                                echo '<input type="' . $input_type . '" class="form__input" name="' . $item_name . '" id="' . $item_name . '" placeholder="' . urldecode($value_a) . '"' . $required . '>';
                                            }
                                        }
                                        echo '</div>';
                                    }
                                    return;
                                }

                                if (! empty($value)) {
                                    $placeholder = $value;
                                } else {
                                    $placeholder = $item[1];
                                }

                                if ($fixed_field) {
                                    $item[2] = 'hidden';
                                }

                                switch ($item[2]) {
                                    case 'select':
                                        switch ($item[0]) {
                                            case 'country':
                                                include OWEB_PLUGIN_DIR . '/includes/country-list-german.html';
                                                break;
                                            case 'gender':
                                                echo '<select class="form__input form__select" name="' . $item_name . '" id="' . $item_name . '"' . $required . '>';
                                                echo '<option value="0">männlich</option>';
                                                echo '<option value="1">weiblich</option>';
                                                echo '<option value="2">Neutral/Sonstiges</option>';
                                                echo '</select>';
                                                break;
                                            case 'maritalStatus':
                                                echo '<select class="form__input form__select" name="' . $item_name . '" id="' . $item_name . '"' . $required . '>';
                                                echo '<option value="ledig">ledig</option>';
                                                echo '<option value="verheiratet">verheiratet</option>';
                                                echo '<option value="geschieden">geschieden</option>';
                                                echo '<option value="getrennt lebend">getrennt lebend</option>';
                                                echo '<option value="verwitwet">verwitwet</option>';
                                                echo '</select>';
                                                break;
                                        }
                                        break;
                                    case 'tel':
                                        echo '<input type="' . $item[2] . '" class="form__input" name="' . $item_name . '" id="' . $item_name . '" placeholder="' . $placeholder . $required_asterix . '" pattern="[0-9]{12}"' . $required . '>';
                                        break;
                                    case 'date':
                                        echo '<div class="form_date_wrapper">';
                                        echo '<label style="padding-right: 10px" for="' . $item_name . '">' . $placeholder . $required_asterix . '</label>';
                                        echo '<input type="' . $item[2] . '" class="form__input" name="' . $item_name . '" id="' . $item_name . '"' . $required . '>';
                                        echo '</div>';
                                        break;
                                    case 'email':
                                    case 'text':
                                        $maxlength = $item[3] > 0 ? 'maxlength="' . $item[3] . '" ' : '';
                                        echo '<input type="' . $item[2] . '" ' . $maxlength . 'class="form__input" name="' . $item_name . '" id="' . $item_name . '" placeholder="' . $placeholder . $required_asterix . '"' . $required . '>';
                                        break;
                                    case 'checkbox':
                                        echo '<div class="form__item_radio">';
                                        echo '<input type="checkbox" name="' . $item_name . '" id="' . $item_name . '" value="on"' . $required . '>';
                                        echo '<label for="' . $item_name . '">' . $placeholder . $required_asterix . '</label>';
                                        echo '</div>';
                                        break;
                                    case 'hidden':
                                        echo '<input type="hidden" name="' . $item_name . '" value="' . $value . '">';
                                }
                            }
                        }
                    }

                    /**
                     * Opt-in: when the definition carries a billing_block, the
                     * trailing billing section is split off and rendered after
                     * the participant wrapper so it always appears last and is
                     * never cloned together with the participants.
                     */
                    $oweb_billing_atts = null;
                    if (!empty($oweb_billing_block) && is_array($atts_user)) {
                        $atts_keys = array_keys($atts_user);
                        $split = null;
                        foreach ($atts_keys as $index => $k) {
                            if (str_starts_with($k, 'custom_field_block')) {
                                $split = $index;
                            }
                        }
                        if (null !== $split) {
                            $billing_keys = array_slice($atts_keys, $split);
                            $billing_flip = array_flip($billing_keys);
                            $oweb_billing_atts = array_intersect_key($atts_user, $billing_flip);
                            $atts_user = array_diff_key($atts_user, $billing_flip);
                        }
                    }

                    foreach ($atts_user as $key => $value) {
                        //echo "KEY: $key, VAL: $value.\n";
                        $guardian_prefix = "";
                        $invoice_recipient_prefix = "";
                        $legal_guardian_prefix = "";
                        $required = "";
                        $required_asterix = "";
                        $fixed_field = false;
                        switch ($key) {
                            case "single_person_mode":
                                $single_person_mode = true;
                                continue 2;
                            case "project_number":
                                if (str_starts_with($value, 's-multi:')) {
                                    $tmp = str_replace('s-multi:', '', $value);
                                    $a = oweb_parse_custom($tmp);
                                    if ($a) {
                                        echo '</div>';
                                        echo '<div class="form__item_grid_projects">';
                                        foreach ($a as $key_a => $value_a) {
                                            if ('title' != $key_a) {
                                                $multi_name = "$key-$key_a";
                                                echo '<div class="form__item_radio">';
                                                echo '<input class="oweb-retreat" id="' . $multi_name . '" name="' . $multi_name . '" type="checkbox" value="' . $key_a . '"/>';
                                                echo '<label for="' . $multi_name . '">' . $value_a . '</label>';
                                                echo '</div>';
                                            }
                                        }
                                        echo '</div>';
                                        echo '<div class="form__item_grid">';
                                    }
                                    continue 2;
                                }
                            case "x_optigem_client":
                            case "x_api_key":
                            case "paymentidentifier":
                            case "paymentmethod":
                                echo '<input type="hidden" name="' . $key . '" value="' . $value . '">';
                                continue 2;
                            case "participant":
                                echo '<input class="form__input" type="hidden" name="' . $key . '" value="' . $value . '">';
                                continue 2;
                            case "submit_button_text":
                                $submit_button_text = $value;
                                continue 2;
                            case "multiproject":
                                $a = oweb_parse_custom($value);
                                echo "Key 50: $a[50].\n";
                                var_dump($a);
                                continue 2;
                        }

                        if (str_starts_with($key, "line")) {
                            echo '</div>';
                            echo '<div class="form_divider"><span>' . $value . '</span>';
                            echo '</div>';
                            echo '<div class="form__item_grid">';
                            continue;
                        }

                        if (str_starts_with($key, "separator")) {
                            echo '</div>';
                            echo '<div class="form__separator"></div>';
                            echo '<div class="form__item_grid">';
                            continue;
                        }

                        if (str_starts_with($key, "custom_field_block")) {
                            /**
                             * Close the current fieldset
                             */
                            echo '</div>';
                            echo '</div>';
                            echo '</fieldset>';
                            /**
                             * And open a new one
                             */
                            echo '<fieldset class="form__field" id="form__field_custom">';
                            echo '<div class="cont_personal_data">';
                            echo '<div class="form__item_grid">';
                            continue;
                        }

                        oweb_render_legacy_field($key, $value);
                    }
                    ?>

                </div>
                <div class="form__custom_inputs form__item_grid">
                    <!-- Here the custom inputs will occur by clicking the button -->
                </div>
            </div>

            <?php
            foreach ($atts_user as $key => $value) {
                if ('legalguardian' == $key) {
                    echo '<button class="form__btn_add_g" type="button" id="form__btn_add_g">Betreuer einfügen</button>';
                }
            }
            ?>
        </fieldset>
    </div>

    <!-- The following wrapper elements will be copied by JavaScript when the button is click -->

    <div class="form_field_person_wrapper" id="form_field_person_wrapper"
        <?php if (true == $single_person_mode) echo "hidden"; ?>>
        <div class="field_wrapper" id="field_wrapper_p">
            <button class="form__btn_add_g" type="button" id="form__btn_add_p">Weitere Person einfügen</button>
        </div>
    </div>

    <?php
    /**
     * Opt-in billing block: render the billing address as the last section
     * after all participants so it is never cloned together with them.
     */
    if (is_array($oweb_billing_atts) && ! empty($oweb_billing_atts)) {
        echo '<fieldset class="form__field" id="form__field_custom" data-oweb-billing-block="1">';
        echo '<div class="cont_personal_data">';
        echo '<div class="form__item_grid">';
        foreach ($oweb_billing_atts as $key => $value) {
            if (str_starts_with($key, 'custom_field_block')) {
                continue;
            }
            if (str_starts_with($key, 'line')) {
                echo '</div>';
                echo '<div class="form_divider"><span>' . $value . '</span>';
                echo '</div>';
                echo '<div class="form__item_grid">';
                continue;
            }
            if (str_starts_with($key, 'separator')) {
                echo '</div>';
                echo '<div class="form__separator"></div>';
                echo '<div class="form__item_grid">';
                continue;
            }
            oweb_render_legacy_field($key, $value);
        }
        echo '</div>';
        echo '</div>';
        echo '</fieldset>';
    }
    ?>

    <div class="submit-button-container">
        <!-- <span class="form__add" id="form__add" onclick="changeText(this)">Weitere Person</span> -->
        <button class="form__btn" type="submit"><?php echo $submit_button_text; ?></button>
    </div>
</form>

<!-- Templete for guardian elements (class: form__guardian_wrapper) -->
<div class="hidden" id="form__guardian_templete">
    <fieldset class="form__field">
        <legend class="form__legend">Daten des gesetzlichen Betreuers</legend>
        <div class="cont_personal_data">
            <div class="form__flex_raw">
                <input type="text" maxlength="50" class="form__input" name="g_firstname" id="g_firstname"
                    placeholder="Vorname" required>
                <input type="text" maxlength="50" class="form__input" name="g_lastname" id="g_lastname"
                    placeholder="Nachnahme" required>
            </div>
            <div class="form__flex_raw">
                <input type="email" maxlength="255" class="form__input form__one_line" name="g_emailPrivate"
                    id="g_emailPrivate" placeholder="E-Mail (Privat)" required>
            </div>
            <div class="form__flex_raw">
                <input type="text" maxlength="50" class="form__input form__one_line" name="g_phonePrivate"
                    id="g_phonePrivate" placeholder="Telefonnummer (Privat)" required>
            </div>
            <div class="form__flex_raw">
                <input type="text" maxlength="50" class="form__input form__one_line" name="g_street" id="g_street"
                    placeholder="Straße und Hausnummer" required>
            </div>
            <div class="form__flex_raw">
                <input type="text" maxlength="10" class="form__input" name="g_postalCode" id="g_postalCode"
                    placeholder="Postleitzahl" required>
                <input type="text" maxlength="50" class="form__input" name="g_city" id="g_city"
                    placeholder="Ort / Stadt" required>
                <input type="text" maxlength="50" class="form__input" name="g_country" id="g_country" placeholder="Land"
                    required>
            </div>
        </div>
    </fieldset>
</div>
