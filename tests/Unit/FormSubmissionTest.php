<?php

use PHPUnit\Framework\TestCase;

/**
 * @covers OWEB_Api_Handler_Generic
 * @covers OWEB_Api_Handler_WP
 */
class FormSubmissionTest extends TestCase
{
    protected function setUp(): void
    {
        $GLOBALS['oweb_success_msg'] = null;
        $GLOBALS['oweb_error_msg']   = null;
        unset( $GLOBALS['oweb_form_postback'] );
        $GLOBALS['oweb_csrf_store']  = array();
        OWEB_Transport::set_handler( null );
        $_POST = array();
        unset( $GLOBALS['oweb_form_postback'] );
    }

    protected function tearDown(): void
    {
        OWEB_Transport::set_handler( null );
        $_POST = array();
    }

    private function postData(): array
    {
        return array(
            'oweb-reg-form' => 'oweb-reg-form',
            'project_number' => 50,
            'firstname'      => 'Max',
            'lastname'       => 'Muster',
        );
    }

    public function test_dryrun_skips_transmission(): void
    {
        OWEB_Transport::set_handler(
            function () {
                $this->fail( 'dryrun must not send a request.' );
            }
        );

        $result = oweb_form_submit( $this->postData(), array( 'oweb_shortcode', 'oweb_dryrun' ) );

        $this->assertNull( $result );
    }

    public function test_standalone_submit_success_via_transport(): void
    {
        $sent = null;

        OWEB_Transport::set_handler(
            function ( $method, $url, $headers, $data ) use ( &$sent ) {
                $sent = array( $method, $url, $headers, $data );

                return array( 'status' => 200, 'body' => '{"message":"ok"}' );
            }
        );

        $result = oweb_form_submit( $this->postData(), array( 'oweb_shortcode' ) );

        $this->assertSame( 0, $result );
        $this->assertStringContainsString( 'erfolgreich eingereicht', $GLOBALS['oweb_success_msg'] );

        $this->assertSame( 'POST', $sent[0] );
        $this->assertSame( OWEB_PLUGIN_API_URL, $sent[1] );
        $this->assertContains( 'x-api-key: test-key', $sent[2] );

        $payload = json_decode( $sent[3], true );
        $this->assertSame( 50, $payload['projectNumber'] );
        $this->assertSame( 'Max', $payload['participants'][0]['firstname'] );
    }

    public function test_standalone_submit_http_error(): void
    {
        OWEB_Transport::set_handler(
            function () {
                return array( 'status' => 400, 'body' => '{"message":"bad request"}' );
            }
        );

        $result = oweb_form_submit( $this->postData(), array( 'oweb_shortcode' ) );

        $this->assertSame( -1, $result );
        $this->assertStringContainsString( '400', $GLOBALS['oweb_error_msg'] );
        $this->assertStringContainsString( 'bad request', $GLOBALS['oweb_error_msg'] );
    }

    public function test_standalone_submit_transport_error(): void
    {
        OWEB_Transport::set_handler(
            function () {
                return array( 'status' => 0, 'body' => '', 'error' => 'boom' );
            }
        );

        $result = oweb_form_submit( $this->postData(), array( 'oweb_shortcode' ) );

        $this->assertSame( -1, $result );
        $this->assertStringContainsString( 'fehlgeschlagen', $GLOBALS['oweb_error_msg'] );
    }

    public function test_handle_form_submission_rejects_missing_nonce(): void
    {
        $_POST = $this->postData();

        oweb_handle_form_submission();

        $this->assertStringContainsString( 'CSRF', $GLOBALS['oweb_error_msg'] );
        $this->assertNull( $GLOBALS['oweb_success_msg'] );
        $this->assertSame( 50, $GLOBALS['oweb_form_postback']['values']['project_number'] );
        $this->assertArrayNotHasKey( 'oweb-reg-form', $GLOBALS['oweb_form_postback']['values'] );
    }

    public function test_failed_submission_preserves_form_values_without_credentials(): void
    {
        OWEB_Transport::set_handler(
            function () {
                return array( 'status' => 400, 'body' => '{"message":"bad request"}' );
            }
        );

        $_POST = $this->postData() + array(
            'custom6'   => '<b>participant note</b>',
            'x_api_key' => 'never-repopulate-this',
            '_wpnonce'  => oweb_csrf_token(),
        );

        $_POST['oweb_form_id'] = 'test-shortcode-form';
        oweb_handle_form_submission();

        $this->assertSame( 'test-shortcode-form', $GLOBALS['oweb_form_postback']['form_id'] );
        $this->assertSame( 'Max', $GLOBALS['oweb_form_postback']['values']['firstname'] );
        $this->assertSame( '<b>participant note</b>', $GLOBALS['oweb_form_postback']['values']['custom6'] );
        $this->assertArrayNotHasKey( 'x_api_key', $GLOBALS['oweb_form_postback']['values'] );
        $this->assertArrayNotHasKey( '_wpnonce', $GLOBALS['oweb_form_postback']['values'] );
    }

    public function test_handle_form_submission_accepts_valid_nonce(): void
    {
        $token = oweb_csrf_token();
        $sent  = false;

        OWEB_Transport::set_handler(
            function () use ( &$sent ) {
                $sent = true;

                return array( 'status' => 200, 'body' => '{"message":"ok"}' );
            }
        );

        $_POST = $this->postData() + array( '_wpnonce' => $token );

        oweb_handle_form_submission();

        $this->assertTrue( $sent );
        $this->assertNull( $GLOBALS['oweb_error_msg'] );
    }

    public function test_handle_form_submission_ignores_requests_without_form_field(): void
    {
        $_POST = array( 'some_other' => 'field' );

        oweb_handle_form_submission();

        $this->assertNull( $GLOBALS['oweb_error_msg'] );
    }
}
