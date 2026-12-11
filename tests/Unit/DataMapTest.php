<?php

use PHPUnit\Framework\TestCase;

/**
 * @covers OWEB_Person
 * @covers OWEB_Participant
 */
class DataMapTest extends TestCase
{
    public function test_person_fields_map_to_api_names(): void
    {
        $this->assertSame( 'firstname', OWEB_Participant::get_datafield( 'firstname' ) );
        $this->assertSame( 'lastname', OWEB_Participant::get_datafield( 'lastname' ) );
        $this->assertSame( 'dateOfBirth', OWEB_Participant::get_datafield( 'dateofbirth' ) );
        $this->assertSame( 'emailPrivate', OWEB_Participant::get_datafield( 'emailprivate' ) );
        $this->assertSame( 'postalCode', OWEB_Participant::get_datafield( 'postalcode' ) );
        $this->assertSame( 'maritalStatus', OWEB_Participant::get_datafield( 'maritalstatus' ) );
    }

    public function test_participant_fields_map_to_api_names(): void
    {
        $this->assertSame( 'custom1', OWEB_Participant::get_datafield( 'custom1' ) );
        $this->assertSame( 'custom14', OWEB_Participant::get_datafield( 'custom14' ) );
        $this->assertSame( 'pricecategory', OWEB_Participant::get_datafield( 'pricecategory' ) );
        $this->assertSame( 'legalGuardian', OWEB_Participant::get_datafield( 'legalguardian' ) );
        $this->assertSame( 'referenceId', OWEB_Participant::get_datafield( 'referenceid' ) );
    }

    public function test_lookup_is_case_insensitive(): void
    {
        $this->assertTrue( OWEB_Participant::has_attr( 'FirstName' ) );
        $this->assertTrue( OWEB_Participant::has_attr( 'LASTNAME' ) );
        $this->assertSame( 'emailBusiness', OWEB_Participant::get_datafield( 'EmailBusiness' ) );
    }

    public function test_unknown_fields_return_null(): void
    {
        $this->assertFalse( OWEB_Participant::has_attr( 'doesnotexist' ) );
        $this->assertNull( OWEB_Participant::get_datafield( 'doesnotexist' ) );
    }

    public function test_item_metadata(): void
    {
        $item = OWEB_Participant::get_item( 'firstname' );

        $this->assertIsArray( $item );
        $this->assertSame( 'firstname', $item[0] );
        $this->assertSame( 'text', $item[2] );
        $this->assertSame( 50, $item[3] );

        $this->assertNull( OWEB_Participant::get_item( 'nope' ) );
    }
}