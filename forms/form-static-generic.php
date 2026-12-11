<?php

/**
 * Add Google Fonts & Icons
 */
add_action('wp_head', function () { ?>

<link
    href="https://fonts.googleapis.com/icon?family=Material+Icons|Material+Icons+Outlined|Material+Icons+Round|Material+Icons+Sharp|Material+Icons+Two+Tone"
    rel="stylesheet" />

<?php });

?>

<?php
$oweb_recaptcha_settings = oweb_get_shortcode_recaptcha_form_settings();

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
    data-recaptcha-enabled="<?php echo esc_attr( $oweb_recaptcha_settings['enabled'] ? '1' : '0' ); ?>"
    data-recaptcha-site-key="<?php echo esc_attr( $oweb_recaptcha_settings['site_key'] ); ?>"
    data-recaptcha-action="<?php echo esc_attr( $oweb_recaptcha_settings['action'] ); ?>"
    data-recaptcha-load-error="<?php echo esc_attr( $oweb_recaptcha_settings['load_error'] ); ?>"
    data-recaptcha-verify-error="<?php echo esc_attr( $oweb_recaptcha_settings['verify_error'] ); ?>"
>
    <input type="hidden" name="oweb-reg-form" value="oweb-reg-form">
    <input type="hidden" name="oweb_recaptcha_token" value="">
    <?php oweb_csrf_field('oweb_form_action', '_wpnonce'); ?>

    <!-- The wrapper element for one participant -->
    <div class="participant_wrapper" id="participant_wrapper">
        <fieldset class="form__field" id="form__field">
            <legend class="form__legend">Teilnehmer</legend>

            <!-- The first/default participant data -->
            <div class="cont_personal_data">
                <div class="form__flex_raw">
                    <input type="text" maxlength="50" class="form__input" name="firstname" id="firstname"
                        placeholder="Vorname" required>
                    <input type="text" maxlength="50" class="form__input" name="lastname" id="lastname"
                        placeholder="Nachnahme" required>
                </div>
                <div class="form__item_normal">
                    <input type="email" maxlength="255" class="form__input form__one_line" name="emailPrivate"
                        id="emailPrivate" placeholder="E-Mail (Privat)" required>
                    <input type="text" maxlength="50" class="form__input form__one_line" name="phonePrivate"
                        id="phonePrivate" placeholder="Telefonnummer (Privat)" required>
                    <input type="text" maxlength="50" class="form__input form__one_line" name="street" id="street"
                        placeholder="Straße und Hausnummer" required>
                </div>
                <div class="form__flex_raw">
                    <input type="text" maxlength="10" class="form__input" name="postalCode" id="postalCode"
                        placeholder="Postleitzahl" required>
                    <input type="text" maxlength="50" class="form__input" name="city" id="city"
                        placeholder="Ort / Stadt" required>
                    <input type="text" maxlength="50" class="form__input" name="country" id="country" placeholder="Land"
                        required>
                    <input type="text" maxlength="50" class="form__input" name="pricecategory" id="pricecategory"
                        placeholder="Preiskategorie" required>
                </div>
                <div class="form__custom_inputs">
                    <!-- Here the custom inputs will occur by clicking the button -->
                </div>
            </div>

            <button class="form__btn_add_g" type="button" id="form__btn_add_g">Betreuer einfügen</button>
            <button class="form__btn_add_g" type="button" id="form__btn_add_c">Sonderfeld einfügen</button>

        </fieldset>
    </div>

    <!-- The following wrapper elements will be copied by JavaScript when the button is click -->

    <div class="form_field_person_wrapper" id="form_field_person_wrapper">
        <div class="field_wrapper" id="field_wrapper_p">
            <fieldset class="form__field" id="field_set_p">
                <button class="form__btn_add_g" type="button" id="form__btn_add_p">Person einfügen</button>
            </fieldset>
        </div>
    </div>
    <div class="">
        <!-- <span class="form__add" id="form__add" onclick="changeText(this)">Weitere Person</span> -->
        <button class="form__btn" type="submit">Einreichen</button>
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