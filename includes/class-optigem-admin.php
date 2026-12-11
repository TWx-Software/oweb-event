<?php
// includes/class-optigem-admin.php

/**
 * Handles all administration-side functionality for the plugin.
 */
class OWeb_Admin {

    /**
     * Constructor: Register all necessary WordPress hooks.
     */
    public function __construct() {
        add_action('admin_menu', array( $this, 'add_admin_menu_page' ));
        add_action('admin_init', array( $this, 'settings_init' ));
    }

    /**
     * Add the top-level menu page to the admin navigation bar.
     */
    public function add_admin_menu_page() {
        // Path adjusted because the asset is in the parent directory's 'assets' folder
        $icon_url = plugins_url( 'assets/oweb-logo-20x20.png', OWEB_PLUGIN );

        add_menu_page(
            'OPTIGEM Web Event Einstellungen',       // Page title
            'OPTIGEM Web Event',                     // Menu title
            'manage_options',                        // Capability
            'optigem-web-event-config',              // Menu slug
            array( $this, 'options_page_html' ),     // Render callback function
            $icon_url,                               // Icon URL
            30                                       // Position
        );
    }

    /**
     * Register settings, sections, and fields using the Settings API.
     */
    public function settings_init() {
        register_setting(
            'optigemWebEventGroup',
            'optigem_web_event_settings',
            array( $this, 'sanitize_settings' )
        );

        add_settings_section(
            'optigem_web_event_section_developers',
            'API Konfiguration',
            array( $this, 'section_developers_callback' ),
            'optigem-web-event-config'
        );

        add_settings_field(
            'optigem_web_event_field_api_url',
            'REST API URL',
            array( $this, 'field_api_url_render' ),
            'optigem-web-event-config',
            'optigem_web_event_section_developers'
        );

        add_settings_field(
            'optigem_web_event_field_api_key',
            'API Key',
            array( $this, 'field_api_key_render' ),
            'optigem-web-event-config',
            'optigem_web_event_section_developers'
        );

        add_settings_field(
            'optigem_web_event_field_integration_mode',
            'Integrationsmodus',
            array( $this, 'field_integration_mode_render' ),
            'optigem-web-event-config',
            'optigem_web_event_section_developers'
        );

        add_settings_field(
            'optigem_web_event_field_optigem_client',
            'Mandant',
            array( $this, 'field_optigem_client_render' ),
            'optigem-web-event-config',
            'optigem_web_event_section_developers'
        );

        add_settings_field(
            'optigem_web_event_field_shortcode_recaptcha_enabled',
            'Shortcode reCAPTCHA aktivieren',
            array( $this, 'field_shortcode_recaptcha_enabled_render' ),
            'optigem-web-event-config',
            'optigem_web_event_section_developers'
        );

        add_settings_field(
            'optigem_web_event_field_shortcode_recaptcha_site_key',
            'Shortcode reCAPTCHA Site Key',
            array( $this, 'field_shortcode_recaptcha_site_key_render' ),
            'optigem-web-event-config',
            'optigem_web_event_section_developers'
        );

        add_settings_field(
            'optigem_web_event_field_shortcode_recaptcha_secret_key',
            'Shortcode reCAPTCHA Secret Key',
            array( $this, 'field_shortcode_recaptcha_secret_key_render' ),
            'optigem-web-event-config',
            'optigem_web_event_section_developers'
        );

        add_settings_field(
            'optigem_web_event_field_shortcode_recaptcha_min_score',
            'Shortcode reCAPTCHA Mindestscore',
            array( $this, 'field_shortcode_recaptcha_min_score_render' ),
            'optigem-web-event-config',
            'optigem_web_event_section_developers'
        );

        add_settings_field(
            'optigem_web_event_field_shortcode_recaptcha_action',
            'Shortcode reCAPTCHA Action',
            array( $this, 'field_shortcode_recaptcha_action_render' ),
            'optigem-web-event-config',
            'optigem_web_event_section_developers'
        );
    }

