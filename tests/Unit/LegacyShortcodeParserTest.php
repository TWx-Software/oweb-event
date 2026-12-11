<?php

use PHPUnit\Framework\TestCase;

/**
 * @covers OWEB_Legacy_Shortcode_Parser
 */
class LegacyShortcodeParserTest extends TestCase
{
    public function test_parses_required_and_optional_fields(): void
    {
        $definition = OWEB_Legacy_Shortcode_Parser::parse(
            array(
                'firstname' => '',
                'r_lastname' => 'Nachname',
            )
        );

        $rows = $definition->rows;

        $this->assertCount( 2, $rows );
        $this->assertSame( 'field', $rows[0]['kind'] );
        $this->assertSame( 'firstname', $rows[0]['api_field'] );
        $this->assertFalse( $rows[0]['required'] );

        $this->assertSame( 'field', $rows[1]['kind'] );
        $this->assertSame( 'lastname', $rows[1]['api_field'] );
        $this->assertTrue( $rows[1]['required'] );
        $this->assertSame( 'Nachname', $rows[1]['placeholder'] );
    }

    public function test_parses_guardian_prefix(): void
    {
        $definition = OWEB_Legacy_Shortcode_Parser::parse(
            array(
                'r_g_street' => '',
            )
        );

        $row = $definition->rows[0];

        $this->assertSame( 'street', $row['api_field'] );
        $this->assertTrue( $row['required'] );
        $this->assertTrue( $row['guardian'] );
        $this->assertFalse( $row['fixed'] );
    }

    public function test_parses_fixed_field(): void
    {
        $definition = OWEB_Legacy_Shortcode_Parser::parse(
            array(
                'fix_pricecategory' => 'Standard',
            )
        );

        $row = $definition->rows[0];

        $this->assertSame( 'pricecategory', $row['api_field'] );
        $this->assertTrue( $row['fixed'] );
        $this->assertSame( 'Standard', $row['fixed_value'] );
    }

    public function test_parses_special_values(): void
    {
        $definition = OWEB_Legacy_Shortcode_Parser::parse(
            array(
                'personaltitle' => 's-box:Anrede/Herr/Frau',
                'profession'    => 's-text:Titel/Bitte eintragen',
                'r_custom12'    => 's-atb:https://example.de/atb',
                'r_custom13'    => 's-atb-accepted:Ich bestätige hiermit',
            )
        );

        $rows = $definition->rows;

        $this->assertSame( array( 'Herr' => 'Herr', 'Frau' => 'Frau' ), $rows[0]['options'] );
        $this->assertSame( 'Anrede', $rows[0]['title'] );
        $this->assertSame( 'box', $rows[0]['special'] );

        $this->assertSame( 'text', $rows[1]['special'] );
        $this->assertSame( 'Titel', $rows[1]['title'] );
        $this->assertSame( 'Bitte eintragen', $rows[1]['placeholder'] );

        $this->assertSame( 'atb', $rows[2]['special'] );
        $this->assertSame( 'https://example.de/atb', $rows[2]['link'] );
        $this->assertTrue( $rows[2]['required'] );
        $this->assertSame( 'custom12', $rows[2]['api_field'] );

        $this->assertSame( 'atb_accepted', $rows[3]['special'] );
        $this->assertSame( 'Ich bestätige hiermit', $rows[3]['text'] );
    }

    public function test_parses_text_field_type_override(): void
    {
        $definition = OWEB_Legacy_Shortcode_Parser::parse(
            array(
                'r_custom2' => 's-text:Geburtsdatum (Zur Einteilung in die Gruppe)/type=date/Bitte hier eintragen',
            )
        );

        $row = $definition->rows[0];

        $this->assertSame( 'text', $row['special'] );
        $this->assertSame( 'date', $row['type'] );
        $this->assertSame( 'Geburtsdatum (Zur Einteilung in die Gruppe)', $row['title'] );
        $this->assertSame( 'Bitte hier eintragen', $row['placeholder'] );
        $this->assertSame( 'custom2', $row['api_field'] );
    }

    public function test_text_field_without_type_has_no_type_key(): void
    {
        $definition = OWEB_Legacy_Shortcode_Parser::parse(
            array(
                'profession' => 's-text:Titel/Bitte eintragen',
            )
        );

        $this->assertArrayNotHasKey( 'type', $definition->rows[0] );
    }

    public function test_parses_multi_project(): void
    {
        $definition = OWEB_Legacy_Shortcode_Parser::parse(
            array(
                'project_number' => 's-multi:Bitte wählen/1125=Projekt A/3125=Projekt B',
            )
        );

        $row = $definition->rows[0];

        $this->assertSame( OWEB_Form_Definition::KIND_PROJECT_NUMBER, $row['kind'] );
        $this->assertTrue( $row['multi'] );
        $this->assertSame( 'Bitte wählen', $row['title'] );
        $this->assertSame( array( '1125' => 'Projekt A', '3125' => 'Projekt B' ), $row['projects'] );
    }

