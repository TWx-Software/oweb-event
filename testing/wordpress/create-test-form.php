<?php
/**
 * Create or refresh a local, single-participant Elementor API test form.
 *
 * @package OWEB_Event_Test
 */

if ( ! defined( 'ABSPATH' ) || ! defined( 'OWEB_PLUGIN_DIR' ) ) {
	exit;
}

$template_path = OWEB_PLUGIN_DIR . '/templates/elementor/elementor-132-2026-01-07.json';

if ( ! is_readable( $template_path ) ) {
	WP_CLI::error( 'The Elementor template export was not found.' );
}

// This is a repository-controlled Elementor export, not user-submitted input.
$template_json   = file_get_contents( $template_path ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- Read a repository-local export.
$template_export = json_decode( $template_json, true );
if ( ! is_array( $template_export ) || empty( $template_export['content'] ) ) {
	WP_CLI::error( 'The Elementor template export is invalid.' );
}

$fields = array(
	array(
		'_id'         => 'a91e001',
		'field_type'  => 'hidden',
		'field_label' => 'project_number',
		'field_value' => '123',
		'custom_id'   => 'project_number',
	),
	array(
		'_id'         => 'a91e002',
		'field_type'  => 'text',
		'field_label' => 'firstname',
		'placeholder' => 'First name',
		'required'    => 'true',
		'custom_id'   => 'firstname',
	),
	array(
		'_id'         => 'a91e003',
		'field_type'  => 'text',
		'field_label' => 'lastname',
		'placeholder' => 'Last name',
		'required'    => 'true',
		'custom_id'   => 'lastname',
	),
	array(
		'_id'         => 'a91e004',
		'field_type'  => 'email',
		'field_label' => 'emailprivate',
		'placeholder' => 'Email address',
		'required'    => 'true',
		'custom_id'   => 'emailprivate',
	),
	array(
		'_id'         => 'a91e005',
		'field_type'  => 'text',
		'field_label' => 'custom6',
		'placeholder' => 'Optional test note',
		'custom_id'   => 'custom6',
	),
);

$form_settings = array(
	'form_name'              => 'OWEB Local API Smoke Test',
	'form_fields'            => $fields,
	'submit_actions'         => array( 'email' ),
	'email_to'               => 'admin@example.test',
	'email_subject'          => 'OWEB mock API test registration',
	'email_content'          => '[all-fields]',
	'email_from'             => 'oweb-test@example.test',
	'email_from_name'        => 'OWEB Local Test',
	'email_reply_to'         => '',
	'button_text'            => 'Submit test registration',
	'success_message'        => 'Registration accepted by the local mock API.',
	'error_message'          => 'Registration failed; check the local mock API scenario.',
	'server_message'         => 'The local test server returned an error.',
	'invalid_message'        => 'Please check the required fields.',
	'required_field_message' => 'This field is required.',
	'show_labels'            => 'yes',
);

$configure_form = null;
$configure_form = static function ( array &$elements ) use ( &$configure_form, $form_settings ): bool {
	foreach ( $elements as &$element ) {
		if ( 'form' === ( $element['widgetType'] ?? '' ) ) {
			$element['settings'] = array_merge( $element['settings'] ?? array(), $form_settings );
			unset( $element );
			return true;
		}

		if ( ! empty( $element['elements'] ) && is_array( $element['elements'] ) ) {
			if ( $configure_form( $element['elements'] ) ) {
				unset( $element );
				return true;
			}
		}
	}

	unset( $element );
	return false;
};

if ( ! $configure_form( $template_export['content'] ) ) {
	WP_CLI::error( 'No legacy Elementor Form widget was found in the template export.' );
}

$test_page = get_page_by_path( 'oweb-elementor-api-test', OBJECT, 'page' );
if ( $test_page ) {
	$page_id = (int) $test_page->ID;
	wp_update_post(
		array(
			'ID'          => $page_id,
			'post_title'  => 'OWEB Elementor API Test',
			'post_status' => 'publish',
		)
	);
} else {
	$page_id = wp_insert_post(
		array(
			'post_type'    => 'page',
			'post_title'   => 'OWEB Elementor API Test',
			'post_name'    => 'oweb-elementor-api-test',
			'post_status'  => 'publish',
			'post_content' => '',
		),
		true
	);

	if ( is_wp_error( $page_id ) ) {
		WP_CLI::error( $page_id->get_error_message() );
	}
}

update_post_meta( $page_id, '_elementor_edit_mode', 'builder' );
update_post_meta( $page_id, '_elementor_version', defined( 'ELEMENTOR_VERSION' ) ? ELEMENTOR_VERSION : '' );
update_post_meta( $page_id, '_elementor_data', wp_slash( wp_json_encode( $template_export['content'] ) ) );
update_post_meta( $page_id, '_wp_page_template', 'elementor_canvas' );

WP_CLI::success( 'Local single-participant Elementor form: ' . get_permalink( $page_id ) );
