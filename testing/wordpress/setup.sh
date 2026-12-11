#!/usr/bin/env sh
set -eu

cd "$(dirname "$0")"

PRO_ELEMENTS_VERSION="v4.4.0"
PRO_ELEMENTS_SHA256="add02513ffa8fc4cd4edcb798240cad71c4e32a3691c7389b645e453f5b233ff"
PRO_ELEMENTS_URL="https://github.com/proelements/proelements/releases/download/${PRO_ELEMENTS_VERSION}/pro-elements.zip"
PRO_ELEMENTS_ZIP=".downloads/pro-elements-${PRO_ELEMENTS_VERSION}.zip"

if [ ! -f .env ]; then
	if ! command -v openssl >/dev/null 2>&1; then
		echo "openssl is required to generate local test credentials." >&2
		exit 1
	fi

	cat > .env <<EOF
OWEB_DB_NAME=oweb_wordpress
OWEB_DB_USER=oweb
OWEB_DB_PASSWORD=$(openssl rand -hex 18)
OWEB_DB_ROOT_PASSWORD=$(openssl rand -hex 18)
OWEB_WP_ADMIN_USER=oweb-admin
OWEB_WP_ADMIN_PASSWORD=$(openssl rand -hex 18)
OWEB_WP_ADMIN_EMAIL=admin@example.test
OWEB_WP_URL=http://localhost:8082
OWEB_WP_PORT=8082
OWEB_HOST_BIND=127.0.0.1
EOF
	chmod 600 .env
fi

# shellcheck disable=SC1091
. ./.env

mkdir -p .downloads
if [ ! -f "${PRO_ELEMENTS_ZIP}" ] || ! printf '%s  %s\n' "${PRO_ELEMENTS_SHA256}" "${PRO_ELEMENTS_ZIP}" | sha256sum --check --status; then
	echo "Downloading and verifying PRO Elements ${PRO_ELEMENTS_VERSION}..."
	temporary_zip="${PRO_ELEMENTS_ZIP}.tmp"
	curl --fail --location --silent --show-error "${PRO_ELEMENTS_URL}" --output "${temporary_zip}"
	printf '%s  %s\n' "${PRO_ELEMENTS_SHA256}" "${temporary_zip}" | sha256sum --check
	mv "${temporary_zip}" "${PRO_ELEMENTS_ZIP}"
fi

wp() {
	docker compose run --rm wp-cli "$@"
}

echo "Starting the local WordPress, mock API, database, and Mailpit..."
docker compose up -d db wordpress mock-api mailpit

attempt=0
until curl --fail --silent "${OWEB_WP_URL}/wp-login.php" >/dev/null; do
	attempt=$((attempt + 1))
	if [ "$attempt" -ge 90 ]; then
		echo "WordPress did not become ready. Recent logs:" >&2
		docker compose logs --tail=80 wordpress db >&2
		exit 1
	fi
	sleep 1
done

if ! wp core is-installed --url="${OWEB_WP_URL}" >/dev/null 2>&1; then
	wp core install \
		--url="${OWEB_WP_URL}" \
		--title="OWEB Event local test" \
		--admin_user="${OWEB_WP_ADMIN_USER}" \
		--admin_password="${OWEB_WP_ADMIN_PASSWORD}" \
		--admin_email="${OWEB_WP_ADMIN_EMAIL}" \
		--skip-email
fi

if ! wp plugin is-installed elementor; then
	wp plugin install elementor
fi
if ! wp plugin is-active elementor; then
	wp plugin activate elementor >/dev/null
fi

if ! wp plugin is-installed pro-elements; then
	wp plugin install "/downloads/pro-elements-${PRO_ELEMENTS_VERSION}.zip" --activate
elif ! wp plugin is-active pro-elements; then
	wp plugin activate pro-elements >/dev/null
fi

if ! wp plugin is-installed oweb-event; then
	wp plugin activate oweb-event
elif ! wp plugin is-active oweb-event; then
	wp plugin activate oweb-event >/dev/null
fi

wp eval '
$settings = get_option( "optigem_web_event_settings", array() );
$settings["api_url"] = "http://mock-api:8765/api/registrations";
$settings["api_key"] = oweb_encrypt( "mock-key" );
$settings["integration_mode"] = "elementor";
$settings["optigem_client"] = "42";
$settings["shortcode_recaptcha_enabled"] = "0";
update_option( "optigem_web_event_settings", $settings );
'

wp eval-file /var/www/html/wp-content/plugins/oweb-event/testing/wordpress/create-test-form.php
wp eval-file /var/www/html/wp-content/plugins/oweb-event/testing/wordpress/create-test-shortcode.php

echo
echo "WordPress test site is ready:"
echo "  Site:     ${OWEB_WP_URL}"
echo "  Admin:    ${OWEB_WP_URL}/wp-admin"
echo "  User:     ${OWEB_WP_ADMIN_USER}"
echo "  Password: ${OWEB_WP_ADMIN_PASSWORD}"
echo "  Mailpit:  http://localhost:8025"
echo "  Mock API: http://localhost:8765/health"
echo
echo "PRO Elements ${PRO_ELEMENTS_VERSION} is installed for Elementor Forms testing."
