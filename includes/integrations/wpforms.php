<?php

/**
 * Action that fires during form entry processing after initial field validation.
 *
 * @link   https://wpforms.com/developers/wpforms_process/
 *
 * @param  array  $fields    Sanitized entry field. values/properties.
 * @param  array  $entry     Original $_POST global.
 * @param  array  $form_data Form data and settings.
 */

/**
 * Change date separator format
 */
function wpf_dev_date_field_formats( $formats ) {
    // Adds new format 24-07-2021
    $formats[ 'Y-m-d' ] = 'Y-m-d';
    return $formats;
}
add_filter( 'wpforms_datetime_date_formats', 'wpf_dev_date_field_formats', 10, 1 );

/**
 * Show values in Dropdown, checkboxes, and Multiple Choice.
 *
 * @link https://wpforms.com/developers/add-field-values-for-dropdown-checkboxes-and-multiple-choice-fields/
 */
add_filter( 'wpforms_fields_show_options_setting', '__return_true' );

/**
 * Move the field description above the form field.
 *
 * @link   https://wpforms.com/developers/how-to-position-the-field-description-above-the-form-field/
 */
function wpf_dev_field_properties( $properties, $field, $form_data ) {

    $form_tags = $form_data['settings']['form_tags'];

    // Überprüfen, ob das Formular Tags hat
    if ( ! empty( $form_tags ) ) {
        if ( in_array( 'oweb_position_before', $form_tags ) ) {
            error_log( 'oweb_position_before detected' );

            $properties[ 'description' ][ 'position' ] = 'before';
        }
    }

    return $properties;
}
add_filter( 'wpforms_field_properties', 'wpf_dev_field_properties', 10, 3 );

function wpf_process_post_data( $fields, $entry, $form_data ) {
    global $oweb_error_msg;

    add_action( 'oweb_handle_post_data', 'wpf_handle_post_data', 10, 3 );

    $form_tags = $form_data['settings']['form_tags'];

    $ret = oweb_form_submit($fields, $form_tags);

    if ($oweb_error_msg) {
        wpforms()->process->errors[ $form_data[ 'id' ] ][ 'header' ] = esc_html__( $oweb_error_msg, 'plugin-domain' );
    }
}
add_action( 'wpforms_process', 'wpf_process_post_data', 10, 3 );

function wpf_handle_post_data($regdata, $post, $tags)
{
    $participant = null;
    $guardian    = null;
    $custom      = null;

    $gb = $regdata->get_option_gb();

    oweb_pr_debug('This is ' . __FUNCTION__ . '() .');

    if ($gb) {
        oweb_pr_debug("Guardian object will hold billing information.");
    } else {
        oweb_pr_debug("Guardian Billin is disabled.");
    }

    foreach ($post as $index => $field) {
        $key = $field['name'];

        if (isset($field['value_raw'])) {
            $value = $field['value_raw'];
        } else {
            $value = $field['value'];
        }

        oweb_pr_debug( 'Index: ' . $index . ', Name: ' . $key . '.' );

        switch ($key) {
            case "project_number":
                oweb_pr_debug( "Detected " . $key . "." );
                $regdata->set_project_number($value);
                break;
            case "participant":
                /**
                 * For now "participant" is an indicator for a new participant object.
                 */

                if ($participant) {
                    $regdata->finalize_and_add_participant($participant, $guardian, $custom);
                }

                /**
                 * Create the new participant array with the first enrty.
                 */
                oweb_pr_debug('Found a new participant.');
                $participant = array();
                break;
            default:
                if (str_starts_with($key, 'custom')) {
                    if (OWEB_Participant::has_attr($key)) {
                        $datafield = OWEB_Participant::get_datafield($key);
                        if ($custom) {
                            oweb_pr_debug("Custom: Adding field $key.");
                            $custom[$datafield] = $value;
                        } else {
                            oweb_pr_debug('found new custom object');
                            oweb_pr_debug("Custom: Adding field $key.");
                            $custom = array($datafield => $value);
                        }
                    }
                } elseif (str_starts_with($key, 'g_')) {
                    /**
                     * This is a new guardian element which
                     * belongs to the previous participant element.
                     */

                    /* remove the prefix 'g_' */
                    $key = substr_replace($key, '', 0, 2);

                    if (OWEB_Participant::has_attr($key)) {
                        $datafield = OWEB_Participant::get_datafield($key);
                        /* Create the array and/or add the new entry */
                        if ($guardian) {
                            oweb_pr_debug("Guardian: Adding field $key.");
                            $guardian[$datafield] = $value;
                        } else {
                            oweb_pr_debug("Found guardian field $key.");
                            $guardian = array($datafield => $value);
                        }
                    }
                } else {
                    /**
                     * This is a participant entry.
                     * So just add it.
                     */
                    if (OWEB_Participant::has_attr($key)) {
                        $datafield = OWEB_Participant::get_datafield($key);
                        oweb_pr_debug("Participant: Adding field $key.");

                        $participant[$datafield] = $value;
                    }
                }
        }
    }

    if ($participant) {
        $regdata->finalize_and_add_participant($participant, $guardian, $custom);
        oweb_pr_debug('Added participant data.');

        $participant = null;
    }

    if ($gb) {
        /**
         * Add guardian object to the first participant.
         */
        $regdata->add_guardian_by_id(0, $guardian);
    }
}
