<?php

use PHPUnit\Framework\TestCase;

/**
 * @covers OWEB_Reg_Data
 */
class RegDataTest extends TestCase
{
    public function test_basic_json_structure(): void
    {
        $regdata = new OWEB_Reg_Data( 'https://optigem.example/api/registrations' );
        $regdata->set_api_key( 'secret' );
        $regdata->set_client_id( 1 );
        $regdata->set_project_number( 202212 );

        $json = json_decode( $regdata->generate_json(), true );

        $this->assertSame( 202212, $json['projectNumber'] );
        $this->assertArrayNotHasKey( 'paymentMethod', $json );
        $this->assertArrayNotHasKey( 'paymentIdentifier', $json );
        $this->assertSame( array(), $json['participants'] );
    }

    public function test_handle_post_data_builds_participant_guardian_custom(): void
    {
        $regdata = new OWEB_Reg_Data( 'https://optigem.example/api/registrations' );
        $regdata->set_api_key( 'secret' );
        $regdata->set_client_id( 1 );

        $regdata->handle_post_data(
            array(
                'project_number' => 50,
                'firstname'      => 'Max',
                'lastname'       => 'Muster',
                'custom1'        => 'ja',
                'custom14'       => 'vegetarisch',
                'g_firstname'    => 'Erika',
                'g_lastname'     => 'Muster',
            )
        );

        $json = json_decode( $regdata->generate_json(), true );

        $this->assertSame( 50, $json['projectNumber'] );
        $this->assertCount( 1, $json['participants'] );

        $participant = $json['participants'][0];

        $this->assertSame( 'Max', $participant['firstname'] );
        $this->assertSame( 'Muster', $participant['lastname'] );
        $this->assertSame( array( 'custom1' => 'ja', 'custom14' => 'vegetarisch' ), $participant['custom'] );
        $this->assertSame( array( 'firstname' => 'Erika', 'lastname' => 'Muster' ), $participant['legalGuardian'] );
    }

    public function test_handle_post_data_date_of_birth(): void
    {
        $regdata = new OWEB_Reg_Data( 'https://optigem.example/api/registrations' );
        $regdata->set_api_key( 'secret' );
        $regdata->set_client_id( 1 );

        $regdata->handle_post_data(
            array(
                'firstname'   => 'Max',
                'lastname'    => 'Muster',
                'dateOfBirth' => '1990-05-05',
            )
        );

        $json = json_decode( $regdata->generate_json(), true );

        $participant = $json['participants'][0];

        $this->assertSame( '1990-05-05', $participant['dateOfBirth'] );
        $this->assertArrayNotHasKey( 'custom', $participant );
    }

    public function test_handle_post_data_without_guardian(): void
    {
        $regdata = new OWEB_Reg_Data( 'https://optigem.example/api/registrations' );
        $regdata->set_api_key( 'secret' );
        $regdata->set_client_id( 1 );

        $regdata->handle_post_data(
            array(
                'firstname' => 'Max',
                'lastname'  => 'Muster',
            )
        );

        $json = json_decode( $regdata->generate_json(), true );

        $this->assertCount( 1, $json['participants'] );
        $this->assertArrayNotHasKey( 'legalGuardian', $json['participants'][0] );
    }

    public function test_multi_project_collection(): void
    {
        $regdata = new OWEB_Reg_Data( 'https://optigem.example/api/registrations' );
        $regdata->set_api_key( 'secret' );
        $regdata->set_client_id( 1 );

        $regdata->handle_post_data(
            array(
                'project_number-1125' => '1125',
                'project_number-3125' => '3125',
            )
        );

        $this->assertSame( array( '1125', '3125' ), $regdata->get_multi_project() );
    }

    public function test_payment_identifier_and_method(): void
    {
        $regdata = new OWEB_Reg_Data( 'https://optigem.example/api/registrations' );
        $regdata->set_api_key( 'secret' );
        $regdata->set_client_id( 1 );

        $regdata->handle_post_data(
            array(
                'project_number'   => 202212,
                'paymentidentifier' => '12345',
                'paymentmethod'     => '2',
                'firstname'         => 'Max',
            )
        );

        $json = json_decode( $regdata->generate_json(), true );

        $this->assertSame( 12345, $json['paymentIdentifier'] );
        $this->assertSame( 2, $json['paymentMethod'] );
        $this->assertArrayNotHasKey( 'invoiceRecipient', $json );
        $this->assertArrayNotHasKey( 'legalGuardians', $json );
    }

    public function test_invoice_recipient_object(): void
    {
        $regdata = new OWEB_Reg_Data( 'https://optigem.example/api/registrations' );
        $regdata->set_api_key( 'secret' );
        $regdata->set_client_id( 1 );

        $regdata->handle_post_data(
            array(
                'ir_lastname' => 'Rentenversicherung West',
                'ir_nameaffix' => 'Herrn Norbert Neumann',
                'ir_email'    => 'n.neumann@rente-west.de',
                'ir_street'   => 'Heßlingsweg 12',
                'ir_postalcode' => '44309',
                'ir_city'     => 'Dortmund',
                'firstname'   => 'Jutta',
                'lastname'    => 'Muster',
            )
        );

        $json = json_decode( $regdata->generate_json(), true );

        $this->assertSame(
            array(
                'lastname'   => 'Rentenversicherung West',
                'nameAffix'  => 'Herrn Norbert Neumann',
                'email'      => 'n.neumann@rente-west.de',
                'street'     => 'Heßlingsweg 12',
                'postalCode' => '44309',
                'city'       => 'Dortmund',
            ),
            $json['invoiceRecipient']
        );
        $this->assertSame( 'Jutta', $json['participants'][0]['firstname'] );
    }

