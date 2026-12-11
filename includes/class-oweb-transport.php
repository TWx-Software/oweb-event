<?php
/**
 * Minimal HTTP transport shared by the WP and standalone API handlers.
 *
 * @package OWEB_Event
 */

/**
 * Shared HTTP transport with an injectable request handler.
 *
 * A handler can be injected for tests (and to swap implementations). Without
 * an injected handler the transport prefers the WordPress HTTP API in a WP
 * context, then cURL, then a plain stream wrapper as a final fallback.
 *
 * Every method returns a response array:
 *     array{ status: int, body: string, error?: string }
 * A status of 0 signals a transport level failure (unlike an HTTP status
 * code, which starts at 100).
 */
class OWEB_Transport {

	/**
	 * Injected request handler.
	 *
	 * Signature: fn( string $method, string $url, array $headers, ?string $data ): array
	 *
	 * @var callable|null
	 */
	private static $handler = null;

	/**
	 * Replaces (or clears) the transport handler.
	 *
	 * @param callable|null $handler Request handler or null to reset.
	 */
	public static function set_handler( $handler ): void {
		self::$handler = $handler;
	}

	/**
	 * Sends an HTTP request and returns status + body.
	 *
	 * @param string      $method  HTTP method (GET, POST, PUT, ...).
	 * @param string      $url     Target URL.
	 * @param array       $headers Headers as assoc array or a flat list.
	 * @param string|null $data Request body, null when there is none.
	 * @return array{status:int, body:string, error?:string}
	 */
	public static function request( string $method, string $url, array $headers, $data ): array {
		if ( self::$handler ) {
			$response = call_user_func( self::$handler, $method, $url, $headers, $data );

			if ( ! is_array( $response ) ) {
				return array(
					'status' => 0,
					'body'   => '',
				);
			}

			return $response + array(
				'status' => 0,
				'body'   => '',
			);
		}

		if ( OWEB_WP_CONTEXT && function_exists( 'wp_remote_post' ) ) {
			return self::request_wp( $method, $url, $headers, $data );
		}

		if ( function_exists( 'curl_init' ) ) {
			return self::request_curl( $method, $url, $headers, $data );
		}

		return self::request_streams( $method, $url, $headers, $data );
	}

	/**
	 * Request through the WordPress HTTP API.
	 *
	 * @param string      $method HTTP method.
	 * @param string      $url    Target URL.
	 * @param array       $headers Request headers.
	 * @param string|null $data Request body.
	 * @return array{status:int, body:string, error?:string}
	 */
	private static function request_wp( string $method, string $url, array $headers, $data ): array {
		$response = wp_remote_request(
			$url,
			array(
				'method'  => $method,
				'timeout' => 30,
				'headers' => $headers,
				'body'    => (string) $data,
			)
		);

		if ( is_wp_error( $response ) ) {
			return array(
				'status' => 0,
				'body'   => '',
				'error'  => $response->get_error_message(),
			);
		}

		return array(
			'status' => (int) wp_remote_retrieve_response_code( $response ),
			'body'   => (string) wp_remote_retrieve_body( $response ),
		);
	}

	/**
	 * Request through cURL.
	 *
	 * cURL and the stream fallback are intentional: this class must work
	 * outside of WordPress where the WP HTTP API does not exist.
	 *
	 * @param string      $method HTTP method.
	 * @param string      $url    Target URL.
	 * @param array       $headers Request headers.
	 * @param string|null $data Request body.
	 * @return array{status:int, body:string, error?:string}
	 *
	 * phpcs:disable WordPress.WP.AlternativeFunctions, WordPress.PHP.NoSilencedErrors
	 */
	private static function request_curl( string $method, string $url, array $headers, $data ): array {
		$curl         = curl_init();
		$http_headers = array();

		foreach ( $headers as $key => $value ) {
			$http_headers[] = is_int( $key ) ? (string) $value : $key . ': ' . $value;
		}

		curl_setopt( $curl, CURLOPT_URL, $url );
		curl_setopt( $curl, CURLOPT_HTTPHEADER, $http_headers );
		curl_setopt( $curl, CURLOPT_RETURNTRANSFER, true );
		curl_setopt( $curl, CURLOPT_TIMEOUT, 30 );

		switch ( strtoupper( $method ) ) {
			case 'POST':
				curl_setopt( $curl, CURLOPT_POST, true );
				if ( null !== $data ) {
					curl_setopt( $curl, CURLOPT_POSTFIELDS, $data );
				}
				break;
			case 'PUT':
				curl_setopt( $curl, CURLOPT_CUSTOMREQUEST, 'PUT' );
				if ( null !== $data ) {
					curl_setopt( $curl, CURLOPT_POSTFIELDS, $data );
				}
				break;
			default:
				if ( null !== $data ) {
					$query = is_array( $data ) ? http_build_query( $data ) : (string) $data;
					$url   = $url . ( str_contains( $url, '?' ) ? '&' : '?' ) . $query;
					curl_setopt( $curl, CURLOPT_URL, $url );
				}
		}

		$body = curl_exec( $curl );

		if ( curl_errno( $curl ) ) {
			$error = curl_error( $curl );

			return array(
				'status' => 0,
				'body'   => '',
				'error'  => $error,
			);
		}

		$status = (int) curl_getinfo( $curl, CURLINFO_HTTP_CODE );

		return array(
			'status' => $status,
			'body'   => (string) $body,
		);
	}

	/**
	 * Request through the PHP stream wrapper (final fallback).
	 *
	 * See request_curl(): stream usage is intentional outside WordPress.
	 *
	 * @param string      $method HTTP method.
	 * @param string      $url    Target URL.
	 * @param array       $headers Request headers.
	 * @param string|null $data Request body.
	 * @return array{status:int, body:string, error?:string}
	 *
	 * phpcs:disable WordPress.WP.AlternativeFunctions, WordPress.PHP.NoSilencedErrors
	 */
	private static function request_streams( string $method, string $url, array $headers, $data ): array {
		$lines = array();

		foreach ( $headers as $key => $value ) {
			$lines[] = is_int( $key ) ? (string) $value : $key . ': ' . $value;
		}

		$context = stream_context_create(
			array(
				'http' => array(
					'method'        => strtoupper( $method ),
					'header'        => implode( "\r\n", $lines ),
					'content'       => (string) $data,
					'ignore_errors' => true,
					'timeout'       => 30,
				),
			)
		);

		$body = @file_get_contents( $url, false, $context );

		if ( false === $body ) {
			return array(
				'status' => 0,
				'body'   => '',
				'error'  => 'Stream request failed',
			);
		}

		$status = 0;

		$headers = function_exists( 'http_get_last_response_headers' )
			? http_get_last_response_headers()
			: ( $http_response_header ?? array() );

		if ( isset( $headers[0] ) && preg_match( '#HTTP/\S+\s+(\d+)#', $headers[0], $matches ) ) {
			$status = (int) $matches[1];
		}

		return array(
			'status' => $status,
			'body'   => (string) $body,
		);
	}
}
