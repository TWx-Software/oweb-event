<?php

use PHPUnit\Framework\TestCase;

/**
 * Guards backward compatibility with the OPTIGEM WEB Event API v24.1.
 *
 * Every payload produced from a v24.1-style form must contain exactly the
 * top level keys "projectNumber" and "participants" and none of the fields
 * that were only introduced with API v26.2.
 *
 * @covers OWEB_Reg_Data
 */
class V241CompatibilityTest extends TestCase
{
    private function reg_data(): OWEB_Reg_Data
    {
        $regdata = new OWEB_Reg_Data( 'https://optigem.example/api/registrations' );
        $regdata->set_api_key( 'secret' );
        $regdata->set_client_id( 1 );

        return $regdata;
    }

    public function test_family_registration_matches_v24_1(): void
    {
        $regdata = $this->reg_data();

        $regdata->handle_post_data(
            array(
                'project_number'        => 202212,
                'participant'           => '',
                'referenceid'           => 'R2FB48NW',
                'lastname'              => 'Muster',
                'firstname'             => 'Manfred',
                'gender'                => 0,
                'dateofbirth'           => '1986-03-28',
                'street'                => 'Hohenbuschei-Alle 1',
                'postalcode'            => '44309',
                'city'                  => 'Dortmund',
                'email'                 => 'manfred.muster@example.com',
                'phone'                 => '0123456789',
                'subscribetonewsletter' => 'on',
                'pricecategory'         => 'Standard',
                'participant__clone_1'  => '',
                'lastname__clone_1'     => 'Muster',
                'firstname__clone_1'    => 'Max',
                'gender__clone_1'       => 0,
                'dateofbirth__clone_1'  => '2014-09-12',
                'street__clone_1'       => 'Hohenbuschei-Alle 1',
                'postalcode__clone_1'   => '44309',
                'city__clone_1'         => 'Dortmund',
                'comment__clone_1'      => 'laktoseintollerant',
                'pricecategory__clone_1' => 'Standard',
                'legalguardianreference__clone_1' => 'R2FB48NW',
                'participant__clone_2'  => '',
                'lastname__clone_2'     => 'Muster',
                'firstname__clone_2'    => 'Mirco',
                'gender__clone_2'       => 0,
                'dateofbirth__clone_2'  => '2002-07-08',
                'street__clone_2'       => 'Hohenbuschei-Alle 1',
                'postalcode__clone_2'   => '44309',
                'city__clone_2'         => 'Dortmund',
                'pricecategory__clone_2' => 'Erwachsenes Kind',
                'legalguardianreference__clone_2' => 'R2FB48NW',
            )
        );

        $json = json_decode( $regdata->generate_json(), true );

        $this->assertSame( array( 'projectNumber', 'participants' ), array_keys( $json ) );
        $this->assertArrayNotHasKey( 'paymentMethod', $json );
        $this->assertArrayNotHasKey( 'paymentIdentifier', $json );
        $this->assertArrayNotHasKey( 'invoiceRecipient', $json );
        $this->assertArrayNotHasKey( 'legalGuardians', $json );

        $expected = array(
            'projectNumber' => 202212,
            'participants'  => array(
                array(
                    'referenceId'          => 'R2FB48NW',
                    'lastname'             => 'Muster',
                    'firstname'            => 'Manfred',
                    'gender'               => 0,
                    'dateOfBirth'          => '1986-03-28',
                    'street'               => 'Hohenbuschei-Alle 1',
                    'postalCode'           => '44309',
                    'city'                 => 'Dortmund',
                    'email'                => 'manfred.muster@example.com',
                    'phone'                => '0123456789',
                    'subscribeToNewsletter' => true,
                    'pricecategory'        => 'Standard',
                ),
                array(
                    'lastname'              => 'Muster',
                    'firstname'             => 'Max',
                    'gender'                => 0,
                    'dateOfBirth'           => '2014-09-12',
                    'street'                => 'Hohenbuschei-Alle 1',
                    'postalCode'            => '44309',
                    'city'                  => 'Dortmund',
                    'comment'               => 'laktoseintollerant',
                    'pricecategory'         => 'Standard',
                    'legalGuardianReference' => 'R2FB48NW',
                ),
                array(
                    'lastname'              => 'Muster',
                    'firstname'             => 'Mirco',
                    'gender'                => 0,
                    'dateOfBirth'           => '2002-07-08',
                    'street'                => 'Hohenbuschei-Alle 1',
                    'postalCode'            => '44309',
                    'city'                  => 'Dortmund',
                    'pricecategory'         => 'Erwachsenes Kind',
                    'legalGuardianReference' => 'R2FB48NW',
                ),
            ),
        );

        $this->assertSame( self::canonicalize( $expected ), self::canonicalize( $json ) );
    }

