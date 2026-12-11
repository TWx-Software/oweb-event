#!/usr/bin/env python3
"""Submit fake data through the live WordPress [oweb-form] test page."""

from __future__ import annotations

import http.cookiejar
import os
import re
import sys
import urllib.error
import urllib.parse
import urllib.request


SITE_URL = os.environ.get("OWEB_WP_URL", "http://localhost:8082").rstrip("/")
PAGE_URL = f"{SITE_URL}/oweb-shortcode-api-test/"
SUCCESS_MESSAGE = "Das Anmeldeformular wurde erfolgreich eingereicht!"


def main() -> int:
    cookies = http.cookiejar.CookieJar()
    client = urllib.request.build_opener(urllib.request.HTTPCookieProcessor(cookies))

    try:
        with client.open(PAGE_URL, timeout=10) as response:
            page = response.read().decode("utf-8", errors="replace")
    except (urllib.error.URLError, TimeoutError) as error:
        print(f"Could not load shortcode test page: {error}", file=sys.stderr)
        return 1

    if 'name="oweb-reg-form"' not in page:
        print("The shortcode page did not render its form.", file=sys.stderr)
        return 1

    form_id_match = re.search(r'data-oweb-form-id="([^"]+)"', page)
    if not form_id_match:
        print("The shortcode page did not render its form instance ID.", file=sys.stderr)
        return 1

    fields = {
        "oweb-reg-form": "oweb-reg-form",
        "oweb_form_id": form_id_match.group(1),
        "oweb_recaptcha_token": "",
        "project_number": "123",
        "participant": "",
        "firstname": "Shortcode",
        "lastname": "SmokeTest",
        "emailPrivate": "shortcode-smoke@example.test",
        "custom6": "local-shortcode-smoke-test",
    }
    # WordPress nonces protect authenticated form submissions. Public guest
    # forms intentionally omit them because core's default guest nonce is
    # shared and breaks with full-page caching.
    nonce_match = re.search(r'name="_wpnonce"\s+value="([^"]+)"', page)
    if nonce_match:
        fields["_wpnonce"] = nonce_match.group(1)
    request = urllib.request.Request(
        PAGE_URL,
        data=urllib.parse.urlencode(fields).encode(),
        headers={"Content-Type": "application/x-www-form-urlencoded"},
        method="POST",
    )

    try:
        with client.open(request, timeout=40) as response:
            body = response.read().decode("utf-8", errors="replace")
            status = response.status
    except urllib.error.HTTPError as error:
        body = error.read().decode("utf-8", errors="replace")
        status = error.code
    except (urllib.error.URLError, TimeoutError) as error:
        print(f"Shortcode submission transport failed: {error}", file=sys.stderr)
        return 1

    if status == 200 and SUCCESS_MESSAGE in body:
        print("Shortcode end-to-end submission passed (mock API accepted registration).")
        return 0

    if "Bei der Einreichung des Formulars ist ein Fehler aufgetreten" in body:
        print("Shortcode rendered, but the mock API rejected the submission.", file=sys.stderr)
    else:
        print(f"Shortcode submission did not succeed (HTTP {status}).", file=sys.stderr)
    return 1


if __name__ == "__main__":
    raise SystemExit(main())