    public function test_top_level_legal_guardians(): void
    {
        $regdata = new OWEB_Reg_Data( 'https://optigem.example/api/registrations' );
        $regdata->set_api_key( 'secret' );
        $regdata->set_client_id( 1 );

        $regdata->handle_post_data(
            array(
                'lg_referenceid' => 'LG1',
                'lg_lastname'    => 'Muster',
                'lg_firstname'   => 'Erika',
                'lg2_referenceid' => 'LG2',
                'lg2_lastname'   => 'Mustermann',
                'firstname'      => 'Max',
                'lastname'       => 'Muster',
                'legalguardianreference' => 'LG1',
            )
        );

        $json = json_decode( $regdata->generate_json(), true );

        $this->assertSame(
            array(
                array( 'referenceId' => 'LG1', 'lastname' => 'Muster', 'firstname' => 'Erika' ),
                array( 'referenceId' => 'LG2', 'lastname' => 'Mustermann' ),
            ),
            $json['legalGuardians']
        );
        $this->assertSame( 'LG1', $json['participants'][0]['legalGuardianReference'] );
    }

    public function test_is_invoice_recipient_checkbox_coercion(): void
    {
        $regdata = new OWEB_Reg_Data( 'https://optigem.example/api/registrations' );
        $regdata->set_api_key( 'secret' );
        $regdata->set_client_id( 1 );

        $regdata->handle_post_data(
            array(
                'firstname'            => 'Max',
                'lastname'             => 'Muster',
                'isinvoicerecipient'   => 'on',
                'g_firstname'          => 'Erika',
                'g_lastname'           => 'Muster',
                'g_isinvoicerecipient' => 'on',
            )
        );

        $json = json_decode( $regdata->generate_json(), true );

        $this->assertTrue( $json['participants'][0]['isInvoiceRecipient'] );
        $this->assertTrue( $json['participants'][0]['legalGuardian']['isInvoiceRecipient'] );
    }

    public function test_invoice_recipient_dropped_when_participant_flagged(): void
    {
        $regdata = new OWEB_Reg_Data( 'https://optigem.example/api/registrations' );
        $regdata->set_api_key( 'secret' );
        $regdata->set_client_id( 1 );

        $regdata->handle_post_data(
            array(
                'firstname'          => 'Max',
                'lastname'           => 'Muster',
                'isinvoicerecipient' => 'on',
                'ir_firstname'       => 'Rentenversicherung West',
                'ir_lastname'        => 'Muster',
                'ir_street'          => 'Heßlingsweg 12',
                'ir_postalcode'      => '44309',
                'ir_city'            => 'Dortmund',
            )
        );

        $json = json_decode( $regdata->generate_json(), true );

        $this->assertTrue( $json['participants'][0]['isInvoiceRecipient'] );
        $this->assertArrayNotHasKey( 'invoiceRecipient', $json );
    }

    public function test_only_first_participant_keeps_invoice_recipient_flag(): void
    {
        $regdata = new OWEB_Reg_Data( 'https://optigem.example/api/registrations' );
        $regdata->set_api_key( 'secret' );
        $regdata->set_client_id( 1 );

        $regdata->handle_post_data(
            array(
                'participant'        => '',
                'firstname'          => 'Max',
                'lastname'           => 'Muster',
                'isinvoicerecipient' => 'on',
                'participant__clone_1' => '',
                'firstname__clone_1' => 'Erika',
                'lastname__clone_1'  => 'Muster',
                'isinvoicerecipient__clone_1' => 'on',
            )
        );

        $json = json_decode( $regdata->generate_json(), true );

        $this->assertTrue( $json['participants'][0]['isInvoiceRecipient'] );
        $this->assertFalse( $json['participants'][1]['isInvoiceRecipient'] );
    }

    public function test_multi_participant_cloned_submission(): void
    {
        $regdata = new OWEB_Reg_Data( 'https://optigem.example/api/registrations' );
        $regdata->set_api_key( 'secret' );
        $regdata->set_client_id( 1 );

        $regdata->handle_post_data(
            array(
                'project_number'       => 99,
                'participant'          => '',
                'firstname'            => 'Manfred',
                'lastname'             => 'Muster',
                'street'               => 'Hohenbuschei-Alle 1',
                'postalcode'           => '44309',
                'city'                 => 'Dortmund',
                'participant__clone_1' => '',
                'firstname__clone_1'   => 'Max',
                'lastname__clone_1'    => 'Muster',
                'street__clone_1'      => 'Hohenbuschei-Alle 1',
                'postalcode__clone_1'  => '44309',
                'city__clone_1'        => 'Dortmund',
            )
        );

        $json = json_decode( $regdata->generate_json(), true );

        $this->assertCount( 2, $json['participants'] );
        $this->assertSame( 'Manfred', $json['participants'][0]['firstname'] );
        $this->assertSame( 'Max', $json['participants'][1]['firstname'] );
        $this->assertSame( 'Muster', $json['participants'][1]['lastname'] );
        $this->assertSame( '44309', $json['participants'][1]['postalCode'] );
    }

    public function test_guardian_billing_option(): void
    {
        $regdata = new OWEB_Reg_Data( 'https://optigem.example/api/registrations' );

        $this->assertFalse( $regdata->get_option_gb() );

        $regdata->set_option_gb( true );

        $this->assertTrue( $regdata->get_option_gb() );
    }
}