    public function test_minor_with_guardian_matches_v24_1(): void
    {
        $regdata = $this->reg_data();

        $regdata->handle_post_data(
            array(
                'project_number' => 202212,
                'participant'    => '',
                'lastname'       => 'Muster',
                'firstname'      => 'Mareike',
                'gender'         => 1,
                'dateofbirth'    => '2014-09-12',
                'street'         => 'Hohenbuschei-Alle 1',
                'postalcode'     => '44309',
                'city'           => 'Dortmund',
                'comment'        => 'Mein Kind ist laktoseintollerant',
                'custom1'        => 'ja',
                'custom8'        => 'Zustimmung',
                'custom10'       => 'Übernachtung in eigenem Zelt',
                'custom14'       => 'vegetarisch',
                'g_lastname'     => 'Muster',
                'g_firstname'    => 'Erika',
                'g_gender'       => 1,
                'g_dateofbirth'  => '1980-09-13',
                'g_email'        => 'erika.muster@example.com',
                'g_phone'        => '0123456789',
            )
        );

        $json = json_decode( $regdata->generate_json(), true );

        $this->assertSame( array( 'projectNumber', 'participants' ), array_keys( $json ) );
        $this->assertCount( 1, $json['participants'] );

        $expected = array(
            'projectNumber' => 202212,
            'participants'  => array(
                array(
                    'lastname'      => 'Muster',
                    'firstname'     => 'Mareike',
                    'gender'        => 1,
                    'dateOfBirth'   => '2014-09-12',
                    'street'        => 'Hohenbuschei-Alle 1',
                    'postalCode'    => '44309',
                    'city'          => 'Dortmund',
                    'comment'       => 'Mein Kind ist laktoseintollerant',
                    'legalGuardian' => array(
                        'lastname'    => 'Muster',
                        'firstname'   => 'Erika',
                        'gender'      => 1,
                        'dateOfBirth' => '1980-09-13',
                        'email'       => 'erika.muster@example.com',
                        'phone'       => '0123456789',
                    ),
                    'custom'        => array(
                        'custom1'  => 'ja',
                        'custom8'  => 'Zustimmung',
                        'custom10' => 'Übernachtung in eigenem Zelt',
                        'custom14' => 'vegetarisch',
                    ),
                ),
            ),
        );

        $this->assertSame( self::canonicalize( $expected ), self::canonicalize( $json ) );
    }

    /**
     * Recursively sorts associative arrays by key so that the JSON key order
     * produced by the encoder does not matter. Numeric lists stay positional.
     *
     * @param mixed $value
     * @return mixed
     */
    private static function canonicalize( $value )
    {
        if ( is_array( $value ) ) {
            $result = array();
            foreach ( $value as $key => $entry ) {
                $result[ $key ] = self::canonicalize( $entry );
            }

            if ( array_keys( $result ) === range( 0, count( $result ) - 1 ) ) {
                return $result;
            }

            ksort( $result );
        }

        return $value;
    }
}