<?php

/**
 * Converts legacy shortcode attributes into an OWEB_Form_Definition.
 *
 * The legacy shortcode syntax uses string prefixes on the attribute keys and
 * special value encodings. This parser interprets exactly the same rules the
 * legacy template (forms/form-dynamic-generic.php) applies, so definitions and
 * legacy shortcodes remain interchangeable:
 *
 *   - r_  required field
 *   - g_  guardian attribute
 *   - fix_  fixed (hidden) field with a value
 *   - s-box:        <select> generated from a custom string
 *   - s-text:       text field with an explicit label
 *   - s-atb:        privacy (ATB) checkbox with a link
 *   - s-atb-accepted: confirmation text field
 *   - s-multi:      multi-project checkboxes (only on project_number)
 */
class OWEB_Legacy_Shortcode_Parser {

	/**
	 * Parses a legacy shortcode attribute array into a definition.
	 *
	 * @param array $atts
	 * @return OWEB_Form_Definition
	 */
	public static function parse( array $atts ): OWEB_Form_Definition {
		$definition = new OWEB_Form_Definition();

		if ( isset( $atts['info'] ) && is_scalar( $atts['info'] ) ) {
			$definition->info = (string) $atts['info'];
		}

		foreach ( $atts as $key => $value ) {
			if ( ! is_string( $key ) ) {
				continue;
			}

			switch ( $key ) {
				case 'single_person_mode':
					$definition->single_person_mode = true;
					$definition->rows[]             = array( 'kind' => OWEB_Form_Definition::KIND_SINGLE_PERSON_MODE );
					continue 2;

				case 'project_number':
					$definition->rows[] = self::parse_project_number( $value );
					continue 2;

case 'x_optigem_client':
			case 'x_api_key':
			case 'paymentidentifier':
			case 'paymentmethod':
				$definition->rows[] = array(
					'kind'  => OWEB_Form_Definition::KIND_HIDDEN,
					'key'   => $key,
					'value' => (string) $value,
				);
				continue 2;

				case 'participant':
					$definition->rows[] = array(
						'kind'  => OWEB_Form_Definition::KIND_PARTICIPANT,
						'value' => (string) $value,
					);
					continue 2;

				case 'submit_button_text':
					$definition->submit_button_text = (string) $value;
					continue 2;

				case 'multiproject':
					// Legacy debug leftover, produces no output.
					continue 2;

				case 'legalguardian':
					$definition->has_guardian_button = true;
					continue 2;

				case 'type':
				case 'id':
				case 'info':
					continue 2;
			}

			if ( str_starts_with( $key, 'line' ) ) {
				$definition->rows[] = array(
					'kind'  => OWEB_Form_Definition::KIND_LINE,
					'key'   => $key,
					'title' => (string) $value,
				);
				continue;
			}

			if ( str_starts_with( $key, 'separator' ) ) {
				$definition->rows[] = array(
					'kind' => OWEB_Form_Definition::KIND_SEPARATOR,
					'key'  => $key,
				);
				continue;
			}

			if ( str_starts_with( $key, 'custom_field_block' ) ) {
				$definition->rows[] = array( 'kind' => OWEB_Form_Definition::KIND_FIELDSET_BLOCK );
				continue;
			}

			$row = self::parse_field( $key, $value );

			if ( $row ) {
				$definition->rows[] = $row;
			}
		}

		return $definition;
	}

