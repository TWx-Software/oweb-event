<?php
/**
 * Elementor Pro integration for OPTIGEM registration forms.
 *
 * Elementor validates its form request before the form validation hook runs.
 *
 * @package OPTIGEM_Web_Event
 */

/**
 * Return the raw Elementor field definitions for a form record.
 *
 * @param object $record Elementor form record.
 * @return array
 */
function elforms_get_record_fields( $record ): array {
	if ( ! is_object( $record ) || ! method_exists( $record, 'get' ) ) {
		return array();
	}

	$fields = $record->get( 'fields' );

	return is_array( $fields ) ? $fields : array();
}

/**
 * Find a field by its Elementor field ID.
 *
 * @param array  $fields Raw Elementor fields.
 * @param string $field_id Elementor field ID.
 * @return array|null
 */
function elforms_find_record_field( array $fields, string $field_id ): ?array {
	foreach ( $fields as $key => $field ) {
		if ( ! is_array( $field ) ) {
			continue;
		}

		if ( in_array( $field_id, array( (string) $key, (string) ( $field['id'] ?? '' ) ), true ) ) {
			return $field;
		}
	}

	return null;
}

/**
 * Only process forms that explicitly contain the OPTIGEM project field.
 *
 * @param array $fields Raw Elementor fields.
 * @return bool
 */
function elforms_is_optigem_form( array $fields ): bool {
	return null !== elforms_find_record_field( $fields, 'project_number' );
}

/**
 * Convert Elementor fields to a post-data array when the normal form payload
 * is unavailable (for example in tests or non-standard integrations).
 *
 * @param array $fields Raw Elementor fields.
 * @return array
 */
function elforms_get_post_data( array $fields ): array {
	/*
	 * Elementor verifies its nonce and validates field data before calling this
	 * hook. Unslash the structured payload and sanitize its text values.
	 *
	 * phpcs:disable WordPress.Security.NonceVerification.Missing -- Elementor validates the AJAX nonce before this hook.
	 */
	if ( isset( $_POST['form_fields'] ) && is_array( $_POST['form_fields'] ) ) {
		return map_deep( wp_unslash( $_POST['form_fields'] ), 'sanitize_textarea_field' );
	}
	/* phpcs:enable WordPress.Security.NonceVerification.Missing */

	$post_data = array();
	foreach ( $fields as $key => $field ) {
		if ( ! is_array( $field ) ) {
			continue;
		}

		$field_id = (string) ( $field['id'] ?? $key );
		if ( array_key_exists( 'value', $field ) ) {
			$post_data[ $field_id ] = $field['value'];
		} elseif ( array_key_exists( 'raw_value', $field ) ) {
			$post_data[ $field_id ] = $field['raw_value'];
		}
	}

	return $post_data;
}

/**
 * Extract OPTIGEM tags from hidden Elementor fields.
 *
 * @param array $fields_raw Raw Elementor fields.
 * @param array $tags Tags are appended to this array.
 */
function elforms_extract_tags( array $fields_raw, array &$tags ): void {
	foreach ( $fields_raw as $field ) {
		if (
			! is_array( $field )
			|| 'hidden' !== ( $field['type'] ?? '' )
			|| 'tag' !== ( $field['title'] ?? '' )
		) {
			continue;
		}

		$value = $field['value'] ?? null;
		if ( is_scalar( $value ) && '' !== (string) $value ) {
			$tags[] = (string) $value;
		}
	}
}

/**
 * Check whether Elementor has already rejected this submission.
 *
 * @param object $handler Elementor AJAX handler.
 * @return bool
 */
function elforms_handler_has_errors( $handler ): bool {
	if ( ! is_object( $handler ) ) {
		return false;
	}

	if ( ! empty( $handler->errors ) ) {
		return true;
	}

	if (
		isset( $handler->messages )
		&& is_array( $handler->messages )
		&& ( ! empty( $handler->messages['error'] ) || ! empty( $handler->messages['admin_error'] ) )
	) {
		return true;
	}

	return isset( $handler->is_success ) && false === $handler->is_success;
}

/**
 * Attach an error that makes Elementor validation fail and display a message.
 *
 * Elementor's validation path checks field errors to decide whether actions
 * may run; add_error_message alone is not sufficient on all supported
 * Elementor Pro versions.
 *
 * @param object $handler Elementor AJAX handler.
 * @param array  $fields Raw Elementor fields.
 * @param string $message Error text.
 */
function elforms_add_validation_error( $handler, array $fields, string $message ): void {
	if ( ! is_object( $handler ) ) {
		return;
	}

	if ( method_exists( $handler, 'add_error' ) ) {
		$project_field = elforms_find_record_field( $fields, 'project_number' );
		$field_id      = is_array( $project_field ) ? (string) ( $project_field['id'] ?? 'project_number' ) : 'project_number';
		$handler->add_error( $field_id, $message );
	}

	if ( method_exists( $handler, 'add_error_message' ) ) {
		$handler->add_error_message( $message );
	}
}

