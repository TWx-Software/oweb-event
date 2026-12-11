<?php

use PHPUnit\Framework\TestCase;

/**
 * @covers OWEB_Transport
 */
class TransportTest extends TestCase
{
    protected function setUp(): void
    {
        OWEB_Transport::set_handler( null );
    }

    protected function tearDown(): void
    {
        OWEB_Transport::set_handler( null );
    }

    public function test_injected_handler_receives_arguments(): void
    {
        $received = null;

        OWEB_Transport::set_handler(
            function ( $method, $url, $headers, $data ) use ( &$received ) {
                $received = array( $method, $url, $headers, $data );

                return array( 'status' => 201, 'body' => 'created' );
            }
        );

        $response = OWEB_Transport::request(
            'POST',
            'https://api.example.test/x',
            array( 'Content-Type' => 'application/json' ),
            '{"a":1}'
        );

        $this->assertSame( array( 'status' => 201, 'body' => 'created' ), $response );
        $this->assertSame( 'POST', $received[0] );
        $this->assertSame( 'https://api.example.test/x', $received[1] );
        $this->assertSame( array( 'Content-Type' => 'application/json' ), $received[2] );
        $this->assertSame( '{"a":1}', $received[3] );
    }

    public function test_response_defaults_are_filled_in(): void
    {
        OWEB_Transport::set_handler(
            function () {
                return array( 'body' => 'only-body' );
            }
        );

        $this->assertEquals( array( 'status' => 0, 'body' => 'only-body' ), OWEB_Transport::request( 'GET', 'x', array(), null ) );
    }

    public function test_non_array_handler_response_is_normalized(): void
    {
        OWEB_Transport::set_handler(
            function () {
                return 'nope';
            }
        );

        $this->assertSame( array( 'status' => 0, 'body' => '' ), OWEB_Transport::request( 'GET', 'x', array(), null ) );
    }

    public function test_last_injected_handler_wins(): void
    {
        OWEB_Transport::set_handler(
            function () {
                return array( 'status' => 500, 'body' => 'first' );
            }
        );
        OWEB_Transport::set_handler(
            function () {
                return array( 'status' => 200, 'body' => 'second' );
            }
        );

        $this->assertSame( 200, OWEB_Transport::request( 'GET', 'x', array(), null )['status'] );
    }

    public function test_curl_default_returns_array_on_connection_failure(): void
    {
        if ( ! function_exists( 'curl_init' ) ) {
            $this->markTestSkipped( 'cURL not available.' );
        }

        $response = OWEB_Transport::request( 'GET', 'http://127.0.0.1:1/', array(), null );

        $this->assertIsArray( $response );
        $this->assertSame( 0, $response['status'] );
        $this->assertSame( '', $response['body'] );
        $this->assertArrayHasKey( 'error', $response );
    }
}