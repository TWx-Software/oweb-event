if ( class_exists( 'WPForms_Template', false ) ) :
/**
 * OPTIGEM WEB Event Example Form
 * Template for WPForms.
 */
class WPForms_Template_optigem_web_event_example extends WPForms_Template {

	/**
	 * Primary class constructor.
	 *
	 * @since 1.0.0
	 */
	public function init() {

		// Template name
		$this->name = 'OPTIGEM WEB Event Example Form';

		// Template slug
		$this->slug = 'optigem_web_event_example';

		// Template description
		$this->description = '';

		// Template field and settings
		$this->data = array (
	'meta' => array (
		'template' => 'optigem_web_event_example',
	),
	'fields' => array (
		8 => array (
			'id' => '8',
			'type' => 'hidden',
			'label' => 'project_number',
			'label_disable' => '1',
			'default_value' => '100',
			'label_hide' => '1',
		),
		5 => array (
			'label' => 'Teilnehmer',
			'name' => 'Repeater',
			'label_hide' => '0',
			'size' => 'medium',
			'preset' => '50-50',
			'display' => 'blocks',
			'button_type' => 'buttons_with_icons',
			'button_add_label' => 'Add',
			'button_remove_label' => 'Remove',
			'rows_limit_min' => '1',
			'rows_limit_max' => '10',
			'columns' => array (
				0 => array (
					'width_preset' => '50',
					'fields' => array (
						0 => 55,
						1 => 23,
						2 => 1,
						3 => 25,
						4 => 27,
						5 => 2,
						6 => 30,
						7 => 31,
						8 => 32,
						9 => 16,
						10 => 15,
						11 => 33,
						12 => 35,
						13 => 7,
						14 => 42,
						15 => 43,
						16 => 44,
						17 => 45,
					),
				),
				1 => array (
					'width_preset' => '50',
					'fields' => array (
						0 => 24,
						1 => 56,
						2 => 4,
						3 => 26,
						4 => 28,
						5 => 29,
						6 => 13,
						7 => 14,
						8 => 34,
						9 => 36,
						10 => 37,
						11 => 38,
						12 => 39,
						13 => 40,
						14 => 46,
						15 => 47,
						16 => 3,
					),
				),
			),
			'id' => '5',
			'type' => 'repeater',
			'conditional_logic' => '1',
			'conditional_type' => 'show',
			'conditionals' => array (
				0 => array (
					0 => array (
						'operator' => '==',
					),
				),
			),
		),
		55 => array (
			'id' => '55',
			'type' => 'hidden',
			'label' => 'participant',
			'label_disable' => '1',
			'label_hide' => '1',
		),
		23 => array (
			'id' => '23',
			'type' => 'select',
			'label' => 'personaltitle',
			'choices' => array (
				1 => array (
					'label' => 'Herr',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				2 => array (
					'label' => 'Frau',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
			),
			'required' => '1',
			'style' => 'classic',
			'size' => 'medium',
			'placeholder' => 'Anrede *',
			'label_hide' => '1',
		),
		1 => array (
			'id' => '1',
			'type' => 'name',
			'label' => 'firstname',
			'format' => 'simple',
			'required' => '1',
			'size' => 'medium',
			'simple_placeholder' => 'Vornahme *',
			'label_hide' => '1',
		),
		25 => array (
			'id' => '25',
			'type' => 'text',
			'label' => 'street',
			'required' => '1',
			'size' => 'medium',
			'placeholder' => 'Straße und Hausnummer',
			'limit_count' => '1',
			'limit_mode' => 'characters',
			'label_hide' => '1',
		),
		27 => array (
			'id' => '27',
			'type' => 'text',
			'label' => 'city',
			'required' => '1',
			'size' => 'medium',
			'placeholder' => 'Ort / Stadt',
			'limit_count' => '1',
			'limit_mode' => 'characters',
			'label_hide' => '1',
		),
		2 => array (
			'id' => '2',
			'type' => 'email',
			'label' => 'emailprivate',
			'required' => '1',
			'size' => 'medium',
			'placeholder' => 'Private E-Mail-Adresse *',
			'default_value' => false,
			'label_hide' => '1',
		),
		30 => array (
			'id' => '30',
			'type' => 'phone',
			'label' => 'phoneprivate',
			'format' => 'smart',
			'size' => 'medium',
			'placeholder' => 'Private Telefonnummer *',
			'label_hide' => '1',
		),
		31 => array (
			'id' => '31',
			'type' => 'date-time',
			'label' => 'dateofbirth',
			'format' => 'date',
			'required' => '1',
			'size' => 'medium',
			'date_type' => 'datepicker',
			'date_format' => 'Y-m-d',
			'date_placeholder' => 'Geburtsdatum *',
			'date_limit_days_mon' => '1',
			'date_limit_days_tue' => '1',
			'date_limit_days_wed' => '1',
			'date_limit_days_thu' => '1',
			'date_limit_days_fri' => '1',
			'time_interval' => '30',
			'time_format' => 'g:i A',
			'time_limit_hours_start_hour' => '09',
			'time_limit_hours_start_min' => '00',
			'time_limit_hours_start_ampm' => 'am',
			'time_limit_hours_end_hour' => '06',
			'time_limit_hours_end_min' => '00',
			'time_limit_hours_end_ampm' => 'pm',
			'label_hide' => '1',
		),
		32 => array (
			'id' => '32',
			'type' => 'textarea',
			'label' => 'custom11',
			'required' => '1',
			'size' => 'medium',
			'placeholder' => 'Zu welcher Organisation oder Gemeinde gehören Sie? Bitte hier eintragen.',
			'limit_enabled' => '1',
			'limit_count' => '100',
			'limit_mode' => 'characters',
			'label_hide' => '1',
		),
		16 => array (
			'id' => '16',
			'type' => 'html',
			'name' => 'HTML-Section (Tickets)',
			'code' => '<style>
	.divider-text {
		display: flex;
		align-items: center;
		text-align: center;
		margin: 20px 0; /* Abstand oben und unten */
		font-size: 16px;
		color: #555;
	}

	.divider-text::before,
	.divider-text::after {
		content: \'\';
		flex: 1;
		border-bottom: 1px solid #ccc;
	}

	.divider-text::before {
		margin-right: 1em; /* Abstand links vom Text */
	}

	.divider-text::after {
		margin-left: 1em; /* Abstand rechts vom Text */
	}
</style>

<div class="divider-text">
	Tickets
</div>',
			'label_disable' => '1',
		),
		15 => array (
			'id' => '15',
			'type' => 'select',
			'label' => 'pricecategory',
			'choices' => array (
				1 => array (
					'label' => 'Standardteilnahme (Beispielpreis; bitte anpassen)',
					'value' => 'Standard',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				2 => array (
					'label' => 'Ermäßigte Teilnahme (Beispielpreis; bitte anpassen)',
					'value' => 'Ermäßigt',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				3 => array (
					'label' => 'Unterstützeroption (Beispiel; bitte anpassen)',
					'value' => 'Unterstützer',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				4 => array (
					'label' => 'Mitarbeiter',
					'value' => 'Mitarbeiter',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
			),
			'show_values' => '1',
			'style' => 'classic',
			'size' => 'medium',
			'placeholder' => 'Bitte Teilnahmeoption auswählen *',
			'label_hide' => '1',
		),
		33 => array (
			'id' => '33',
			'type' => 'html',
			'name' => 'HTML-Section (Weitere Informationen)',
			'code' => '<style>
	.divider-text {
		display: flex;
		align-items: center;
		text-align: center;
		margin: 20px 0; /* Abstand oben und unten */
		font-size: 16px;
		color: #555;
	}

	.divider-text::before,
	.divider-text::after {
		content: \'\';
		flex: 1;
		border-bottom: 1px solid #ccc;
	}

	.divider-text::before {
		margin-right: 1em; /* Abstand links vom Text */
	}

	.divider-text::after {
		margin-left: 1em; /* Abstand rechts vom Text */
	}
</style>

<div class="divider-text">
	Weitere Informationen
</div>',
			'label_disable' => '1',
		),
		35 => array (
			'id' => '35',
			'type' => 'textarea',
			'label' => 'custom4',
			'required' => '1',
			'size' => 'medium',
			'placeholder' => 'Krankenkasse',
			'limit_enabled' => '1',
			'limit_count' => '100',
			'limit_mode' => 'characters',
			'label_hide' => '1',
		),
		7 => array (
			'id' => '7',
			'type' => 'textarea',
			'label' => 'custom3',
			'size' => 'medium',
			'placeholder' => 'Ich habe Allergien, wenn ja, welche?',
			'limit_count' => '1',
			'limit_mode' => 'characters',
			'label_hide' => '1',
		),
		42 => array (
			'id' => '42',
			'type' => 'select',
			'label' => 'custom6',
			'choices' => array (
				1 => array (
					'label' => 'ja',
					'value' => 'vegetarisch',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				2 => array (
					'label' => 'nein',
					'value' => 'fleisch',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
			),
			'description' => 'Fotos von mir dürfen für Website, soziale Netzwerke etc. verwendet werden *',
			'required' => '1',
			'style' => 'classic',
			'size' => 'medium',
			'placeholder' => 'Bitte auswählen *',
			'label_hide' => '1',
		),
		43 => array (
			'id' => '43',
			'type' => 'html',
			'name' => 'HTML-Section (Sonstiges)',
			'code' => '<style>
	.divider-text {
		display: flex;
		align-items: center;
		text-align: center;
		margin: 20px 0; /* Abstand oben und unten */
		font-size: 16px;
		color: #555;
	}

	.divider-text::before,
	.divider-text::after {
		content: \'\';
		flex: 1;
		border-bottom: 1px solid #ccc;
	}

	.divider-text::before {
		margin-right: 1em; /* Abstand links vom Text */
	}

	.divider-text::after {
		margin-left: 1em; /* Abstand rechts vom Text */
	}
</style>

<div class="divider-text">
	Weitere Informationen
</div>',
			'label_disable' => '1',
		),
		44 => array (
			'id' => '44',
			'type' => 'textarea',
			'label' => 'custom12',
			'size' => 'medium',
			'placeholder' => 'Wir sind neugierig: Wie bist du auf diese Veranstaltung aufmerksam geworden?',
			'limit_enabled' => '1',
			'limit_count' => '100',
			'limit_mode' => 'characters',
			'label_hide' => '1',
		),
		45 => array (
			'id' => '45',
			'type' => 'checkbox',
			'label' => 'custom14',
			'choices' => array (
				1 => array (
					'label' => 'Ja, ich stimme zu',
					'value' => 'Datenschutz akzeptiert',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
			),
			'choices_images_style' => 'modern',
			'choices_icons_color' => '#066aab',
			'choices_icons_size' => 'large',
			'choices_icons_style' => 'default',
			'description' => 'Ich habe die Datenschutzbestimmungen gelesen und stimme ihnen zu *',
			'required' => '1',
			'show_values' => '1',
			'input_columns' => 'inline',
			'label_hide' => '1',
		),
		24 => array (
			'id' => '24',
			'type' => 'html',
			'name' => 'HTML-EmptyBlock (copy)',
			'code' => '<div></div>',
			'label_disable' => '1',
		),
		56 => array (
			'id' => '56',
			'type' => 'html',
			'name' => 'HTML-EmptyBlock (copy) (copy)',
			'code' => '<div></div>',
			'label_disable' => '1',
		),
		4 => array (
			'id' => '4',
			'type' => 'name',
			'label' => 'lastname',
			'format' => 'simple',
			'required' => '1',
			'size' => 'medium',
			'simple_placeholder' => 'Nachnahme *',
			'label_hide' => '1',
		),
		26 => array (
			'id' => '26',
			'type' => 'text',
			'label' => 'postalcode',
			'required' => '1',
			'size' => 'medium',
			'placeholder' => 'Postleitzahl',
			'limit_count' => '1',
			'limit_mode' => 'characters',
			'label_hide' => '1',
		),
		28 => array (
			'id' => '28',
			'type' => 'select',
			'label' => 'country',
			'choices' => array (
				4 => array (
					'label' => 'Afghanistan',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				5 => array (
					'label' => 'Albania',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				6 => array (
					'label' => 'Algeria',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				7 => array (
					'label' => 'American Samoa',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				8 => array (
					'label' => 'Andorra',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				9 => array (
					'label' => 'Angola',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				10 => array (
					'label' => 'Anguilla',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				11 => array (
					'label' => 'Antarctica',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				12 => array (
					'label' => 'Antigua and Barbuda',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				13 => array (
					'label' => 'Argentina',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				14 => array (
					'label' => 'Armenia',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				15 => array (
					'label' => 'Aruba',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				16 => array (
					'label' => 'Australia',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				17 => array (
					'label' => 'Österreich',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				18 => array (
					'label' => 'Azerbaijan',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				19 => array (
					'label' => 'Bahamas',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				20 => array (
					'label' => 'Bahrain',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				21 => array (
					'label' => 'Bangladesh',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				22 => array (
					'label' => 'Barbados',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				23 => array (
					'label' => 'Belarus',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				24 => array (
					'label' => 'Belgium',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				25 => array (
					'label' => 'Belize',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				26 => array (
					'label' => 'Benin',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				27 => array (
					'label' => 'Bermuda',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				28 => array (
					'label' => 'Bhutan',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				29 => array (
					'label' => 'Bolivia (Plurinational State of)',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				30 => array (
					'label' => 'Bonaire, Saint Eustatius and Saba',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				31 => array (
					'label' => 'Bosnia and Herzegovina',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				32 => array (
					'label' => 'Botswana',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				33 => array (
					'label' => 'Bouvet Island',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				34 => array (
					'label' => 'Brazil',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				35 => array (
					'label' => 'British Indian Ocean Territory',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				36 => array (
					'label' => 'Brunei Darussalam',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				37 => array (
					'label' => 'Bulgaria',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				38 => array (
					'label' => 'Burkina Faso',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				39 => array (
					'label' => 'Burundi',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				40 => array (
					'label' => 'Cabo Verde',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				41 => array (
					'label' => 'Cambodia',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				42 => array (
					'label' => 'Cameroon',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				43 => array (
					'label' => 'Canada',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				44 => array (
					'label' => 'Cayman Islands',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				45 => array (
					'label' => 'Central African Republic',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				46 => array (
					'label' => 'Chad',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				47 => array (
					'label' => 'Chile',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				48 => array (
					'label' => 'China',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				49 => array (
					'label' => 'Christmas Island',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				50 => array (
					'label' => 'Cocos (Keeling) Islands',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				51 => array (
					'label' => 'Colombia',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				52 => array (
					'label' => 'Comoros',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				53 => array (
					'label' => 'Congo',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				54 => array (
					'label' => 'Congo (Democratic Republic of the)',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				55 => array (
					'label' => 'Cook Islands',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				56 => array (
					'label' => 'Costa Rica',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				57 => array (
					'label' => 'Croatia',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				58 => array (
					'label' => 'Cuba',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				59 => array (
					'label' => 'Curaçao',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				60 => array (
					'label' => 'Cyprus',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				61 => array (
					'label' => 'Czech Republic',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				62 => array (
					'label' => 'Côte d\'Ivoire',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				63 => array (
					'label' => 'Dänemark',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				86 => array (
					'label' => 'Deutschland',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				64 => array (
					'label' => 'Djibouti',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				65 => array (
					'label' => 'Dominica',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				66 => array (
					'label' => 'Dominican Republic',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				67 => array (
					'label' => 'Ecuador',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				68 => array (
					'label' => 'Egypt',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				69 => array (
					'label' => 'El Salvador',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				70 => array (
					'label' => 'Equatorial Guinea',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				71 => array (
					'label' => 'Eritrea',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				72 => array (
					'label' => 'Estonia',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				73 => array (
					'label' => 'Eswatini (Kingdom of)',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				74 => array (
					'label' => 'Ethiopia',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				75 => array (
					'label' => 'Falkland Islands (Malvinas)',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				76 => array (
					'label' => 'Faroe Islands',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				77 => array (
					'label' => 'Fiji',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				78 => array (
					'label' => 'Finland',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				79 => array (
					'label' => 'France',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				80 => array (
					'label' => 'French Guiana',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				81 => array (
					'label' => 'French Polynesia',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				82 => array (
					'label' => 'French Southern Territories',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				83 => array (
					'label' => 'Gabon',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				84 => array (
					'label' => 'Gambia',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				85 => array (
					'label' => 'Georgia',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				87 => array (
					'label' => 'Ghana',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				88 => array (
					'label' => 'Gibraltar',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				89 => array (
					'label' => 'Greece',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				90 => array (
					'label' => 'Greenland',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				91 => array (
					'label' => 'Grenada',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				92 => array (
					'label' => 'Guadeloupe',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				93 => array (
					'label' => 'Guam',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				94 => array (
					'label' => 'Guatemala',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				95 => array (
					'label' => 'Guernsey',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				96 => array (
					'label' => 'Guinea',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				97 => array (
					'label' => 'Guinea-Bissau',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				98 => array (
					'label' => 'Guyana',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				99 => array (
					'label' => 'Haiti',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				100 => array (
					'label' => 'Heard Island and McDonald Islands',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				101 => array (
					'label' => 'Honduras',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				102 => array (
					'label' => 'Hong Kong',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				103 => array (
					'label' => 'Hungary',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				104 => array (
					'label' => 'Iceland',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				105 => array (
					'label' => 'India',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				106 => array (
					'label' => 'Indonesia',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				107 => array (
					'label' => 'Iran (Islamic Republic of)',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				108 => array (
					'label' => 'Iraq',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				109 => array (
					'label' => 'Ireland (Republic of)',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				110 => array (
					'label' => 'Isle of Man',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				111 => array (
					'label' => 'Israel',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				112 => array (
					'label' => 'Italy',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				113 => array (
					'label' => 'Jamaica',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				114 => array (
					'label' => 'Japan',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				115 => array (
					'label' => 'Jersey',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				116 => array (
					'label' => 'Jordan',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				117 => array (
					'label' => 'Kazakhstan',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				118 => array (
					'label' => 'Kenya',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				119 => array (
					'label' => 'Kiribati',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				120 => array (
					'label' => 'Korea (Democratic People\'s Republic of)',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				121 => array (
					'label' => 'Korea (Republic of)',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				122 => array (
					'label' => 'Kosovo',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				123 => array (
					'label' => 'Kuwait',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				124 => array (
					'label' => 'Kyrgyzstan',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				125 => array (
					'label' => 'Lao People\'s Democratic Republic',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				126 => array (
					'label' => 'Latvia',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				127 => array (
					'label' => 'Lebanon',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				128 => array (
					'label' => 'Lesotho',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				129 => array (
					'label' => 'Liberia',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				130 => array (
					'label' => 'Libya',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				131 => array (
					'label' => 'Liechtenstein',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				132 => array (
					'label' => 'Lithuania',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				133 => array (
					'label' => 'Luxembourg',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				134 => array (
					'label' => 'Macao',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				135 => array (
					'label' => 'Madagascar',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				136 => array (
					'label' => 'Malawi',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				137 => array (
					'label' => 'Malaysia',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				138 => array (
					'label' => 'Maldives',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				139 => array (
					'label' => 'Mali',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				140 => array (
					'label' => 'Malta',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				141 => array (
					'label' => 'Marshall Islands',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				142 => array (
					'label' => 'Martinique',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				143 => array (
					'label' => 'Mauritania',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				144 => array (
					'label' => 'Mauritius',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				145 => array (
					'label' => 'Mayotte',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				146 => array (
					'label' => 'Mexico',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				147 => array (
					'label' => 'Micronesia (Federated States of)',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				148 => array (
					'label' => 'Moldova (Republic of)',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				149 => array (
					'label' => 'Monaco',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				150 => array (
					'label' => 'Mongolia',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				151 => array (
					'label' => 'Montenegro',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				152 => array (
					'label' => 'Montserrat',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				153 => array (
					'label' => 'Morocco',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				154 => array (
					'label' => 'Mozambique',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				155 => array (
					'label' => 'Myanmar',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				156 => array (
					'label' => 'Namibia',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				157 => array (
					'label' => 'Nauru',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				158 => array (
					'label' => 'Nepal',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				159 => array (
					'label' => 'Netherlands',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				160 => array (
					'label' => 'New Caledonia',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				161 => array (
					'label' => 'New Zealand',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				162 => array (
					'label' => 'Nicaragua',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				163 => array (
					'label' => 'Niger',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				164 => array (
					'label' => 'Nigeria',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				165 => array (
					'label' => 'Niue',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				166 => array (
					'label' => 'Norfolk Island',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				167 => array (
					'label' => 'North Macedonia (Republic of)',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				168 => array (
					'label' => 'Northern Mariana Islands',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				169 => array (
					'label' => 'Norway',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				170 => array (
					'label' => 'Oman',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				171 => array (
					'label' => 'Pakistan',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				172 => array (
					'label' => 'Palau',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				173 => array (
					'label' => 'Palestine (State of)',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				174 => array (
					'label' => 'Panama',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				175 => array (
					'label' => 'Papua New Guinea',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				176 => array (
					'label' => 'Paraguay',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				177 => array (
					'label' => 'Peru',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				178 => array (
					'label' => 'Philippines',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				179 => array (
					'label' => 'Pitcairn',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				180 => array (
					'label' => 'Poland',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				181 => array (
					'label' => 'Portugal',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				182 => array (
					'label' => 'Puerto Rico',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				183 => array (
					'label' => 'Qatar',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				184 => array (
					'label' => 'Romania',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				185 => array (
					'label' => 'Russian Federation',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				186 => array (
					'label' => 'Rwanda',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				187 => array (
					'label' => 'Réunion',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				188 => array (
					'label' => 'Saint Barthélemy',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				189 => array (
					'label' => 'Saint Helena, Ascension and Tristan da Cunha',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				190 => array (
					'label' => 'Saint Kitts and Nevis',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				191 => array (
					'label' => 'Saint Lucia',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				192 => array (
					'label' => 'Saint Martin (French part)',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				193 => array (
					'label' => 'Saint Pierre and Miquelon',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				194 => array (
					'label' => 'Saint Vincent and the Grenadines',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				195 => array (
					'label' => 'Samoa',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				196 => array (
					'label' => 'San Marino',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				197 => array (
					'label' => 'Sao Tome and Principe',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				198 => array (
					'label' => 'Saudi Arabia',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				218 => array (
					'label' => 'Schweiz',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				199 => array (
					'label' => 'Senegal',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				200 => array (
					'label' => 'Serbia',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				201 => array (
					'label' => 'Seychelles',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				202 => array (
					'label' => 'Sierra Leone',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				203 => array (
					'label' => 'Singapore',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				204 => array (
					'label' => 'Sint Maarten (Dutch part)',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				205 => array (
					'label' => 'Slovakia',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				206 => array (
					'label' => 'Slovenia',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				207 => array (
					'label' => 'Solomon Islands',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				208 => array (
					'label' => 'Somalia',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				209 => array (
					'label' => 'South Africa',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				210 => array (
					'label' => 'South Georgia and the South Sandwich Islands',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				211 => array (
					'label' => 'South Sudan',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				212 => array (
					'label' => 'Spain',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				213 => array (
					'label' => 'Sri Lanka',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				214 => array (
					'label' => 'Sudan',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				215 => array (
					'label' => 'Suriname',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				216 => array (
					'label' => 'Svalbard and Jan Mayen',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				217 => array (
					'label' => 'Sweden',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				219 => array (
					'label' => 'Syrian Arab Republic',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				220 => array (
					'label' => 'Taiwan, Republic of China',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				221 => array (
					'label' => 'Tajikistan',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				222 => array (
					'label' => 'Tanzania (United Republic of)',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				223 => array (
					'label' => 'Thailand',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				224 => array (
					'label' => 'Timor-Leste',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				225 => array (
					'label' => 'Togo',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				226 => array (
					'label' => 'Tokelau',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				227 => array (
					'label' => 'Tonga',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				228 => array (
					'label' => 'Trinidad and Tobago',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				229 => array (
					'label' => 'Tunisia',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				230 => array (
					'label' => 'Turkmenistan',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				231 => array (
					'label' => 'Turks and Caicos Islands',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				232 => array (
					'label' => 'Tuvalu',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				233 => array (
					'label' => 'Türkiye',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				234 => array (
					'label' => 'Uganda',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				235 => array (
					'label' => 'Ukraine',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				236 => array (
					'label' => 'United Arab Emirates',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				237 => array (
					'label' => 'United Kingdom of Great Britain and Northern Ireland',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				238 => array (
					'label' => 'United States Minor Outlying Islands',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				239 => array (
					'label' => 'United States of America',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				240 => array (
					'label' => 'Uruguay',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				241 => array (
					'label' => 'Uzbekistan',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				242 => array (
					'label' => 'Vanuatu',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				243 => array (
					'label' => 'Vatican City State',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				244 => array (
					'label' => 'Venezuela (Bolivarian Republic of)',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				245 => array (
					'label' => 'Vietnam',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				246 => array (
					'label' => 'Virgin Islands (British)',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				247 => array (
					'label' => 'Virgin Islands (U.S.)',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				248 => array (
					'label' => 'Wallis and Futuna',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				249 => array (
					'label' => 'Western Sahara',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				250 => array (
					'label' => 'Yemen',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				251 => array (
					'label' => 'Zambia',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				252 => array (
					'label' => 'Zimbabwe',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				253 => array (
					'label' => 'Åland Islands',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
			),
			'required' => '1',
			'style' => 'classic',
			'size' => 'medium',
			'placeholder' => 'Land *',
			'label_hide' => '1',
		),
		29 => array (
			'id' => '29',
			'type' => 'phone',
			'label' => 'phonebusiness',
			'format' => 'smart',
			'size' => 'medium',
			'placeholder' => 'Notfallkontakt *',
			'label_hide' => '1',
		),
		13 => array (
			'id' => '13',
			'type' => 'html',
			'name' => 'HTML-EmptyBlock',
			'code' => '<div></div>',
			'label_disable' => '1',
		),
		14 => array (
			'id' => '14',
			'type' => 'html',
			'name' => 'HTML-EmptyBlock',
			'code' => '<div></div>',
			'label_disable' => '1',
		),
		34 => array (
			'id' => '34',
			'type' => 'html',
			'name' => 'HTML-EmptyBlock (copy)',
			'code' => '<div></div>',
			'label_disable' => '1',
		),
		36 => array (
			'id' => '36',
			'type' => 'html',
			'name' => 'HTML-EmptyBlock (copy) (copy)',
			'code' => '<div></div>',
			'label_disable' => '1',
		),
		37 => array (
			'id' => '37',
			'type' => 'html',
			'name' => 'HTML-EmptyBlock',
			'code' => '<div></div>',
			'label_disable' => '1',
		),
		38 => array (
			'id' => '38',
			'type' => 'html',
			'name' => 'HTML-EmptyBlock (copy)',
			'code' => '<div></div>',
			'label_disable' => '1',
		),
		39 => array (
			'id' => '39',
			'type' => 'select',
			'label' => 'custom2',
			'choices' => array (
				1 => array (
					'label' => 'vegetarische Kost',
					'value' => 'vegetarisch',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				2 => array (
					'label' => 'Fleisch beim Essen',
					'value' => 'fleisch',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
			),
			'required' => '1',
			'show_values' => '1',
			'style' => 'classic',
			'size' => 'medium',
			'placeholder' => 'Ich bevorzuge *',
			'label_hide' => '1',
		),
		40 => array (
			'id' => '40',
			'type' => 'textarea',
			'label' => 'custom5',
			'size' => 'medium',
			'placeholder' => 'Ich nehme Medikamente, wenn ja, welche?',
			'limit_count' => '1',
			'limit_mode' => 'characters',
			'label_hide' => '1',
		),
		46 => array (
			'id' => '46',
			'type' => 'html',
			'name' => 'HTML-EmptyBlock (copy) (copy)',
			'code' => '<div></div>',
			'label_disable' => '1',
		),
		47 => array (
			'id' => '47',
			'type' => 'html',
			'name' => 'HTML-EmptyBlock (copy) (copy) (copy)',
			'code' => '<div></div>',
			'label_disable' => '1',
		),
		3 => array (
			'id' => '3',
			'type' => 'textarea',
			'label' => 'custom13',
			'size' => 'medium',
			'placeholder' => 'Notizen',
			'limit_enabled' => '1',
			'limit_count' => '100',
			'limit_mode' => 'characters',
			'label_hide' => '1',
		),
		22 => array (
			'label' => 'Rechnungsadresse',
			'name' => 'Layout',
			'description' => 'Bitte eintragen falls abweichend.',
			'size' => 'large',
			'preset' => '50-50',
			'display' => 'rows',
			'columns' => array (
				0 => array (
					'width_preset' => '50',
					'fields' => array (
						0 => 11,
						1 => 49,
						2 => 48,
						3 => 52,
						4 => 54,
					),
				),
				1 => array (
					'width_preset' => '50',
					'fields' => array (
						0 => 12,
						1 => 51,
						2 => 50,
						3 => 53,
					),
				),
			),
			'id' => '22',
			'type' => 'layout',
		),
		11 => array (
			'id' => '11',
			'type' => 'name',
			'label' => 'g_firstname',
			'format' => 'simple',
			'size' => 'medium',
			'simple_placeholder' => 'Vornahme',
			'label_hide' => '1',
		),
		49 => array (
			'id' => '49',
			'type' => 'name',
			'label' => 'g_nameaffix',
			'format' => 'simple',
			'size' => 'medium',
			'simple_placeholder' => 'Institution/Einrichtung',
			'label_hide' => '1',
		),
		48 => array (
			'id' => '48',
			'type' => 'text',
			'label' => 'g_street',
			'size' => 'medium',
			'placeholder' => 'Straße und Hausnummer',
			'limit_count' => '1',
			'limit_mode' => 'characters',
			'label_hide' => '1',
		),
		52 => array (
			'id' => '52',
			'type' => 'text',
			'label' => 'g_city',
			'size' => 'medium',
			'placeholder' => 'Ort / Stadt',
			'limit_count' => '1',
			'limit_mode' => 'characters',
			'label_hide' => '1',
		),
		54 => array (
			'id' => '54',
			'type' => 'email',
			'label' => 'g_emailbusiness',
			'size' => 'medium',
			'placeholder' => 'E-Mail-Adresse',
			'default_value' => false,
			'label_hide' => '1',
		),
		12 => array (
			'id' => '12',
			'type' => 'name',
			'label' => 'g_lastname',
			'format' => 'simple',
			'size' => 'medium',
			'simple_placeholder' => 'Nachnahme',
			'label_hide' => '1',
		),
		51 => array (
			'id' => '51',
			'type' => 'html',
			'name' => 'HTML-EmptyBlock (copy) (copy) (copy) (copy)',
			'code' => '<div></div>',
			'label_disable' => '1',
		),
		50 => array (
			'id' => '50',
			'type' => 'text',
			'label' => 'g_postalcode',
			'required' => '1',
			'size' => 'medium',
			'placeholder' => 'Postleitzahl',
			'limit_count' => '1',
			'limit_mode' => 'characters',
			'label_hide' => '1',
		),
		53 => array (
			'id' => '53',
			'type' => 'select',
			'label' => 'g_country',
			'choices' => array (
				4 => array (
					'label' => 'Afghanistan',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				5 => array (
					'label' => 'Albania',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				6 => array (
					'label' => 'Algeria',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				7 => array (
					'label' => 'American Samoa',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				8 => array (
					'label' => 'Andorra',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				9 => array (
					'label' => 'Angola',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				10 => array (
					'label' => 'Anguilla',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				11 => array (
					'label' => 'Antarctica',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				12 => array (
					'label' => 'Antigua and Barbuda',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				13 => array (
					'label' => 'Argentina',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				14 => array (
					'label' => 'Armenia',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				15 => array (
					'label' => 'Aruba',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				16 => array (
					'label' => 'Australia',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				17 => array (
					'label' => 'Österreich',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				18 => array (
					'label' => 'Azerbaijan',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				19 => array (
					'label' => 'Bahamas',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				20 => array (
					'label' => 'Bahrain',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				21 => array (
					'label' => 'Bangladesh',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				22 => array (
					'label' => 'Barbados',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				23 => array (
					'label' => 'Belarus',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				24 => array (
					'label' => 'Belgium',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				25 => array (
					'label' => 'Belize',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				26 => array (
					'label' => 'Benin',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				27 => array (
					'label' => 'Bermuda',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				28 => array (
					'label' => 'Bhutan',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				29 => array (
					'label' => 'Bolivia (Plurinational State of)',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				30 => array (
					'label' => 'Bonaire, Saint Eustatius and Saba',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				31 => array (
					'label' => 'Bosnia and Herzegovina',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				32 => array (
					'label' => 'Botswana',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				33 => array (
					'label' => 'Bouvet Island',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				34 => array (
					'label' => 'Brazil',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				35 => array (
					'label' => 'British Indian Ocean Territory',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				36 => array (
					'label' => 'Brunei Darussalam',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				37 => array (
					'label' => 'Bulgaria',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				38 => array (
					'label' => 'Burkina Faso',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				39 => array (
					'label' => 'Burundi',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				40 => array (
					'label' => 'Cabo Verde',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				41 => array (
					'label' => 'Cambodia',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				42 => array (
					'label' => 'Cameroon',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				43 => array (
					'label' => 'Canada',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				44 => array (
					'label' => 'Cayman Islands',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				45 => array (
					'label' => 'Central African Republic',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				46 => array (
					'label' => 'Chad',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				47 => array (
					'label' => 'Chile',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				48 => array (
					'label' => 'China',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				49 => array (
					'label' => 'Christmas Island',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				50 => array (
					'label' => 'Cocos (Keeling) Islands',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				51 => array (
					'label' => 'Colombia',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				52 => array (
					'label' => 'Comoros',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				53 => array (
					'label' => 'Congo',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				54 => array (
					'label' => 'Congo (Democratic Republic of the)',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				55 => array (
					'label' => 'Cook Islands',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				56 => array (
					'label' => 'Costa Rica',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				57 => array (
					'label' => 'Croatia',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				58 => array (
					'label' => 'Cuba',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				59 => array (
					'label' => 'Curaçao',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				60 => array (
					'label' => 'Cyprus',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				61 => array (
					'label' => 'Czech Republic',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				62 => array (
					'label' => 'Côte d\'Ivoire',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				63 => array (
					'label' => 'Dänemark',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				86 => array (
					'label' => 'Deutschland',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				64 => array (
					'label' => 'Djibouti',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				65 => array (
					'label' => 'Dominica',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				66 => array (
					'label' => 'Dominican Republic',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				67 => array (
					'label' => 'Ecuador',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				68 => array (
					'label' => 'Egypt',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				69 => array (
					'label' => 'El Salvador',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				70 => array (
					'label' => 'Equatorial Guinea',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				71 => array (
					'label' => 'Eritrea',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				72 => array (
					'label' => 'Estonia',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				73 => array (
					'label' => 'Eswatini (Kingdom of)',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				74 => array (
					'label' => 'Ethiopia',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				75 => array (
					'label' => 'Falkland Islands (Malvinas)',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				76 => array (
					'label' => 'Faroe Islands',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				77 => array (
					'label' => 'Fiji',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				78 => array (
					'label' => 'Finland',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				79 => array (
					'label' => 'France',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				80 => array (
					'label' => 'French Guiana',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				81 => array (
					'label' => 'French Polynesia',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				82 => array (
					'label' => 'French Southern Territories',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				83 => array (
					'label' => 'Gabon',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				84 => array (
					'label' => 'Gambia',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				85 => array (
					'label' => 'Georgia',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				87 => array (
					'label' => 'Ghana',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				88 => array (
					'label' => 'Gibraltar',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				89 => array (
					'label' => 'Greece',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				90 => array (
					'label' => 'Greenland',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				91 => array (
					'label' => 'Grenada',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				92 => array (
					'label' => 'Guadeloupe',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				93 => array (
					'label' => 'Guam',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				94 => array (
					'label' => 'Guatemala',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				95 => array (
					'label' => 'Guernsey',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				96 => array (
					'label' => 'Guinea',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				97 => array (
					'label' => 'Guinea-Bissau',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				98 => array (
					'label' => 'Guyana',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				99 => array (
					'label' => 'Haiti',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				100 => array (
					'label' => 'Heard Island and McDonald Islands',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				101 => array (
					'label' => 'Honduras',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				102 => array (
					'label' => 'Hong Kong',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				103 => array (
					'label' => 'Hungary',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				104 => array (
					'label' => 'Iceland',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				105 => array (
					'label' => 'India',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				106 => array (
					'label' => 'Indonesia',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				107 => array (
					'label' => 'Iran (Islamic Republic of)',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				108 => array (
					'label' => 'Iraq',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				109 => array (
					'label' => 'Ireland (Republic of)',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				110 => array (
					'label' => 'Isle of Man',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				111 => array (
					'label' => 'Israel',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				112 => array (
					'label' => 'Italy',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				113 => array (
					'label' => 'Jamaica',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				114 => array (
					'label' => 'Japan',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				115 => array (
					'label' => 'Jersey',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				116 => array (
					'label' => 'Jordan',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				117 => array (
					'label' => 'Kazakhstan',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				118 => array (
					'label' => 'Kenya',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				119 => array (
					'label' => 'Kiribati',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				120 => array (
					'label' => 'Korea (Democratic People\'s Republic of)',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				121 => array (
					'label' => 'Korea (Republic of)',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				122 => array (
					'label' => 'Kosovo',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				123 => array (
					'label' => 'Kuwait',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				124 => array (
					'label' => 'Kyrgyzstan',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				125 => array (
					'label' => 'Lao People\'s Democratic Republic',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				126 => array (
					'label' => 'Latvia',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				127 => array (
					'label' => 'Lebanon',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				128 => array (
					'label' => 'Lesotho',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				129 => array (
					'label' => 'Liberia',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				130 => array (
					'label' => 'Libya',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				131 => array (
					'label' => 'Liechtenstein',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				132 => array (
					'label' => 'Lithuania',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				133 => array (
					'label' => 'Luxembourg',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				134 => array (
					'label' => 'Macao',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				135 => array (
					'label' => 'Madagascar',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				136 => array (
					'label' => 'Malawi',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				137 => array (
					'label' => 'Malaysia',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				138 => array (
					'label' => 'Maldives',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				139 => array (
					'label' => 'Mali',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				140 => array (
					'label' => 'Malta',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				141 => array (
					'label' => 'Marshall Islands',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				142 => array (
					'label' => 'Martinique',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				143 => array (
					'label' => 'Mauritania',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				144 => array (
					'label' => 'Mauritius',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				145 => array (
					'label' => 'Mayotte',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				146 => array (
					'label' => 'Mexico',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				147 => array (
					'label' => 'Micronesia (Federated States of)',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				148 => array (
					'label' => 'Moldova (Republic of)',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				149 => array (
					'label' => 'Monaco',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				150 => array (
					'label' => 'Mongolia',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				151 => array (
					'label' => 'Montenegro',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				152 => array (
					'label' => 'Montserrat',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				153 => array (
					'label' => 'Morocco',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				154 => array (
					'label' => 'Mozambique',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				155 => array (
					'label' => 'Myanmar',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				156 => array (
					'label' => 'Namibia',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				157 => array (
					'label' => 'Nauru',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				158 => array (
					'label' => 'Nepal',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				159 => array (
					'label' => 'Netherlands',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				160 => array (
					'label' => 'New Caledonia',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				161 => array (
					'label' => 'New Zealand',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				162 => array (
					'label' => 'Nicaragua',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				163 => array (
					'label' => 'Niger',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				164 => array (
					'label' => 'Nigeria',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				165 => array (
					'label' => 'Niue',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				166 => array (
					'label' => 'Norfolk Island',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				167 => array (
					'label' => 'North Macedonia (Republic of)',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				168 => array (
					'label' => 'Northern Mariana Islands',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				169 => array (
					'label' => 'Norway',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				170 => array (
					'label' => 'Oman',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				171 => array (
					'label' => 'Pakistan',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				172 => array (
					'label' => 'Palau',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				173 => array (
					'label' => 'Palestine (State of)',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				174 => array (
					'label' => 'Panama',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				175 => array (
					'label' => 'Papua New Guinea',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				176 => array (
					'label' => 'Paraguay',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				177 => array (
					'label' => 'Peru',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				178 => array (
					'label' => 'Philippines',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				179 => array (
					'label' => 'Pitcairn',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				180 => array (
					'label' => 'Poland',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				181 => array (
					'label' => 'Portugal',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				182 => array (
					'label' => 'Puerto Rico',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				183 => array (
					'label' => 'Qatar',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				184 => array (
					'label' => 'Romania',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				185 => array (
					'label' => 'Russian Federation',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				186 => array (
					'label' => 'Rwanda',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				187 => array (
					'label' => 'Réunion',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				188 => array (
					'label' => 'Saint Barthélemy',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				189 => array (
					'label' => 'Saint Helena, Ascension and Tristan da Cunha',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				190 => array (
					'label' => 'Saint Kitts and Nevis',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				191 => array (
					'label' => 'Saint Lucia',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				192 => array (
					'label' => 'Saint Martin (French part)',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				193 => array (
					'label' => 'Saint Pierre and Miquelon',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				194 => array (
					'label' => 'Saint Vincent and the Grenadines',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				195 => array (
					'label' => 'Samoa',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				196 => array (
					'label' => 'San Marino',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				197 => array (
					'label' => 'Sao Tome and Principe',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				198 => array (
					'label' => 'Saudi Arabia',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				218 => array (
					'label' => 'Schweiz',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				199 => array (
					'label' => 'Senegal',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				200 => array (
					'label' => 'Serbia',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				201 => array (
					'label' => 'Seychelles',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				202 => array (
					'label' => 'Sierra Leone',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				203 => array (
					'label' => 'Singapore',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				204 => array (
					'label' => 'Sint Maarten (Dutch part)',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				205 => array (
					'label' => 'Slovakia',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				206 => array (
					'label' => 'Slovenia',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				207 => array (
					'label' => 'Solomon Islands',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				208 => array (
					'label' => 'Somalia',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				209 => array (
					'label' => 'South Africa',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				210 => array (
					'label' => 'South Georgia and the South Sandwich Islands',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				211 => array (
					'label' => 'South Sudan',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				212 => array (
					'label' => 'Spain',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				213 => array (
					'label' => 'Sri Lanka',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				214 => array (
					'label' => 'Sudan',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				215 => array (
					'label' => 'Suriname',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				216 => array (
					'label' => 'Svalbard and Jan Mayen',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				217 => array (
					'label' => 'Sweden',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				219 => array (
					'label' => 'Syrian Arab Republic',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				220 => array (
					'label' => 'Taiwan, Republic of China',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				221 => array (
					'label' => 'Tajikistan',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				222 => array (
					'label' => 'Tanzania (United Republic of)',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				223 => array (
					'label' => 'Thailand',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				224 => array (
					'label' => 'Timor-Leste',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				225 => array (
					'label' => 'Togo',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				226 => array (
					'label' => 'Tokelau',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				227 => array (
					'label' => 'Tonga',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				228 => array (
					'label' => 'Trinidad and Tobago',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				229 => array (
					'label' => 'Tunisia',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				230 => array (
					'label' => 'Turkmenistan',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				231 => array (
					'label' => 'Turks and Caicos Islands',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				232 => array (
					'label' => 'Tuvalu',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				233 => array (
					'label' => 'Türkiye',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				234 => array (
					'label' => 'Uganda',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				235 => array (
					'label' => 'Ukraine',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				236 => array (
					'label' => 'United Arab Emirates',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				237 => array (
					'label' => 'United Kingdom of Great Britain and Northern Ireland',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				238 => array (
					'label' => 'United States Minor Outlying Islands',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				239 => array (
					'label' => 'United States of America',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				240 => array (
					'label' => 'Uruguay',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				241 => array (
					'label' => 'Uzbekistan',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				242 => array (
					'label' => 'Vanuatu',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				243 => array (
					'label' => 'Vatican City State',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				244 => array (
					'label' => 'Venezuela (Bolivarian Republic of)',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				245 => array (
					'label' => 'Vietnam',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				246 => array (
					'label' => 'Virgin Islands (British)',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				247 => array (
					'label' => 'Virgin Islands (U.S.)',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				248 => array (
					'label' => 'Wallis and Futuna',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				249 => array (
					'label' => 'Western Sahara',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				250 => array (
					'label' => 'Yemen',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				251 => array (
					'label' => 'Zambia',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				252 => array (
					'label' => 'Zimbabwe',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
				253 => array (
					'label' => 'Åland Islands',
					'icon' => 'face-smile',
					'icon_style' => 'regular',
				),
			),
			'required' => '1',
			'style' => 'classic',
			'size' => 'medium',
			'placeholder' => 'Land',
			'label_hide' => '1',
		),
	),
	'settings' => array (
		'themes' => array (
			'wpformsTheme' => 'default',
			'fieldSize' => 'medium',
			'fieldBorderStyle' => 'solid',
			'fieldBorderSize' => '1',
			'fieldBorderRadius' => '3',
			'fieldBackgroundColor' => '#ffffff',
			'fieldBorderColor' => 'rgba(0, 0, 0, 0.25)',
			'fieldTextColor' => 'rgba(0, 0, 0, 0.7)',
			'labelSize' => 'medium',
			'labelColor' => 'rgba(0, 0, 0, 0.85)',
			'labelSublabelColor' => 'rgba(0, 0, 0, 0.55)',
			'labelErrorColor' => '#d63637',
			'buttonSize' => 'medium',
			'buttonBorderStyle' => 'none',
			'buttonBorderSize' => '1',
			'buttonBorderRadius' => '3',
			'buttonBackgroundColor' => '#066aab',
			'buttonBorderColor' => '#066aab',
			'buttonTextColor' => '#ffffff',
			'containerPadding' => '0',
			'containerBorderStyle' => 'none',
			'containerBorderWidth' => '1',
			'containerBorderRadius' => '3',
			'containerBorderColor' => '#000000',
			'containerShadowSize' => 'none',
			'backgroundColor' => 'rgba(0, 0, 0, 0)',
			'backgroundImage' => 'none',
			'backgroundSize' => 'cover',
			'backgroundUrl' => 'url()',
			'fieldMenuColor' => '#ffffff',
			'pageBreakColor' => '#066aab',
			'copyPasteJsonValue' => '{"themeName":"","isCustomTheme":"","wpformsTheme":"default","customCss":"","containerPadding":"0","containerBorderStyle":"none","containerBorderWidth":"1","containerBorderRadius":"3","containerShadowSize":"none","containerBorderColor":"#000000","fieldSize":"medium","fieldBorderStyle":"solid","fieldBorderRadius":"3","fieldBorderSize":"1","fieldBackgroundColor":"#ffffff","fieldBorderColor":"rgba(0, 0, 0, 0.25)","fieldTextColor":"rgba(0, 0, 0, 0.7)","fieldMenuColor":"#ffffff","pageBreakColor":"#066aab","labelSize":"medium","labelColor":"rgba(0, 0, 0, 0.85)","labelSublabelColor":"rgba(0, 0, 0, 0.55)","labelErrorColor":"#d63637","buttonSize":"medium","buttonBorderStyle":"none","buttonBorderSize":"1","buttonBorderRadius":"3","buttonBackgroundColor":"#066aab","buttonBorderColor":"#066aab","buttonTextColor":"#ffffff","backgroundColor":"rgba(0, 0, 0, 0)","backgroundPosition":"center center","backgroundUrl":"url()","backgroundRepeat":"no-repeat","backgroundSize":"cover","backgroundSizeMode":"cover","backgroundWidth":"100","backgroundHeight":"100","backgroundImage":"none"}',
		),
		'form_title' => 'OPTIGEM WEB Event Example Form',
		'form_tags' => array (
			0 => 'oweb_guardian_billing',
			1 => 'oweb_position_before',
		),
		'submit_text' => 'Anmelden',
		'submit_text_processing' => 'Formular wird übermittelt ...',
		'notification_enable' => '1',
		'notifications' => array (
			1 => array (
				'enable' => '1',
				'notification_name' => 'Default Notification',
				'email' => '{admin_email}',
				'subject' => 'New Entry: Simple Contact Form',
				'sender_name' => 'TWx Software Development Page',
				'sender_address' => '{admin_email}',
				'replyto' => '{field_id="2"}',
				'message' => '{all_fields}',
				'file_upload_attachment_fields' => array (
				),
				'entry_csv_attachment_entry_information' => array (
				),
				'entry_csv_attachment_file_name' => 'entry-details',
			),
		),
		'confirmations' => array (
			1 => array (
				'name' => 'Default Confirmation',
				'type' => 'message',
				'message' => '<p>Das Anmeldeformular wurde erfolgreich eingereicht!</p>',
				'message_scroll' => '1',
				'page' => 'previous_page',
				'message_entry_preview_style' => 'basic',
			),
		),
		'antispam_v3' => '1',
		'store_spam_entries' => '1',
		'anti_spam' => array (
			'time_limit' => array (
				'enable' => '1',
				'duration' => '2',
			),
			'filtering_store_spam' => '1',
			'country_filter' => array (
				'action' => 'allow',
				'country_codes' => array (
				),
				'message' => 'Sorry, this form does not accept submissions from your country.',
			),
			'keyword_filter' => array (
				'message' => 'Sorry, your message can\'t be submitted because it contains prohibited words.',
			),
		),
	),
);
	}
}
new WPForms_Template_optigem_web_event_example();
endif;
