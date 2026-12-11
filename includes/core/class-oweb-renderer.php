<?php

/**
 * Renders an OWEB_Form_Definition into HTML.
 *
 * The renderer converts the definition back into the proven legacy attribute
 * format and renders it through forms/form-dynamic-generic.php. This keeps the
 * generated markup byte-identical to the legacy shortcode path while the rest
 * of the plugin works with the structured definition model.
 */
class OWEB_Renderer {

	/**
	 * Creates a stable identifier for matching a failed submission to its form.
	 *
	 * @param OWEB_Form_Definition $definition Form definition.
	 * @param string|null          $title      Rendered title.
	 * @return string
	 */
	public static function form_instance_id( OWEB_Form_Definition $definition, ?string $title = null ): string {
		$title = null !== $title ? $title : $definition->title;

		return hash(
			'sha256',
			serialize(
				array(
					$definition->id,
					$title,
					$definition->to_legacy_atts(),
				)
			)
		);
	}

	/**
	 * Renders a form definition.
	 *
	 * @param OWEB_Form_Definition $definition
	 * @param string|null          $title   Optional title override (shortcode content).
	 * @return string
	 */
	public static function render( OWEB_Form_Definition $definition, ?string $title = null ): string {
		$atts_user = $definition->to_legacy_atts();
		$title     = $title !== null ? $title : $definition->title;
		$form_instance_id = self::form_instance_id( $definition, $title );
		$postback          = $GLOBALS['oweb_form_postback'] ?? array();
		$oweb_form_postback_data = (
			is_array( $postback )
			&& isset( $postback['form_id'], $postback['values'] )
			&& is_string( $postback['form_id'] )
			&& hash_equals( $form_instance_id, $postback['form_id'] )
			&& is_array( $postback['values'] )
		) ? $postback['values'] : array();

		// Opt-in flag: when the definition contains a billing_block row the
		// billing section is rendered as a trailing fieldset after the
		// participant wrapper. Legacy definitions render exactly as before.
		$oweb_billing_block = false;
		foreach ( $definition->rows as $row ) {
			if ( isset( $row['kind'] ) && OWEB_Form_Definition::KIND_BILLING_BLOCK === $row['kind'] ) {
				$oweb_billing_block = true;
				break;
			}
		}

		global $oweb_success_msg;
		global $oweb_error_msg;

		ob_start();

		echo '<div class="vy-content">';
		echo '<h3>' . $title . '</h3>';
		echo '<p>' . $definition->info . '</p>';

		include OWEB_PLUGIN_DIR . '/forms/form-dynamic-generic.php';

		echo '</div>';

		return (string) ob_get_clean();
	}
}