/**
 * Process an OPTIGEM Elementor form during validation, before configured
 * Elementor actions (including email actions) are run.
 *
 * @param object $record Elementor form record.
 * @param object $handler Elementor AJAX handler.
 */
function elforms_process_data( $record, $handler ): void {
	$fields = elforms_get_record_fields( $record );
	if ( ! elforms_is_optigem_form( $fields ) ) {
		return;
	}

	// Do not send invalid Elementor submissions to OPTIGEM.
	if ( elforms_handler_has_errors( $handler ) ) {
		return;
	}

	global $oweb_error_msg;
	$oweb_error_msg = null;

	$post_data = elforms_get_post_data( $fields );
	$tags      = array();
	elforms_extract_tags( $fields, $tags );

	add_action( 'oweb_handle_post_data', 'elfroms_handle_post_data', 10, 2 );

	$ret = oweb_form_submit( $post_data, $tags, false );
	if ( null !== $ret && $ret < 0 ) {
		$message = ! empty( $oweb_error_msg )
			? (string) $oweb_error_msg
			: 'Die Anmeldung konnte nicht an OPTIGEM übermittelt werden.';
		elforms_add_validation_error( $handler, $fields, $message );
		oweb_pr_debug( 'OPTIGEM rejected the Elementor form submission.' );
	}
}

// Elementor's validation hook runs before configured form actions.
add_action( 'elementor_pro/forms/validation', 'elforms_process_data', 99, 2 );

/**
 * Safely read a participant field. Scalar values are valid for single-person
 * forms and are shared by participants when the field is outside a repeater.
 *
 * @param mixed      $field Submitted field value.
 * @param int|string $index Participant index.
 * @return mixed|null
 */
function elforms_participant_field_value( $field, $index ) {
	if ( ! is_array( $field ) ) {
		return $field;
	}

	return array_key_exists( $index, $field ) ? $field[ $index ] : null;
}

/**
 * Handles the post data given and prepares the registration data object.
 *
 * @param OWEB_Reg_Data $regdata Registration data object.
 * @param array         $post Main post data array.
 */
function elfroms_handle_post_data( $regdata, $post ): void {
	global $oweb_error_msg;

	$firstnames = $post['firstname'] ?? null;
	if ( is_array( $firstnames ) ) {
		$indices = array();
		foreach ( $firstnames as $index => $firstname ) {
			if ( is_scalar( $firstname ) && '' !== trim( (string) $firstname ) ) {
				$indices[] = $index;
			}
		}
	} elseif ( is_scalar( $firstnames ) && '' !== trim( (string) $firstnames ) ) {
		// Elementor forms without a repeater submit participant fields as scalars.
		$indices = array( 0 );
	} else {
		$indices = array();
	}

	if ( empty( $indices ) ) {
		$oweb_error_msg = OWEB_WP_CONTEXT
			? __( 'Bitte geben Sie mindestens einen Teilnehmer an.', 'oweb-event' )
			: 'Bitte geben Sie mindestens einen Teilnehmer an.';
		oweb_pr_debug( 'Elementor form has no valid participant.' );
		return;
	}

	$guardian_billing = $regdata->get_option_gb();
	$invoice_guardian = null;

	foreach ( $indices as $participant_number => $index ) {
		$participant = array();
		$guardian    = array();
		$custom      = array();

		foreach ( $post as $key => $field ) {
			if ( 'project_number' === $key ) {
				if ( is_scalar( $field ) && '' !== (string) $field ) {
					$regdata->set_project_number( (int) $field );
				}
				continue;
			}

			if ( str_starts_with( (string) $key, 'custom' ) ) {
				if ( OWEB_Participant::has_attr( (string) $key ) ) {
					$value = elforms_participant_field_value( $field, $index );
					if ( null !== $value ) {
						$datafield            = OWEB_Participant::get_datafield( (string) $key );
						$custom[ $datafield ] = $value;
					}
				}
				continue;
			}

			if ( str_starts_with( (string) $key, 'g_' ) ) {
				$lookup_key = substr( (string) $key, 2 );
				if ( OWEB_Participant::has_attr( $lookup_key ) ) {
					$value = elforms_participant_field_value( $field, $index );
					if ( null !== $value ) {
						$datafield              = OWEB_Participant::get_datafield( $lookup_key );
						$guardian[ $datafield ] = $value;
					}
				}
				continue;
			}

			if ( OWEB_Participant::has_attr( (string) $key ) ) {
				$value = elforms_participant_field_value( $field, $index );
				if ( null !== $value ) {
					$datafield                 = OWEB_Participant::get_datafield( (string) $key );
					$participant[ $datafield ] = $value;
				}
			}
		}

		// The first name is the required identity field for a valid participant.
		if ( empty( $participant['firstname'] ) ) {
			continue;
		}

		$regdata->finalize_and_add_participant(
			$participant,
			$guardian_billing ? null : $guardian,
			$custom
		);

		if ( $guardian_billing && 0 === $participant_number ) {
			$invoice_guardian = $guardian;
		}
	}

	if ( $guardian_billing && ! empty( $invoice_guardian ) ) {
		$regdata->add_guardian_by_id( 0, $invoice_guardian );
	}
}
