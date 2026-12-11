<?php
/**
 * Create or refresh a local legacy [oweb-form] API test page.
 *
 * @package OWEB_Event_Test
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$shortcode = '[oweb-form type="dynamic" id="shortcode-api-test" project_number="123" line1="Participant details" participant="" r_firstname="" r_lastname="" r_emailprivate="" r_custom6="" submit_button_text="Submit shortcode test"]Local Shortcode API Test[/oweb-form]';
$test_page = get_page_by_path( 'oweb-shortcode-api-test', OBJECT, 'page' );

if ( $test_page ) {
	$page_id = (int) $test_page->ID;
	wp_update_post(
		array(
			'ID'           => $page_id,
			'post_title'   => 'OWEB Shortcode API Test',
			'post_content' => $shortcode,
			'post_status'  => 'publish',
		)
	);
} else {
	$page_id = wp_insert_post(
		array(
			'post_type'    => 'page',
			'post_title'   => 'OWEB Shortcode API Test',
			'post_name'    => 'oweb-shortcode-api-test',
			'post_status'  => 'publish',
			'post_content' => $shortcode,
		),
		true
	);

	if ( is_wp_error( $page_id ) ) {
		WP_CLI::error( $page_id->get_error_message() );
	}
}

WP_CLI::success( 'Legacy shortcode API test page: ' . get_permalink( $page_id ) );
