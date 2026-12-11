<?php

use PHPUnit\Framework\TestCase;

/**
 * @covers OWEB_Form_Definition
 */
class FormDefinitionTest extends TestCase
{
    public function test_defaults_are_sane(): void
    {
        $definition = new OWEB_Form_Definition();

        $this->assertSame( '', $definition->id );
        $this->assertSame( 'OPTIGEM WEB Event Registration', $definition->title );
        $this->assertSame( 'Einreichen', $definition->submit_button_text );
        $this->assertFalse( $definition->single_person_mode );
        $this->assertFalse( $definition->has_guardian_button );
        $this->assertSame( '', $definition->category );
        $this->assertSame( array(), $definition->rows );
    }

    public function test_category_roundtrip(): void
    {
        $definition = new OWEB_Form_Definition();
        $definition->id       = 'kurs-a';
        $definition->category = 'Kurse';
        $definition->rows     = array(
            array( 'kind' => 'field', 'api_field' => 'firstname', 'required' => true ),
        );

        $json     = $definition->to_json();
        $restored = OWEB_Form_Definition::from_json( $json );

        $this->assertNotNull( $restored );
        $this->assertSame( 'Kurse', $restored->category );
        $this->assertSame( $definition->rows, $restored->rows );
    }

    public function test_array_roundtrip(): void
    {
        $definition = new OWEB_Form_Definition();
        $definition->id                  = 'konferenz-2026';
        $definition->title               = 'Konferenz 2026';
        $definition->info                = 'Bitte alle Felder ausfüllen.';
        $definition->submit_button_text  = 'Jetzt anmelden';
        $definition->single_person_mode  = true;
        $definition->has_guardian_button = true;
        $definition->tags                = array( 'oweb_dryrun' );
        $definition->rows                = array(
            array( 'kind' => 'line', 'title' => 'Angaben' ),
            array( 'kind' => 'field', 'api_field' => 'firstname', 'required' => true ),
            array( 'kind' => 'separator' ),
        );

        $restored = OWEB_Form_Definition::from_array( $definition->to_array() );

        $this->assertInstanceOf( OWEB_Form_Definition::class, $restored );
        $this->assertSame( 'konferenz-2026', $restored->id );
        $this->assertSame( 'Konferenz 2026', $restored->title );
        $this->assertSame( 'Bitte alle Felder ausfüllen.', $restored->info );
        $this->assertSame( 'Jetzt anmelden', $restored->submit_button_text );
        $this->assertTrue( $restored->single_person_mode );
        $this->assertTrue( $restored->has_guardian_button );
        $this->assertSame( array( 'oweb_dryrun' ), $restored->tags );
        $this->assertSame( $definition->rows, $restored->rows );
    }

    public function test_json_roundtrip(): void
    {
        $definition = new OWEB_Form_Definition();
        $definition->id   = 'form-a';
        $definition->rows = array(
            array( 'kind' => 'field', 'api_field' => 'lastname', 'required' => true, 'placeholder' => 'Nachname' ),
        );

        $json     = $definition->to_json();
        $restored = OWEB_Form_Definition::from_json( $json );

        $this->assertNotNull( $restored );
        $this->assertSame( 'form-a', $restored->id );
        $this->assertSame( $definition->to_array(), $restored->to_array() );
    }

    public function test_from_json_rejects_invalid_json(): void
    {
        $this->assertNull( OWEB_Form_Definition::from_json( 'this is not json' ) );
        $this->assertNull( OWEB_Form_Definition::from_json( '' ) );
        $this->assertNull( OWEB_Form_Definition::from_json( '42' ) );
    }

    public function test_unknown_row_kinds_are_dropped(): void
    {
        $definition = OWEB_Form_Definition::from_array(
            array(
                'rows' => array(
                    array( 'kind' => 'field', 'api_field' => 'firstname' ),
                    array( 'kind' => 'not-a-real-kind' ),
                    'string-row',
                    array( 'kind' => 'separator' ),
                ),
            )
        );

        $this->assertCount( 2, $definition->rows );
        $this->assertSame( 'field', $definition->rows[0]['kind'] );
        $this->assertSame( 'separator', $definition->rows[1]['kind'] );
    }

    public function test_to_legacy_atts_encodes_text_field_type(): void
    {
        $definition = new OWEB_Form_Definition();
        $definition->rows = array(
            array( 'kind' => 'field', 'api_field' => 'custom2', 'special' => 'text', 'title' => 'Geburtsdatum', 'placeholder' => 'Bitte eintragen', 'type' => 'date' ),
            array( 'kind' => 'field', 'api_field' => 'custom3', 'special' => 'text', 'title' => 'Notizen', 'placeholder' => 'Bitte eintragen' ),
        );

        $atts = $definition->to_legacy_atts();

        $this->assertSame( 's-text:Geburtsdatum/type=date/Bitte eintragen', $atts['custom2'] );
        $this->assertSame( 's-text:Notizen/Bitte eintragen', $atts['custom3'] );
    }

    public function test_to_legacy_atts_escapes_slashes_in_text_title(): void
    {
        $definition = new OWEB_Form_Definition();
        $definition->rows = array(
            array( 'kind' => 'field', 'api_field' => 'custom1', 'special' => 'text', 'title' => 'Nahrungsunverträglichkeiten / Allergien', 'placeholder' => 'Bitte hier eintragen ...' ),
        );

        $atts = $definition->to_legacy_atts();

        $this->assertSame( 's-text:Nahrungsunverträglichkeiten %2F Allergien/Bitte hier eintragen ...', $atts['custom1'] );
    }

    public function test_billing_block_is_accepted_and_maps_to_custom_field_block(): void
    {
        $definition = OWEB_Form_Definition::from_array(
            array(
                'rows' => array(
                    array( 'kind' => 'field', 'api_field' => 'firstname' ),
                    array( 'kind' => 'billing_block' ),
                    array( 'kind' => 'field', 'api_field' => 'lastname', 'invoice_recipient' => true ),
                ),
            )
        );

        $this->assertSame( 'billing_block', $definition->rows[1]['kind'] );

        $atts = $definition->to_legacy_atts();

        $this->assertArrayHasKey( 'custom_field_block', $atts );
        $this->assertArrayHasKey( 'ir_lastname', $atts );
    }
}