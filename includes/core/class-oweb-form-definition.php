<?php

/**
 * The canonical, structured model of an OPTIGEM WEB registration form.
 *
 * A definition is fully WP-free: it can be serialized to JSON, stored via the
 * OWEB_Form_Store abstraction and rendered by OWEB_Renderer in both the
 * WordPress and the standalone environment.
 *
 * Row kinds:
 *   - field            ['kind','api_field','placeholder','required','guardian','fixed','fixed_value','special','title','options','link','text']
 *   - line             ['kind','title']
 *   - separator        ['kind']
 *   - fieldset_block   ['kind']
 *   - billing_block    ['kind']
 *   - project_number   ['kind','multi','value','title','projects']
 *   - hidden           ['kind','key','value']
 *   - participant      ['kind','value']
 *   - single_person_mode ['kind']
 */
class OWEB_Form_Definition {

	const KIND_FIELD              = 'field';
	const KIND_LINE               = 'line';
	const KIND_SEPARATOR          = 'separator';
	const KIND_FIELDSET_BLOCK     = 'fieldset_block';
	const KIND_BILLING_BLOCK      = 'billing_block';
	const KIND_PROJECT_NUMBER     = 'project_number';
	const KIND_HIDDEN             = 'hidden';
	const KIND_PARTICIPANT        = 'participant';
	const KIND_SINGLE_PERSON_MODE = 'single_person_mode';

	const VALID_KINDS = array(
		self::KIND_FIELD,
		self::KIND_LINE,
		self::KIND_SEPARATOR,
		self::KIND_FIELDSET_BLOCK,
		self::KIND_BILLING_BLOCK,
		self::KIND_PROJECT_NUMBER,
		self::KIND_HIDDEN,
		self::KIND_PARTICIPANT,
		self::KIND_SINGLE_PERSON_MODE,
	);

	/** Unique machine readable id (used as store key / shortcode id). */
	public $id = '';

	/** Form title (rendered as <h3>). */
	public $title = 'OPTIGEM WEB Event Registration';

	/** Intro paragraph rendered below the title. */
	public $info = 'Bitte das folgende Formular ausfüllen.';

	/** Label of the submit button. */
	public $submit_button_text = 'Einreichen';

	/** Hides the "add another participant" button when true. */
	public $single_person_mode = false;

	/** Renders the "add guardian" button when true. */
	public $has_guardian_button = false;

	/** Behaviour tags, e.g. oweb_guardian_billing, oweb_dryrun. */
	public $tags = array();

	/**
	 * Optional category used to group form templates. Plain metadata: the
	 * renderer and the form store ignore it.
	 *
	 * @var string
	 */
	public $category = '';

	/** Ordered list of rows describing the form layout. */
	public $rows = array();

	/**
	 * Builds the plain-array representation of the definition.
	 *
	 * @return array
	 */
	public function to_array(): array {
		return array(
			'id'                  => $this->id,
			'title'               => $this->title,
			'info'                => $this->info,
			'submit_button_text'  => $this->submit_button_text,
			'single_person_mode'  => $this->single_person_mode,
			'has_guardian_button' => $this->has_guardian_button,
			'tags'                => array_values( $this->tags ),
			'category'            => $this->category,
			'rows'                => $this->rows,
		);
	}

	/**
	 * Creates a definition from a plain-array representation.
	 *
	 * @param array $data
	 * @return OWEB_Form_Definition
	 */
	public static function from_array( array $data ): OWEB_Form_Definition {
		$definition = new self();

		foreach ( array( 'id', 'title', 'info', 'submit_button_text' ) as $key ) {
			if ( isset( $data[ $key ] ) && is_scalar( $data[ $key ] ) ) {
				$definition->{$key} = (string) $data[ $key ];
			}
		}

		if ( isset( $data['category'] ) && is_scalar( $data['category'] ) ) {
			$definition->category = (string) $data['category'];
		}

		if ( isset( $data['single_person_mode'] ) ) {
			$definition->single_person_mode = (bool) $data['single_person_mode'];
		}

		if ( isset( $data['has_guardian_button'] ) ) {
			$definition->has_guardian_button = (bool) $data['has_guardian_button'];
		}

		if ( isset( $data['tags'] ) && is_array( $data['tags'] ) ) {
			$definition->tags = array_values( array_map( 'strval', $data['tags'] ) );
		}

		if ( isset( $data['rows'] ) && is_array( $data['rows'] ) ) {
			$definition->rows = self::sanitize_rows( $data['rows'] );
		}

		return $definition;
	}

