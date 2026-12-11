<?php

use PHPUnit\Framework\TestCase;

/**
 * @covers OWEB_Form_Store_File
 * @covers OWEB_Form_Definition
 */
class CsrfTest extends TestCase
{
    protected function setUp(): void
    {
        unset( $GLOBALS['oweb_csrf_store'] );

        if ( isset( $_SESSION ) ) {
            unset( $_SESSION['oweb_csrf_token'] );
        }
    }

    protected function tearDown(): void
    {
        unset( $GLOBALS['oweb_csrf_store'] );

        if ( isset( $_SESSION ) ) {
            unset( $_SESSION['oweb_csrf_token'] );
        }
    }

    public function test_token_is_stable_within_a_session(): void
    {
        $this->assertSame( oweb_csrf_token(), oweb_csrf_token() );
    }

    public function test_field_outputs_hidden_input_with_token(): void
    {
        $token = oweb_csrf_token();

        ob_start();
        oweb_csrf_field( 'oweb_form_action', '_wpnonce' );
        $html = ob_get_clean();

        $this->assertStringContainsString( 'name="_wpnonce"', $html );
        $this->assertStringContainsString( 'value="' . $token . '"', $html );
    }

    public function test_verify_accepts_valid_token(): void
    {
        $token = oweb_csrf_token();

        $this->assertTrue( oweb_csrf_verify( $token, 'oweb_form_action' ) );
    }

    public function test_verify_rejects_tampered_token(): void
    {
        oweb_csrf_token();

        $this->assertFalse( oweb_csrf_verify( str_repeat( '0', 32 ), 'oweb_form_action' ) );
    }

    public function test_verify_rejects_empty_token(): void
    {
        oweb_csrf_token();

        $this->assertFalse( oweb_csrf_verify( '', 'oweb_form_action' ) );
        $this->assertFalse( oweb_csrf_verify( null, 'oweb_form_action' ) );
    }

    public function test_verify_rejects_when_no_token_was_created(): void
    {
        $this->assertFalse( oweb_csrf_verify( 'anything', 'oweb_form_action' ) );
    }

    public function test_csrf_policy_uses_wp_nonces_only_for_logged_in_users(): void
    {
        $this->assertFalse( oweb_csrf_requires_verification( true, false ) );
        $this->assertTrue( oweb_csrf_requires_verification( true, true ) );
        $this->assertTrue( oweb_csrf_requires_verification( false, false ) );
        $this->assertTrue( oweb_csrf_requires_verification( false, true ) );
    }
}