    /**
     * Sanitize settings before storing them.
     *
     * @param array $input Raw settings data.
     * @return array
     */
    public function sanitize_settings( $input ) {
        $sanitized = is_array( $input ) ? $input : array();
        $old_options = get_option('optigem_web_event_settings');

        $sanitized['api_url'] = isset( $input['api_url'] ) ? esc_url_raw( $input['api_url'] ) : '';
        $new_key = isset( $input['api_key'] ) ? sanitize_text_field( $input['api_key'] ) : '';
        if (!empty($new_key) && !str_starts_with($new_key, OWEB_ENC_PREFIX)) {
            $sanitized['api_key'] = oweb_encrypt($new_key);
        } elseif (!empty($old_options['api_key'])) {
            $sanitized['api_key'] = $old_options['api_key'];
        } else {
            $sanitized['api_key'] = '';
        }
        $sanitized['integration_mode'] = isset( $input['integration_mode'] ) ? sanitize_text_field( $input['integration_mode'] ) : 'shortcode';
        $sanitized['optigem_client'] = isset( $input['optigem_client'] ) ? sanitize_text_field( $input['optigem_client'] ) : '';
        $sanitized['shortcode_recaptcha_enabled'] = ! empty( $input['shortcode_recaptcha_enabled'] ) ? '1' : '0';
        $sanitized['shortcode_recaptcha_site_key'] = isset( $input['shortcode_recaptcha_site_key'] ) ? sanitize_text_field( $input['shortcode_recaptcha_site_key'] ) : '';
        $new_recaptcha_secret = isset( $input['shortcode_recaptcha_secret_key'] ) ? sanitize_text_field( $input['shortcode_recaptcha_secret_key'] ) : '';
        if (!empty($new_recaptcha_secret) && !str_starts_with($new_recaptcha_secret, OWEB_ENC_PREFIX)) {
            $sanitized['shortcode_recaptcha_secret_key'] = oweb_encrypt($new_recaptcha_secret);
        } elseif (!empty($old_options['shortcode_recaptcha_secret_key'])) {
            $sanitized['shortcode_recaptcha_secret_key'] = $old_options['shortcode_recaptcha_secret_key'];
        } else {
            $sanitized['shortcode_recaptcha_secret_key'] = '';
        }
        $recaptcha_min_score = isset( $input['shortcode_recaptcha_min_score'] )
            ? max( 0, min( 1, floatval( $input['shortcode_recaptcha_min_score'] ) ) )
            : OWEB_RECAPTCHA_DEFAULT_MIN_SCORE;
        $sanitized['shortcode_recaptcha_min_score'] = $recaptcha_min_score;
        $sanitized['shortcode_recaptcha_action'] = isset( $input['shortcode_recaptcha_action'] ) ? sanitize_key( $input['shortcode_recaptcha_action'] ) : OWEB_RECAPTCHA_DEFAULT_ACTION;

        return $sanitized;
    }

    /**
     * Render callback for the API URL field.
     */
    public function field_api_url_render() {
        $options = get_option('optigem_web_event_settings');
        ?>
        <input type='text' name='optigem_web_event_settings[api_url]' value='<?php echo isset($options['api_url']) ? esc_attr($options['api_url']) : ''; ?>' class="regular-text ltr">
        <?php
    }

    /**
     * Render callback for the API Key field.
     */
    public function field_api_key_render() {
        $options = get_option('optigem_web_event_settings');
        $has_key = ! empty( $options['api_key'] );
        ?>
        <input type='password' name='optigem_web_event_settings[api_key]' value='' class="regular-text ltr" placeholder="<?php echo $has_key ? 'Aktuell ist ein API-Key hinterlegt (verschlüsselt gespeichert)' : 'API-Key eingeben'; ?>">
        <p class="description"><?php echo $has_key ? 'Leer lassen, um den aktuellen Schlüssel zu behalten.' : ''; ?></p>
        <?php
    }

    /**
     * Render callback for the integration options combo field.
     */
    public function field_integration_mode_render() {
        $options = get_option('optigem_web_event_settings');
        $selected_mode = isset($options['integration_mode']) ? sanitize_text_field($options['integration_mode']) : 'wpforms';

        $modes = array(
            'shortcode' => 'Shortcode Only',
            'wpforms'   => 'WPForms',
            'elementor'   => 'ElementorForms',
        );
        ?>
        <select name='optigem_web_event_settings[integration_mode]'>
            <?php foreach ( $modes as $value => $label ) : ?>
                <option value='<?php echo esc_attr( $value ); ?>' <?php selected( $selected_mode, $value ); ?>>
                    <?php echo esc_html( $label ); ?>
                </option>
            <?php endforeach; ?>
        </select>
        <?php
    }

    /**
     * Render callback for the OPTIGEM Client field.
     */
    public function field_optigem_client_render() {
        $options = get_option('optigem_web_event_settings');
        $value = $options['optigem_client'];
        ?>
        <input
            type='number'           /* Zeigt auf Mobilgeräten eine numerische Tastatur */
            name='optigem_web_event_settings[optigem_client]'
            value='<?php echo isset($value) ? esc_attr($value) : ''; ?>'
            size='10'               /* Macht das Feld optisch kleiner */
            inputmode='numeric'     /* Semantische Hilfe für Browser/Geräte */
            pattern='[0-9]*'        /* Erlaubt nur Ziffern (Client-Side Validierung) */
            class='small-text'      /* WordPress CSS Klasse für kleine Felder */
        />
        <p class="description">Bitte nur Ziffern eingeben.</p>
        <?php
    }

