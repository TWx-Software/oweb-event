<?php
/**
 * Local-only OPTIGEM registration API simulator for feature testing.
 *
 * Run with PHP's built-in web server; this file is not loaded by the plugin.
 *
 * @package OWEB_Event
 */

// This is a standalone development endpoint, not a WordPress request handler.
// phpcs:disable WordPress.Security.NonceVerification.Missing, WordPress.Security.ValidatedSanitizedInput
// phpcs:disable WordPress.WP.AlternativeFunctions.json_encode_json_encode, WordPress.WP.AlternativeFunctions.parse_url_parse_url

/**
 * Send a JSON response and stop processing the request.
 *
 * @param int   $status HTTP status code.
 * @param array $payload Response object.
 */
function oweb_mock_api_respond( int $status, array $payload ): void {
	http_response_code( $status );
	header( 'Content-Type: application/json; charset=utf-8' );
	header( 'X-OWEB-Mock-API: 1' );
	echo json_encode( $payload, JSON_UNESCAPED_SLASHES );
	exit;
}

/**
 * Return all captured registrations, newest first.
 *
 * @return array
 */
function oweb_mock_api_read_records(): array {
	$path = oweb_mock_api_inbox_path();

	if ( ! is_readable( $path ) ) {
		return array();
	}

	// phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- Read local mock inbox storage.
	$contents = file_get_contents( $path );
	if ( false === $contents || '' === $contents ) {
		return array();
	}

	$records = array();
	foreach ( explode( "\n", $contents ) as $line ) {
		$record = json_decode( $line, true );
		if ( is_array( $record ) ) {
			$records[] = $record;
		}
	}

	return array_reverse( $records );
}

/**
 * Return the local inbox storage path.
 */
function oweb_mock_api_inbox_path(): string {
	$path = getenv( 'OWEB_MOCK_INBOX_FILE' );

	return false !== $path && '' !== $path
		? $path
		: sys_get_temp_dir() . '/oweb-mock-api-inbox.jsonl';
}

/**
 * Append a request/response record to local JSON Lines storage.
 *
 * API keys and request headers are intentionally never stored.
 *
 * @param array $record Registration record.
 * @return bool
 */
function oweb_mock_api_store_record( array $record ): bool {
	$path = oweb_mock_api_inbox_path();

	$directory = dirname( $path );
	// phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_mkdir -- Create the standalone mock data directory.
	if ( ! is_dir( $directory ) && ! mkdir( $directory, 0700, true ) && ! is_dir( $directory ) ) {
		return false;
	}

	$json = json_encode( $record, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE );
	if ( false === $json ) {
		return false;
	}

	// phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_file_put_contents -- This standalone local mock writes its private inbox volume.
	$written = file_put_contents( $path, $json . PHP_EOL, FILE_APPEND | LOCK_EX );

	return false !== $written;
}

/**
 * Clear only the local mock inbox records.
 */
function oweb_mock_api_clear_records(): bool {
	$path = oweb_mock_api_inbox_path();

	// phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_file_put_contents -- This standalone local mock clears its private inbox volume.
	return false !== file_put_contents( $path, '', LOCK_EX );
}

/**
 * Start the inbox browser session and return its CSRF token.
 */
function oweb_mock_api_inbox_csrf_token(): string {
	if ( PHP_SESSION_NONE === session_status() ) {
		session_name( 'oweb_mock_inbox' );
		session_start();
	}

	if ( empty( $_SESSION['csrf_token'] ) || ! is_string( $_SESSION['csrf_token'] ) ) {
		$_SESSION['csrf_token'] = bin2hex( random_bytes( 32 ) );
	}

	return $_SESSION['csrf_token'];
}

/**
 * Handle the local inbox clear form.
 */
function oweb_mock_api_clear_inbox(): void {
	$expected_token  = oweb_mock_api_inbox_csrf_token();
	$submitted_token = $_POST['csrf_token'] ?? '';

	if ( ! is_string( $submitted_token ) || ! hash_equals( $expected_token, $submitted_token ) ) {
		http_response_code( 403 );
		header( 'Content-Type: text/plain; charset=utf-8' );
		echo 'Invalid inbox-clear token.';
		exit;
	}

	if ( ! oweb_mock_api_clear_records() ) {
		http_response_code( 500 );
		header( 'Content-Type: text/plain; charset=utf-8' );
		echo 'Could not clear the mock inbox.';
		exit;
	}

	$_SESSION['csrf_token'] = bin2hex( random_bytes( 32 ) );
	header( 'Location: /inbox', true, 303 );
	exit;
}

/**
 * Render a local-only HTML inbox with readable registration and response JSON.
 */