	/**
	 * Returns the JSON representation of the definition.
	 *
	 * @return string
	 */
	public function to_json(): string {
		if ( function_exists( 'wp_json_encode' ) ) {
			return (string) wp_json_encode( $this->to_array(), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES );
		}

		return (string) json_encode( $this->to_array(), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES );
	}

	/**
	 * Creates a definition from its JSON representation, or null on failure.
	 *
	 * @param string $json
	 * @return OWEB_Form_Definition|null
	 */
	public static function from_json( string $json ): ?OWEB_Form_Definition {
		$data = json_decode( $json, true );

		if ( ! is_array( $data ) ) {
			return null;
		}

		return self::from_array( $data );
	}

	/**
	 * Whitelists and normalizes the row list of a definition.
	 *
	 * @param array $rows
	 * @return array
	 */
	public static function sanitize_rows( array $rows ): array {
		$sanitized = array();

		foreach ( $rows as $row ) {
			if ( ! is_array( $row ) || empty( $row['kind'] ) ) {
				continue;
			}

			if ( ! in_array( $row['kind'], self::VALID_KINDS, true ) ) {
				continue;
			}

			$sanitized[] = $row;
		}

		return $sanitized;
	}

	/**
	 * Converts the definition back into the legacy shortcode attribute array.
	 *
	 * This is the inverse of OWEB_Legacy_Shortcode_Parser::parse() and keeps
	 * the exact key order, so the proven legacy template (form-dynamic-generic.php)
	 * renders byte-identical output.
	 *
	 * @return array
	 */
	public function to_legacy_atts(): array {
		$atts = array();

		$line_index      = 0;
		$separator_index = 0;

		foreach ( $this->rows as $row ) {
			switch ( $row['kind'] ) {
				case self::KIND_SINGLE_PERSON_MODE:
					$atts['single_person_mode'] = '';
					break;

				case self::KIND_PROJECT_NUMBER:
					if ( ! empty( $row['multi'] ) ) {
						$custom = array( 'title' => isset( $row['title'] ) ? $row['title'] : '' );

						foreach ( (array) ( isset( $row['projects'] ) ? $row['projects'] : array() ) as $number => $label ) {
							$custom[ (string) $number ] = $label;
						}

						$atts['project_number'] = 's-multi:' . self::encode_custom( $custom );
					} else {
						$atts['project_number'] = isset( $row['value'] ) ? $row['value'] : '';
					}
					break;

				case self::KIND_HIDDEN:
					if ( isset( $row['key'] ) ) {
						$atts[ $row['key'] ] = isset( $row['value'] ) ? $row['value'] : '';
					}
					break;

				case self::KIND_PARTICIPANT:
					$atts['participant'] = isset( $row['value'] ) ? $row['value'] : '';
					break;

				case self::KIND_LINE:
					$line_key = isset( $row['key'] ) ? $row['key'] : 'line' . ++$line_index;
					$atts[ $line_key ] = isset( $row['title'] ) ? $row['title'] : '';
					break;

				case self::KIND_SEPARATOR:
					$separator_key          = isset( $row['key'] ) ? $row['key'] : 'separator' . ++$separator_index;
					$atts[ $separator_key ] = '';
					break;

				case self::KIND_FIELDSET_BLOCK:
					$atts['custom_field_block'] = '';
					break;

				case self::KIND_BILLING_BLOCK:
					// The billing block is rendered as a trailing fieldset by
					// the legacy template; in legacy attribute form it shares
					// the custom_field_block marker with fieldset_block.
					$atts['custom_field_block'] = '';
					break;

				case self::KIND_FIELD:
					$key = $row['api_field'];

					// Prefixes are applied innermost first: the legacy template
					// strips fix_, then r_, then g_ from the attribute key.
					if ( ! empty( $row['guardian'] ) ) {
						$key = 'g_' . $key;
					}
					if ( ! empty( $row['required'] ) ) {
						$key = 'r_' . $key;
					}
					if ( ! empty( $row['fixed'] ) ) {
						$key = 'fix_' . $key;
					}

					// ir_ (top level invoiceRecipient) and lg[<n>]_ (top level
					// legalGuardians) are the outermost prefixes.
					if ( ! empty( $row['invoice_recipient'] ) ) {
						$key = 'ir_' . $key;
					}
					if ( ! empty( $row['legal_guardian'] ) ) {
						$group = isset( $row['legal_guardian_group'] ) ? (int) $row['legal_guardian_group'] : 1;
						$key   = 'lg' . ( $group > 1 ? (string) $group : '' ) . '_' . $key;
					}

					$special = isset( $row['special'] ) ? $row['special'] : null;

					switch ( $special ) {
						case 'atb':
							$atts[ $key ] = 's-atb:' . ( isset( $row['link'] ) ? $row['link'] : '' );
							break;

						case 'atb_accepted':
							$atts[ $key ] = 's-atb-accepted:' . ( isset( $row['text'] ) ? $row['text'] : '' );
							break;

						case 'box':
							$custom       = array( 'title' => isset( $row['title'] ) ? $row['title'] : '' );
							$custom      += (array) ( isset( $row['options'] ) ? $row['options'] : array() );
							$atts[ $key ] = 's-box:' . self::encode_custom( $custom );
							break;

						case 'text':
							/*
							 * The legacy s-text encoding joins title and
							 * placeholder with '/'. Escape any literal '/'
							 * in those values so a title like
							 * "Nahrungsunverträglichkeiten / Allergien" is
							 * not split into two inputs on parsing. The
							 * renderer decodes '%2F' back to '/'.
							 */
							$s_title       = str_replace( '/', '%2F', isset( $row['title'] ) ? $row['title'] : '' );
							$s_placeholder = str_replace( '/', '%2F', isset( $row['placeholder'] ) ? $row['placeholder'] : '' );

							$value = 's-text:'
								. $s_title
								. '/'
								. $s_placeholder;

							if ( ! empty( $row['type'] ) ) {
								$value = 's-text:'
									. $s_title
									. '/type=' . $row['type']
									. '/'
									. $s_placeholder;
							}

							$atts[ $key ] = $value;
							break;

						default:
							if ( ! empty( $row['fixed'] ) ) {
								$atts[ $key ] = isset( $row['fixed_value'] ) ? $row['fixed_value'] : '';
							} else {
								$atts[ $key ] = isset( $row['placeholder'] ) ? $row['placeholder'] : '';
							}
					}
					break;
			}
		}

		if ( $this->submit_button_text !== 'Einreichen' ) {
			$atts['submit_button_text'] = $this->submit_button_text;
		}

		if ( $this->has_guardian_button ) {
			$atts['legalguardian'] = '';
		}

		return $atts;
	}

	/**
	 * Encodes a 'title/key1=value1/key2=value2' custom string.
	 *
	 * Inverse of oweb_parse_custom(). The title is emitted plain, entries where
	 * the key equals the label are emitted as plain pieces.
	 *
	 * @param array $custom
	 * @return string
	 */
	private static function encode_custom( array $custom ): string {
		$pieces = array();
		$first  = true;

		foreach ( $custom as $key => $value ) {
			if ( $first ) {
				$pieces[] = $value;
				$first    = false;
				continue;
			}

			$pieces[] = (string) $key === (string) $value ? $key : $key . '=' . $value;
		}

		return implode( '/', $pieces );
	}
}
