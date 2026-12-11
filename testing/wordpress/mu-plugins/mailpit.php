<?php
/**
 * Route all local WordPress mail to the Mailpit test inbox.
 *
 * @package OWEB_Event_Test
 */

add_action(
	'phpmailer_init',
	static function ( $mailer ): void {
		// PHPMailer exposes these as camel-case properties.
		// phpcs:disable WordPress.NamingConventions.ValidVariableName.UsedPropertyNotSnakeCase
		$mailer->isSMTP();
		$mailer->Host        = 'mailpit';
		$mailer->Port        = 1025;
		$mailer->SMTPAuth    = false;
		$mailer->SMTPAutoTLS = false;
		// phpcs:enable WordPress.NamingConventions.ValidVariableName.UsedPropertyNotSnakeCase
	}
);

add_filter(
	'wp_mail_from',
	static function (): string {
		return 'oweb-test@example.test';
	}
);

add_filter(
	'wp_mail_from_name',
	static function (): string {
		return 'OWEB Local Test';
	}
);