    /**
     * Render callback for the shortcode reCAPTCHA toggle.
     */
    public function field_shortcode_recaptcha_enabled_render() {
        $options = get_option('optigem_web_event_settings');
        $value = isset( $options['shortcode_recaptcha_enabled'] ) ? $options['shortcode_recaptcha_enabled'] : '0';
        ?>
        <label>
            <input type='checkbox' name='optigem_web_event_settings[shortcode_recaptcha_enabled]' value='1' <?php checked( $value, '1' ); ?>>
            Shortcode-Formulare mit Google reCAPTCHA v3 schützen
        </label>
        <?php
    }

    /**
     * Render callback for the shortcode reCAPTCHA site key.
     */
    public function field_shortcode_recaptcha_site_key_render() {
        $options = get_option('optigem_web_event_settings');
        ?>
        <input type='text' name='optigem_web_event_settings[shortcode_recaptcha_site_key]' value='<?php echo isset( $options['shortcode_recaptcha_site_key'] ) ? esc_attr( $options['shortcode_recaptcha_site_key'] ) : ''; ?>' class="regular-text ltr">
        <?php
    }

    /**
     * Render callback for the shortcode reCAPTCHA secret key.
     */
    public function field_shortcode_recaptcha_secret_key_render() {
        $options = get_option('optigem_web_event_settings');
        $has_key = ! empty( $options['shortcode_recaptcha_secret_key'] );
        ?>
        <input type='password' name='optigem_web_event_settings[shortcode_recaptcha_secret_key]' value='' class="regular-text ltr" placeholder="<?php echo $has_key ? 'Aktuell ist ein Secret-Key hinterlegt (verschlüsselt gespeichert)' : 'Secret-Key eingeben'; ?>">
        <p class="description"><?php echo $has_key ? 'Leer lassen, um den aktuellen Schlüssel zu behalten.' : ''; ?></p>
        <?php
    }

    /**
     * Render callback for the shortcode reCAPTCHA minimum score.
     */
    public function field_shortcode_recaptcha_min_score_render() {
        $options = get_option('optigem_web_event_settings');
        $value = isset( $options['shortcode_recaptcha_min_score'] ) ? $options['shortcode_recaptcha_min_score'] : OWEB_RECAPTCHA_DEFAULT_MIN_SCORE;
        ?>
        <input
            type='number'
            name='optigem_web_event_settings[shortcode_recaptcha_min_score]'
            value='<?php echo esc_attr( $value ); ?>'
            step='0.1'
            min='0'
            max='1'
            class='small-text'
        />
        <p class="description">Wertebereich 0.0 bis 1.0. Höhere Werte blockieren eher verdächtige Einsendungen, niedrigere Werte lassen mehr Einsendungen durch.</p>
        <?php
    }

    /**
     * Render callback for the shortcode reCAPTCHA action name.
     */
    public function field_shortcode_recaptcha_action_render() {
        $options = get_option('optigem_web_event_settings');
        $value = isset( $options['shortcode_recaptcha_action'] ) ? $options['shortcode_recaptcha_action'] : OWEB_RECAPTCHA_DEFAULT_ACTION;
        ?>
        <input type='text' name='optigem_web_event_settings[shortcode_recaptcha_action]' value='<?php echo esc_attr( $value ); ?>' class="regular-text ltr">
        <p class="description">Nur Kleinbuchstaben, Zahlen und Unterstriche verwenden.</p>
        <?php
    }

    /**
     * Render callback for the section explanatory text.
     */
    public function section_developers_callback() {
        echo 'Geben Sie hier die URL der OPTIGEM WEB Event REST-API und den zugehörigen API-Schlüssel ein.';
    }

    /**
     * Render callback for the main options page HTML.
     */
    public function options_page_html() {
        if (!current_user_can('manage_options')) {
            return;
        }
        ?>
        <div class="wrap">
            <h1><?php echo esc_html(get_admin_page_title()); ?></h1>
            <form action="options.php" method="post">
                <?php
                settings_fields('optigemWebEventGroup');
                do_settings_sections('optigem-web-event-config');
                submit_button('Einstellungen speichern');
                ?>
            </form>
        </div>
        <?php
    }
}
