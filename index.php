<?php
/**
 * Standalone entry point for configured OPTIGEM WEB event forms.
 *
 * @package OWEB_Event
 */

define( 'OWEB_PLUGIN_BASENAME', basename( __FILE__ ) );
define( 'OWEB_WP_CONTEXT', false );

require_once __DIR__ . '/load.php';

// Handle submissions before any output is emitted.
oweb_handle_form_submission();

$oweb_form_id = OWEB_PLUGIN_FORM_ID;
$form          = '' !== $oweb_form_id ? oweb_get_form_store()->get( $oweb_form_id ) : null;
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title><?php echo esc_html( __( 'OPTIGEM WEB Event Registration', OWEB_TEXT_DOMAIN ) ); ?></title>
	<link rel="stylesheet" href="css/oweb-styles.css">
	<?php if ( $GLOBALS['oweb_success_msg'] || $GLOBALS['oweb_error_msg'] ) : ?>
		<style>.success-msg,.error-msg{display:block}</style>
	<?php endif; ?>
</head>
<body>
	<main class="oweb-standalone">
		<?php if ( $form ) : ?>
			<?php echo oweb_render_form_definition( $oweb_form_id ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- The renderer returns the form HTML. ?>
		<?php else : ?>
			<h1><?php echo esc_html( __( 'Event registration form is not configured', OWEB_TEXT_DOMAIN ) ); ?></h1>
			<p><?php echo esc_html( __( 'Set OWEB_FORM_ID to the ID of an available standalone form definition.', OWEB_TEXT_DOMAIN ) ); ?></p>
		<?php endif; ?>
	</main>
	<script src="js/oweb-event.js"></script>
</body>
</html>