    public function test_parses_single_project_number_as_hidden(): void
    {
        $definition = OWEB_Legacy_Shortcode_Parser::parse( array( 'project_number' => '50' ) );

        $row = $definition->rows[0];

        $this->assertSame( OWEB_Form_Definition::KIND_PROJECT_NUMBER, $row['kind'] );
        $this->assertFalse( $row['multi'] );
        $this->assertSame( '50', $row['value'] );
    }

    public function test_parses_control_keys(): void
    {
        $definition = OWEB_Legacy_Shortcode_Parser::parse(
            array(
                'single_person_mode' => '',
                'participant'        => '',
                'x_api_key'          => 'secret',
                'submit_button_text' => 'Anmelden',
                'legalguardian'      => '',
            )
        );

        $this->assertTrue( $definition->single_person_mode );
        $this->assertTrue( $definition->has_guardian_button );
        $this->assertSame( 'Anmelden', $definition->submit_button_text );

        $this->assertSame( OWEB_Form_Definition::KIND_SINGLE_PERSON_MODE, $definition->rows[0]['kind'] );
        $this->assertSame( OWEB_Form_Definition::KIND_PARTICIPANT, $definition->rows[1]['kind'] );
        $this->assertSame( array( 'kind' => 'hidden', 'key' => 'x_api_key', 'value' => 'secret' ), $definition->rows[2] );
    }

    public function test_unknown_fields_are_ignored(): void
    {
        $definition = OWEB_Legacy_Shortcode_Parser::parse( array( 'doesnotexist' => 'x', 'line1' => 'Titel' ) );

        $this->assertCount( 1, $definition->rows );
        $this->assertSame( OWEB_Form_Definition::KIND_LINE, $definition->rows[0]['kind'] );
    }

    public function test_legacy_atts_roundtrip_with_generic_shortcode_attributes(): void
    {
        $shortcode = array(
            'type'               => 'dynamic',
            'id'                 => 'public-example',
            'info'               => 'Register participants for an OPTIGEM WEB event.',
            'project_number'     => '12345',
            'line1'              => 'Participant details',
            'r_firstname'        => '',
            'r_lastname'         => '',
            'r_emailprivate'     => '',
            'fix_pricecategory'  => 'Standard',
            'submit_button_text' => 'Register',
        );

        $definition = OWEB_Legacy_Shortcode_Parser::parse( $shortcode );
        $atts       = $definition->to_legacy_atts();

        $expected = $shortcode;
        unset( $expected['type'], $expected['id'], $expected['info'] );

        $this->assertSame( $expected, $atts );
    }

    public function test_parses_invoice_recipient_prefix(): void
    {
        $definition = OWEB_Legacy_Shortcode_Parser::parse(
            array(
                'ir_lastname' => 'Rentenversicherung West',
                'ir_email'    => 'n.neumann@rente-west.de',
            )
        );

        $rows = $definition->rows;

        $this->assertSame( 'lastname', $rows[0]['api_field'] );
        $this->assertTrue( $rows[0]['invoice_recipient'] );
        $this->assertSame( 'email', $rows[1]['api_field'] );
        $this->assertTrue( $rows[1]['invoice_recipient'] );
    }

    public function test_parses_legal_guardian_group_prefix(): void
    {
        $definition = OWEB_Legacy_Shortcode_Parser::parse(
            array(
                'lg_referenceid' => 'LG1',
                'lg_lastname'    => 'Muster',
                'lg2_firstname'  => 'Erika',
            )
        );

        $rows = $definition->rows;

        $this->assertSame( 'referenceid', $rows[0]['api_field'] );
        $this->assertTrue( $rows[0]['legal_guardian'] );
        $this->assertSame( 1, $rows[0]['legal_guardian_group'] );

        $this->assertSame( 'lastname', $rows[1]['api_field'] );
        $this->assertTrue( $rows[1]['legal_guardian'] );
        $this->assertSame( 1, $rows[1]['legal_guardian_group'] );

        $this->assertSame( 'firstname', $rows[2]['api_field'] );
        $this->assertTrue( $rows[2]['legal_guardian'] );
        $this->assertSame( 2, $rows[2]['legal_guardian_group'] );
    }

