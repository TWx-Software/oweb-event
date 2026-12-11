# Local mock API

This development-only endpoint lets you exercise form submissions without
sending registrations to OPTIGEM. It retains authenticated, valid registration
payloads and simulated responses in a local JSON Lines inbox. The API key and
HTTP headers are never stored. This endpoint is not loaded by the plugin.

## Start the server

From the repository root:

```sh
php -S 127.0.0.1:8765 testing/mock-api/router.php
```

The fake API key is `mock-key` by default. To use another value:

```sh
OWEB_MOCK_API_KEY=my-local-key php -S 127.0.0.1:8765 testing/mock-api/router.php
```

Check that the server is running:

```sh
curl http://127.0.0.1:8765/health
```

## Configure a local plugin instance

On a local WordPress site, open **OPTIGEM Web Event** in the admin menu and set:

- **REST API URL:** `http://127.0.0.1:8765/api/registrations`
- **API Key:** `mock-key` (or the value of `OWEB_MOCK_API_KEY`)
- **Mandant / Client ID:** any non-empty value, such as `42`

Select the integration you want to exercise (for example, Elementor), then
submit a form using fake participant data. A successful request returns HTTP
200; the plugin will display its normal success message. The mock response
contains only the project number and participant count. The full registration
JSON is available in the local inbox:

- Readable inbox: <http://localhost:8765/inbox>
- JSON endpoint: <http://localhost:8765/api/inbox>

Each record shows its timestamp, scenario, response status, full registration
JSON, and mock response. With the Compose setup, records persist in a dedicated
Docker volume across restarts. Only valid requests with the expected mock API
key are captured. Use the **Clear inbox** button at the top of the page to
remove all captured records; it asks for confirmation and checks a session
CSRF token.

Use these URL query scenarios to exercise error handling:

| URL suffix | Mock response |
| --- | --- |
| *(none)* or `?scenario=success` | HTTP 200 success |
| `?scenario=bad_request` | HTTP 400 validation error |
| `?scenario=unauthorized` | HTTP 401 authorization error |
| `?scenario=server_error` | HTTP 503 server error |
| `?scenario=timeout` | Waits 32 seconds; the plugin request should time out at 30 seconds |

For example, set the REST API URL to
`http://127.0.0.1:8765/api/registrations?scenario=bad_request` to check that
Elementor displays a form error and does not run its configured actions.

The endpoint also rejects missing API keys, missing client IDs, invalid JSON,
invalid project numbers, and empty participant lists. Its routes are `/health`,
`/inbox`, `/api/inbox`, `/registrations`, and `/api/registrations`.

To clear only the mock inbox, preserving WordPress and the database:

```sh
cd testing/wordpress
docker compose exec mock-api sh -lc ': > /data/submissions.jsonl'
```

Use fake data only. If WordPress runs in a container or VM, `127.0.0.1` points
to that container or VM, not the host. Run the server on a reachable interface
and use the corresponding host/service name in the API URL. Inbox records
contain participant details: do not expose this mock endpoint to the public
internet.

Do not activate the legacy diagnostic plugin under
`testing/elementor/plugins/oweb-testing` alongside this integration. It logs
submitted form data and declares a callback name also used by the integration.
