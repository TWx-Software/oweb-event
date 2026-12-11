# Real WordPress feature-test environment

This disposable Docker Compose stack runs WordPress on PHP 8.3, MariaDB, the
local mock API, and Mailpit. The repository checkout is mounted read-only as
the `oweb-event` plugin, so code edits on the host are reflected immediately.
It is separate from the PHPUnit stubs and does not use OPTIGEM credentials.

## Requirements

- Docker Engine and Docker Compose
- `curl` and `openssl` on the host
- `sha256sum` on the host
- Internet access to download the WordPress and Elementor Free images/plugins
- The pinned PRO Elements release is downloaded and SHA-256 verified by setup

## Start and log in

From the repository root:

```sh
./testing/wordpress/setup.sh
```

The first run creates `testing/wordpress/.env` with random local database and
WordPress admin passwords, starts the containers, installs WordPress and
Elementor Free and PRO Elements, activates this plugin, and configures its API
integration to use the mock service. The credentials are printed at the end
and saved in the ignored `.env` file.

Setup also creates a published, single-participant test page at
<http://localhost:8082/oweb-elementor-api-test/>.
It also creates a legacy shortcode test page at
<http://localhost:8082/oweb-shortcode-api-test/>.

Run a browser-style end-to-end shortcode submission from the host with:

```sh
python3 testing/wordpress/smoke-test-shortcode.py
```

It fetches the rendered form, includes a nonce if one is rendered for an
authenticated user, submits fake participant details through WordPress, and
checks the mock API success message. It does not use real OPTIGEM credentials
or participant data.

Open:

- WordPress: <http://localhost:8082>
- WordPress admin: <http://localhost:8082/wp-admin>
- Mailpit inbox: <http://localhost:8025>
- Mock API health check: <http://localhost:8765/health>
- Captured mock registrations: <http://localhost:8765/inbox>

The setup script selects Elementor mode and configures the API URL inside
Docker as `http://mock-api:8765/api/registrations` with the fake key `mock-key`
and client ID `42`.

## Elementor Forms

The setup installs the community-maintained **PRO Elements** plugin, which
provides the Elementor Pro-style Form widget. It pins release `v4.4.0` and
checks the release ZIP against its published SHA-256 before installation.
This is an unofficial GPLv3 project, not an Elementor product; it has no
Elementor support or warranty. The pin can be changed in `setup.sh` if you
need to match another version used on your target site.

The setup page contains a legacy Elementor Form widget so it exercises the
plugin's `elementor_pro/forms/validation` integration. It contains these IDs:

- Hidden: `project_number`, value `123`
- Text, required: `firstname`
- Text, required: `lastname`
- Email: `emailprivate`

Its **Email** action is routed to Mailpit. Submit fake participant data; the
registration goes to the mock API and the email is captured locally, never
sent externally. Test a form without the `project_number` field too; it should
not produce a mock API request.

Mail sent by WordPress is captured by Mailpit and never delivered externally.
Use fake participant information during testing.

## Exercise API outcomes

Change the API URL under **OPTIGEM Web Event** in wp-admin to test the mock
scenarios, then restore the default URL afterwards:

| API URL | Mock behavior |
| --- | --- |
| `http://mock-api:8765/api/registrations` | HTTP 200 success |
| `http://mock-api:8765/api/registrations?scenario=bad_request` | HTTP 400 |
| `http://mock-api:8765/api/registrations?scenario=unauthorized` | HTTP 401 |
| `http://mock-api:8765/api/registrations?scenario=server_error` | HTTP 503 |
| `http://mock-api:8765/api/registrations?scenario=timeout` | Waits 32 seconds; the plugin request times out at 30 seconds |

Check successful emails and failed-submission behavior in Mailpit. Also verify
that ordinary Elementor contact/newsletter forms do not produce mock API
requests.

## Useful commands

```sh
cd testing/wordpress
docker compose ps
docker compose logs -f wordpress mock-api mailpit
docker compose down                 # stop containers, retain WordPress/database data
docker compose down -v              # delete this disposable site's data
```

The site binds to `127.0.0.1` by default. To bind it to another host interface,
edit the ignored `.env` and set `OWEB_HOST_BIND` accordingly. Do not expose this
test site or its unauthenticated mock/mail services to the public internet.