function oweb_mock_api_render_inbox(): void {
	$records    = oweb_mock_api_read_records();
	$csrf_token = oweb_mock_api_inbox_csrf_token();
	header( 'Content-Type: text/html; charset=utf-8' );
	header( 'X-Content-Type-Options: nosniff' );
	header( 'X-Robots-Tag: noindex, nofollow' );
	header( 'Cache-Control: no-store, private' );

	echo '<!doctype html><html lang="en"><head><meta charset="utf-8">';
	echo '<meta name="viewport" content="width=device-width, initial-scale=1">';
	echo '<title>OWEB Mock API Inbox</title>';
	echo '<style>
		:root{color-scheme:light;--ink:#202733;--muted:#687386;--line:#d9e0e8;--paper:#f3f6fa;--card:#fff;--blue:#2156a5;--green:#147a48;--red:#b42318}
		*{box-sizing:border-box}body{margin:0;background:var(--paper);color:var(--ink);font:15px/1.5 system-ui,-apple-system,BlinkMacSystemFont,"Segoe UI",sans-serif}
		main{max-width:1080px;margin:40px auto;padding:0 22px}.top{display:flex;justify-content:space-between;align-items:end;gap:20px;margin-bottom:26px}
		h1{font-size:30px;line-height:1.15;margin:0}.sub{color:var(--muted);margin:8px 0 0}.count{white-space:nowrap;background:#e5edf8;color:var(--blue);border-radius:999px;padding:7px 13px;font-weight:650}
		.tools{display:flex;align-items:center;gap:10px}.clear{border:1px solid #c8352c;border-radius:7px;padding:7px 11px;background:#fff;color:#a5221b;font-weight:650;cursor:pointer}.clear:hover{background:#fff2f0}
		.record{background:var(--card);border:1px solid var(--line);border-radius:12px;margin:16px 0;padding:18px 20px;box-shadow:0 3px 12px #2030400b}
		.meta{display:flex;flex-wrap:wrap;align-items:center;gap:10px;color:var(--muted);font-size:13px}.id{font-family:ui-monospace,monospace;color:var(--ink)}.badge{border-radius:999px;padding:3px 9px;font-weight:700;background:#e7f5ed;color:var(--green)}.badge.bad{background:#fff0ee;color:var(--red)}
		.grid{display:grid;grid-template-columns:1fr 1fr;gap:14px;margin-top:16px}details{min-width:0;border:1px solid var(--line);border-radius:8px;overflow:hidden}summary{cursor:pointer;padding:10px 13px;background:#f8fafc;font-weight:650}
		pre{margin:0;padding:14px;overflow:auto;background:#fff;font:13px/1.5 ui-monospace,SFMono-Regular,Consolas,monospace;white-space:pre-wrap;overflow-wrap:anywhere}
		.empty{padding:30px;border:1px dashed #b8c4d3;border-radius:12px;background:#fff;color:var(--muted);text-align:center}
		@media(max-width:700px){main{margin:24px auto;padding:0 14px}.top{align-items:start;flex-direction:column}.grid{grid-template-columns:1fr}h1{font-size:25px}}
	</style></head><body><main>';
	echo '<header class="top"><div><h1>OWEB Mock API Inbox</h1>';
	echo '<p class="sub">Local test registrations only. API keys and request headers are never captured.</p></div>';
	echo '<div class="tools"><span class="count">' . count( $records ) . ' record(s)</span>';
	echo '<form method="post" action="/inbox/clear" onsubmit="return confirm(&quot;Clear all captured mock registrations?&quot;);">';
	echo '<input type="hidden" name="csrf_token" value="' . htmlspecialchars( $csrf_token, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8' ) . '">'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped with htmlspecialchars.
	echo '<button class="clear" type="submit">Clear inbox</button></form></div></header>';

	if ( empty( $records ) ) {
		echo '<section class="empty">No registrations captured yet. Submit a test form to this mock API.</section>';
	} else {
		foreach ( $records as $record ) {
			$request_json  = json_encode(
				$record['request'] ?? array(),
				JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE
			);
			$response_json = json_encode(
				$record['response'] ?? array(),
				JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE
			);
			$status        = (int) ( $record['response']['status'] ?? 0 );
			$badge_class   = 200 === $status ? 'badge' : 'badge bad';

			echo '<article class="record"><div class="meta">';
			echo '<span class="id">#' . htmlspecialchars( (string) ( $record['id'] ?? '' ), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8' ) . '</span>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped with htmlspecialchars.
			echo '<span>' . htmlspecialchars( (string) ( $record['received_at'] ?? '' ), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8' ) . '</span>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped with htmlspecialchars.
			echo '<span>Project ' . (int) ( $record['request']['projectNumber'] ?? 0 ) . '</span>';
			echo '<span>' . count( $record['request']['participants'] ?? array() ) . ' participant(s)</span>';
			echo '<span class="' . $badge_class . '">HTTP ' . $status . ' · ' . htmlspecialchars( (string) ( $record['scenario'] ?? 'success' ), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8' ) . '</span>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Values are escaped or fixed enums.
			echo '</div><div class="grid">';
			echo '<details open><summary>Registration JSON</summary><pre>' . htmlspecialchars( (string) $request_json, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8' ) . '</pre></details>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- JSON is HTML-escaped.
			echo '<details><summary>Mock response</summary><pre>' . htmlspecialchars( (string) $response_json, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8' ) . '</pre></details>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- JSON is HTML-escaped.
			echo '</div></article>';
		}
	}

	echo '</main></body></html>';
	exit;
}

$request_uri    = $_SERVER['REQUEST_URI'] ?? '/';
$request_path   = parse_url( $request_uri, PHP_URL_PATH );
$request_method = strtoupper( $_SERVER['REQUEST_METHOD'] ?? 'GET' );
$query          = array();
parse_str( (string) parse_url( $request_uri, PHP_URL_QUERY ), $query );

if ( '/inbox/clear' === $request_path ) {
	if ( 'POST' !== $request_method ) {
		header( 'Allow: POST' );
		http_response_code( 405 );
		header( 'Content-Type: text/plain; charset=utf-8' );
		echo 'Use POST to clear the mock inbox.';
		exit;
	}

	oweb_mock_api_clear_inbox();
}

if ( '/inbox' === $request_path && 'GET' === $request_method ) {
	oweb_mock_api_render_inbox();
}

if ( '/api/inbox' === $request_path && 'GET' === $request_method ) {
	$records = oweb_mock_api_read_records();
	oweb_mock_api_respond(
		200,
		array(
			'count'   => count( $records ),
			'records' => $records,
		)
	);
}

if ( '/health' === $request_path && 'GET' === $request_method ) {
	oweb_mock_api_respond(
		200,
		array(
			'status' => 'ok',
			'mode'   => 'mock',
		)
	);
}

if ( ! in_array( $request_path, array( '/api/registrations', '/registrations' ), true ) ) {
	oweb_mock_api_respond( 404, array( 'message' => 'Mock endpoint not found.' ) );
}

if ( 'POST' !== $request_method ) {
	header( 'Allow: POST' );
	oweb_mock_api_respond( 405, array( 'message' => 'Use POST for registrations.' ) );
}

$expected_api_key = getenv( 'OWEB_MOCK_API_KEY' );
if ( false === $expected_api_key || '' === $expected_api_key ) {
	$expected_api_key = 'mock-key';
}

$provided_api_key = $_SERVER['HTTP_X_API_KEY'] ?? '';
if ( ! is_string( $provided_api_key ) || ! hash_equals( $expected_api_key, $provided_api_key ) ) {
	oweb_mock_api_respond( 401, array( 'message' => 'Mock API key is invalid.' ) );
}

$client_id = $_SERVER['HTTP_X_OPTIGEM_CLIENT'] ?? '';
if ( ! is_string( $client_id ) || '' === trim( $client_id ) ) {
	oweb_mock_api_respond( 400, array( 'message' => 'The x-optigem-client header is required.' ) );
}

$request_body = file_get_contents( 'php://input' );
$registration = json_decode( false === $request_body ? '' : $request_body, true );
if ( ! is_array( $registration ) ) {
	oweb_mock_api_respond( 400, array( 'message' => 'Request body must be a JSON object.' ) );
}

$project_number = $registration['projectNumber'] ?? null;
$participants   = $registration['participants'] ?? null;
if (
	! is_numeric( $project_number )
	|| (int) $project_number < 1
	|| ! is_array( $participants )
	|| empty( $participants )
) {
	oweb_mock_api_respond(
		422,
		array( 'message' => 'A positive projectNumber and at least one participant are required.' )
	);
}

$scenario = $query['scenario'] ?? 'success';
if ( ! is_string( $scenario ) ) {
	$scenario = 'success';
}

$response_status  = 200;
$response_payload = array(
	'message'          => 'Mock registration accepted.',
	'reference'        => 'mock-registration',
	'projectNumber'    => (int) $project_number,
	'participantCount' => count( $participants ),
);
$timeout          = false;

switch ( $scenario ) {
	case 'bad_request':
		$response_status  = 400;
		$response_payload = array( 'message' => 'Forced mock validation error.' );
		break;
	case 'unauthorized':
		$response_status  = 401;
		$response_payload = array( 'message' => 'Forced mock authorization error.' );
		break;
	case 'server_error':
		$response_status  = 503;
		$response_payload = array( 'message' => 'Forced mock server error.' );
		break;
	case 'timeout':
		$response_status  = 504;
		$response_payload = array( 'message' => 'Forced mock timeout.' );
		$timeout          = true;
		break;
	case 'success':
	default:
		break;
}

$record = array(
	'id'          => bin2hex( random_bytes( 8 ) ),
	'received_at' => gmdate( DATE_ATOM ),
	'client_id'   => trim( $client_id ),
	'scenario'    => $scenario,
	'request'     => $registration,
	'response'    => array(
		'status' => $response_status,
		'body'   => $response_payload,
	),
);

if ( ! oweb_mock_api_store_record( $record ) ) {
	oweb_mock_api_respond( 500, array( 'message' => 'Mock inbox storage failed.' ) );
}

if ( $timeout ) {
	// The plugin HTTP client times out after 30 seconds.
	sleep( 32 );
}

oweb_mock_api_respond( $response_status, $response_payload );