    public function test_parses_payment_identifier_and_method_as_hidden(): void
    {
        $definition = OWEB_Legacy_Shortcode_Parser::parse(
            array(
                'paymentidentifier' => '12345',
                'paymentmethod'     => '2',
            )
        );

        $this->assertSame(
            array(
                array( 'kind' => 'hidden', 'key' => 'paymentidentifier', 'value' => '12345' ),
                array( 'kind' => 'hidden', 'key' => 'paymentmethod', 'value' => '2' ),
            ),
            $definition->rows
        );
    }

    public function test_legacy_atts_roundtrip_with_generic_shortcode(): void
    {
        $shortcode = array(
            'x_optigem_client' => '50',
            'type'             => 'dynamic',
            'id'               => 'generic',
            'project_number'   => '2712001',
            'submit_button_text' => 'Anmelden',
            'line1'            => 'Angaben Teilnehmer:in',
            'participant'      => '',
            'r_personaltitle'  => 's-box:Anrede/Frau/Herr',
            'professionaltitle' => 's-text:Titel (Dr., Prof., etc.)/Bitte hier eintragen.',
            'separator1'       => '',
            'r_firstname'      => '',
            'r_lastname'       => '',
            'r_street'         => '',
            'r_postalcode'     => '',
            'r_city'           => '',
            'country'          => '',
            'r_emailprivate'   => '',
            'r_custom1'        => 's-text:Do you have any accessibility or dietary requirements?/Please provide details.',
            'separator10'      => '',
            'pricecategory'    => 's-box:Ticket/Standard/Supporter',
            'line2'            => 'Weitere Informationen',
            'r_custom2'        => 's-box:Zimmerkategorie/EZ mit Dusche und WC/EZ Dusche und WC im Flur',
            'r_custom3'        => 's-box:Ich bevorzuge/vegetarisch=vegetarische Kost/fleisch=Fleisch beim Essen',
            'custom4'          => 's-text:Ich habe Nahrungsunverträglichkeiten, wenn ja, welche/Bitte hier eintragen.',
            'r_custom5'        => 's-box:I agree to sharing my contact details with the event organizers/Yes/No',
            'custom_field_block' => '',
            'line3'            => 'Rechnungsadresse (falls abweichend)',
            'g_firstname'      => '',
            'g_lastname'       => '',
            'g_nameaffix'      => 'Institution/Einrichtung',
            'g_street'         => '',
            'g_postalcode'     => '',
            'g_city'           => '',
            'g_country'        => '',
            'g_emailbusiness'  => 'E-Mail',
            'line4'            => 'Sonstiges',
            'custom12'         => 's-text:Wir sind neugierig: Wie bist du auf diese Veranstaltung aufmerksam geworden?/Bitte hier eintragen.',
            'separator2'       => '',
            'custom13'         => 's-text:Notizen/Bitte hier eintragen.',
            'separator3'       => '',
            'r_custom14'       => 's-atb:https://example.test/privacy',
        );

        $definition = OWEB_Legacy_Shortcode_Parser::parse( $shortcode );
        $atts       = $definition->to_legacy_atts();

        $expected = $shortcode;
        unset( $expected['type'], $expected['id'], $expected['info'], $expected['submit_button_text'] );
        $expected['submit_button_text'] = 'Anmelden';

        $this->assertSame( $expected, $atts );
    }

    public function test_order_is_preserved(): void
    {
        $atts = array(
            'single_person_mode' => '',
            'line1'              => 'Abschnitt 1',
            'project_number'     => 's-multi:Bitte wählen/1125=A',
            'line2'              => 'Abschnitt 2',
            'r_firstname'        => '',
            'separator1'         => '',
            'fix_pricecategory'  => 'Standard',
            'r_custom12'         => 's-atb:https://example.de/atb',
        );

        $definition = OWEB_Legacy_Shortcode_Parser::parse( $atts );

        $this->assertSame( $atts, $definition->to_legacy_atts() );
    }

    public function test_builder_style_line_and_separator_rows_gain_keys(): void
    {
        $definition = new OWEB_Form_Definition();
        $definition->rows = array(
            array( 'kind' => 'line', 'title' => 'Personendaten' ),
            array( 'kind' => 'separator' ),
            array( 'kind' => 'line', 'title' => 'Sonstiges' ),
            array( 'kind' => 'field', 'api_field' => 'firstname', 'placeholder' => '' ),
        );

        $atts = $definition->to_legacy_atts();

        $this->assertArrayHasKey( 'line1', $atts );
        $this->assertSame( 'Personendaten', $atts['line1'] );
        $this->assertArrayHasKey( 'separator1', $atts );
        $this->assertSame( '', $atts['separator1'] );
        $this->assertArrayHasKey( 'line2', $atts );
        $this->assertSame( 'Sonstiges', $atts['line2'] );
        $this->assertArrayNotHasKey( '', $atts );
    }
}