	/**
	 * Parses a single field row from a legacy attribute key/value pair.
	 *
	 * @param string $key
	 * @param mixed  $value
	 * @return array|null
	 */
	private static function parse_field( string $key, $value ): ?array {
		$fixed             = false;
		$required          = false;
		$guardian          = false;
		$invoice_recipient = false;
		$legal_guardian    = false;

		if ( str_starts_with( $key, 'ir_' ) ) {
			$key               = substr( $key, 3 );
			$invoice_recipient = true;
		}

		if ( preg_match( '/^lg(\d*)_(.+)$/', $key, $m ) ) {
			$key                 = $m[2];
			$legal_guardian      = true;
			$legal_guardian_group = '' === $m[1] ? 1 : (int) $m[1];
		}

		if ( str_starts_with( $key, 'fix_' ) ) {
			$key   = substr( $key, 4 );
			$fixed = true;
		}

		if ( str_starts_with( $key, 'r_' ) ) {
			$key      = substr( $key, 2 );
			$required = true;
		}

		if ( str_starts_with( $key, 'g_' ) ) {
			$key      = substr( $key, 2 );
			$guardian = true;
		}

		$value = (string) $value;
		$base  = array(
			'api_field' => $key,
			'required'  => $required,
			'guardian'  => $guardian,
			'fixed'     => $fixed,
		);

		if ( $invoice_recipient ) {
			$base['invoice_recipient'] = true;
		}

		if ( $legal_guardian ) {
			$base['legal_guardian']       = true;
			$base['legal_guardian_group'] = $legal_guardian_group;
		}

		if ( str_starts_with( $value, 's-atb:' ) ) {
			return $base + array(
				'kind'    => OWEB_Form_Definition::KIND_FIELD,
				'special' => 'atb',
				'link'    => substr( $value, 6 ),
			);
		}

		if ( str_starts_with( $value, 's-atb-accepted:' ) ) {
			return $base + array(
				'kind'    => OWEB_Form_Definition::KIND_FIELD,
				'special' => 'atb_accepted',
				'text'    => substr( $value, 15 ),
			);
		}

		if ( ! OWEB_Participant::get_item( $key ) ) {
			return null;
		}

		if ( str_starts_with( $value, 's-box:' ) ) {
			$custom = oweb_parse_custom( substr( $value, 6 ) );

			if ( ! $custom ) {
				return null;
			}

			$options = $custom;
			$title   = isset( $custom['title'] ) ? $custom['title'] : '';
			unset( $options['title'] );

			return $base + array(
				'kind'    => OWEB_Form_Definition::KIND_FIELD,
				'special' => 'box',
				'title'   => $title,
				'options' => $options,
			);
		}

		if ( str_starts_with( $value, 's-text:' ) ) {
			$custom = oweb_parse_custom( substr( $value, 7 ) );

			if ( ! $custom ) {
				return null;
			}

			$title       = isset( $custom['title'] ) ? $custom['title'] : '';
			$type        = isset( $custom['type'] ) ? $custom['type'] : '';
			$placeholder = '';
			foreach ( $custom as $custom_key => $custom_value ) {
				if ( 'title' === $custom_key || 'type' === $custom_key ) {
					continue;
				}
				$placeholder = $custom_value;
				break;
			}

			$row = array(
				'kind'        => OWEB_Form_Definition::KIND_FIELD,
				'special'     => 'text',
				'title'       => $title,
				'placeholder' => $placeholder,
			);

			if ( '' !== $type ) {
				$row['type'] = $type;
			}

			return $base + $row;
		}

		return $base + array(
			'kind'        => OWEB_Form_Definition::KIND_FIELD,
			'placeholder' => $value,
			'fixed_value' => $value,
		);
	}

	/**
	 * Parses the project_number attribute.
	 *
	 * @param mixed $value
	 * @return array
	 */
	private static function parse_project_number( $value ): array {
		$value = (string) $value;

		if ( str_starts_with( $value, 's-multi:' ) ) {
			$custom = oweb_parse_custom( substr( $value, 8 ) );

			if ( $custom ) {
				$projects = $custom;
				$title    = isset( $custom['title'] ) ? $custom['title'] : '';
				unset( $projects['title'] );

				return array(
					'kind'     => OWEB_Form_Definition::KIND_PROJECT_NUMBER,
					'multi'    => true,
					'title'    => $title,
					'projects' => $projects,
				);
			}
		}

		return array(
			'kind'  => OWEB_Form_Definition::KIND_PROJECT_NUMBER,
			'multi' => false,
			'value' => $value,
		);
	}
}
