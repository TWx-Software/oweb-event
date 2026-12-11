<?php

/**
 * Polyfills for a handful of WordPress functions so the shared code paths
 * (templates, submission handling) also run in a standalone deployment.
 *
 * Each polyfill only registers when the real WordPress function is missing.
 */

if ( ! function_exists( '__' ) ) {
    function __( $text, $domain = null ) {
        return $text;
    }
}

if ( ! function_exists( 'esc_html' ) ) {
    function esc_html( $text ) {
        return htmlspecialchars( (string) $text, ENT_QUOTES, 'UTF-8' );
    }
}

if ( ! function_exists( 'esc_attr' ) ) {
    function esc_attr( $text ) {
        return htmlspecialchars( (string) $text, ENT_QUOTES, 'UTF-8' );
    }
}

if ( ! function_exists( 'sanitize_text_field' ) ) {
    function sanitize_text_field( $text ) {
        return trim( strip_tags( (string) $text ) );
    }
}

/**
 * Returns the URL to a plugin file.
 *
 * @param string $path File path relative to the plugin root directory.
 * @return string URL.
 */
function oweb_plugin_url($path = '')
{
    $url = plugins_url($path, OWEB_PLUGIN);

    if (
        is_ssl()
        && 'http:' == substr($url, 0, 5)
    ) {
        $url = 'https:' . substr($url, 5);
    }

    return $url;
}

/**
 * Returns the full git hash of the commit the plugin was loaded from.
 *
 * Reads the repository metadata directly from the .git directory so it works
 * without shell access. Returns an empty string when no repository is present
 * (e.g. a packaged release or a download without history).
 *
 * @return string Full 40 character commit hash, or an empty string.
 */
function oweb_git_head(): string {
	static $hash = null;

	if ( null === $hash ) {
		$hash = '';

		$head_file = OWEB_PLUGIN_DIR . '/.git/HEAD';
		if ( ! is_file( $head_file ) ) {
			return $hash;
		}

		$head = trim( (string) file_get_contents( $head_file ) );

		if ( str_starts_with( $head, 'ref: ' ) ) {
			$ref_file = OWEB_PLUGIN_DIR . '/.git/' . substr( $head, 5 );
			$value    = is_file( $ref_file ) ? file_get_contents( $ref_file ) : false;

			if ( false === $value && is_file( OWEB_PLUGIN_DIR . '/.git/packed-refs' ) ) {
				$packed = file_get_contents( OWEB_PLUGIN_DIR . '/.git/packed-refs' );
				$ref    = substr( $head, 5 );
				if ( false !== $packed && preg_match( '/^([0-9a-f]{40}) ' . preg_quote( $ref, '/' ) . '$/m', $packed, $match ) ) {
					$value = $match[1];
				}
			}

			if ( false !== $value ) {
				$hash = trim( (string) $value );
			}
		} elseif ( 40 === strlen( $head ) ) {
			$hash = $head;
		}
	}

	return $hash;
}

/**
 * Returns the version string used for asset cache busting.
 *
 * In development mode the short git hash of the current commit is appended to
 * OWEB_PLUGIN_VERSION so that every deployment produces a distinct query
 * string and browsers re-fetch the script and style sheets. Outside of
 * development mode the plain plugin version is returned.
 *
 * @return string Version string for ?ver= query parameters.
 */
function oweb_asset_version(): string {
	static $version = null;

	if ( null === $version ) {
		$version = OWEB_PLUGIN_VERSION;

		if ( OWEB_DEV ) {
			$hash = oweb_git_head();
			if ( '' !== $hash ) {
				$version .= '-' . substr( $hash, 0, 7 );
			}
		}
	}

	return $version;
}

/**
 * Decide whether this request should be protected by a CSRF nonce.
 *
 * WordPress core gives anonymous visitors the same nonce by default, so it
 * cannot provide meaningful per-visitor CSRF protection for public forms.
 * Logged-in requests keep WordPress nonce protection; standalone forms keep
 * their session-bound token.
 *
 * @param bool $is_wp_context Whether WordPress is handling the request.
 * @param bool $is_logged_in  Whether the current WordPress user is logged in.
 * @return bool
 */
function oweb_csrf_requires_verification( bool $is_wp_context, bool $is_logged_in ): bool {
	return ! $is_wp_context || $is_logged_in;
}

/**
 * Store submitted shortcode values for safe, same-request form repopulation.
 *
 * Credentials, verification tokens, and control fields are deliberately
 * excluded. Values are HTML-escaped when emitted and assigned as DOM values,
 * never inserted as markup.
 *
 * @param array $post Submitted form fields.
 */
function oweb_set_form_postback( array $post ): void {
	if ( function_exists( 'wp_unslash' ) ) {
		$post = wp_unslash( $post );
	}

	$form_id = isset( $post['oweb_form_id'] ) && is_scalar( $post['oweb_form_id'] )
		? (string) $post['oweb_form_id']
		: '';

	unset(
		$post['oweb-reg-form'],
		$post['oweb_form_id'],
		$post['_wpnonce'],
		$post['oweb_recaptcha_token'],
		$post['x_api_key']
	);
	foreach ( array_keys( $post ) as $key ) {
		if ( is_string( $key ) && preg_match( '/(?:api[_-]?key|secret)/i', $key ) ) {
			unset( $post[ $key ] );
		}
	}

	$GLOBALS['oweb_form_postback'] = array(
		'form_id' => $form_id,
		'values'  => $post,
	);
}

/**
 * Returns the shortcode reCAPTCHA settings used by rendered forms.
 *
 * @return array<string, mixed>
 */
function oweb_get_shortcode_recaptcha_form_settings(): array
{
    $settings = array(
        'enabled'      => false,
        'site_key'     => '',
        'action'       => OWEB_RECAPTCHA_DEFAULT_ACTION,
        'load_error'   => OWEB_WP_CONTEXT
            ? __( 'reCAPTCHA konnte nicht geladen werden. Bitte versuchen Sie es erneut.', OWEB_TEXT_DOMAIN )
            : 'reCAPTCHA konnte nicht geladen werden. Bitte versuchen Sie es erneut.',
        'verify_error' => OWEB_WP_CONTEXT
            ? __( 'reCAPTCHA konnte nicht bestätigt werden. Bitte versuchen Sie es erneut.', OWEB_TEXT_DOMAIN )
            : 'reCAPTCHA konnte nicht bestätigt werden. Bitte versuchen Sie es erneut.',
    );

    if ( ! OWEB_WP_CONTEXT || ! function_exists( 'get_optigem_api_settings' ) ) {
        return $settings;
    }

    $stored_settings = get_optigem_api_settings();
    $settings['enabled'] = ! empty( $stored_settings->shortcode_recaptcha_enabled ) && ! empty( $stored_settings->shortcode_recaptcha_site_key );
    $settings['site_key'] = $stored_settings->shortcode_recaptcha_site_key;
    $settings['action'] = ! empty( $stored_settings->shortcode_recaptcha_action ) ? $stored_settings->shortcode_recaptcha_action : OWEB_RECAPTCHA_DEFAULT_ACTION;

    return $settings;
}



function oweb_pr_debug(string $message, $obj = []) {
    if (OWEB_DEBUG) {
        $trace = debug_backtrace();
        $file = $trace[0]['file'];
        $line = $trace[0]['line'];
        $debug_msg = "OWEB_DEBUG($file:$line): [$message]";
        error_log($debug_msg);

        if (is_array($obj) && !empty($obj)) {
            error_log(print_r($obj, true));
        }
    }
}

/**
 * Parse a OWEB custom shortcode string
 *
 * The expected format is: 'title/key1=value1/key2=value2'.
 *
 * It will create an multidimensional array:
 *
 * a = [
 *      "title" => $title,
 *      $key1 => $value1,
 *      $key2 => $value2
 * ];
 *
 * @param string $str
 * @return array Returns a multidimensional array or null in case of a failure
 */
function oweb_parse_custom(string $str, $delimiter = '/')
{
    // custom1="[s]Unterkunft/einzel=EZ mit Dusche und WC/einzel_wc=EZ Dusche und WC im Flur"
    // Expected is $str to be the string after the '[/s]' tag

    if (str_starts_with($str, 's-box:')) {
        return null;
    }

    $result = null;

    /**
     * cut str into pieces by separator
     */
    $a = explode($delimiter, $str);

    if ($a) {
        $result = array("title" => $a[0]);
        $i = 0;

        foreach ($a as $piece) {
            $i++;

            if (1 == $i) {
                continue;
            }

            if (str_contains($piece, '=')) {
                $tmp = explode('=', $piece);
                if (count($tmp) > 2) {
                    oweb_pr_debug('format error: expected just one "=" character.');
                    return null;
                }
                $result[$tmp[0]] = $tmp[1];
            } else {
                $result[$piece] = $piece;
            }
        }
    }

    return $result;
}

/**
 * Register the CPT used by the WordPress form store.
 *
 * Safe to call in standalone context: it is a no-op when WordPress is not loaded.
 */
function oweb_register_form_cpt() {
    if ( ! function_exists( 'register_post_type' ) ) {
        return;
    }

    register_post_type(
        'oweb_form',
        array(
            'public'       => false,
            'show_ui'      => false,
            'show_in_menu' => false,
            'label'        => 'OWEB Forms',
            'supports'     => array( 'title' ),
            'rewrite'      => false,
        )
    );
}

if ( OWEB_WP_CONTEXT && function_exists( 'add_action' ) ) {
    add_action( 'init', 'oweb_register_form_cpt' );
}

/**
 * Returns the active form store.
 *
 * WordPress deployments use the CPT based store, standalone deployments the
 * file based store.
 *
 * @return OWEB_Form_Store
 */
function oweb_get_form_store() {
    if ( OWEB_WP_CONTEXT ) {
        return new OWEB_Form_Store_WP();
    }

    return new OWEB_Form_Store_File();
}

/**
 * Renders a stored form definition by id. Returns an empty string when the
 * definition does not exist.
 *
 * @param string $id
 * @return string
 */
function oweb_render_form_definition( string $id ): string {
    $definition = oweb_get_form_store()->get( $id );

    if ( ! $definition ) {
        return '';
    }

    return OWEB_Renderer::render( $definition );
}

/**
 * Returns the directory of the user managed form templates.
 *
 * In a WordPress deployment this lives in the uploads directory so it survives
 * plugin updates and deploys; standalone deployments use the plugin relative
 * OWEB_USER_TEMPLATES_DIR.
 *
 * @return string
 */
function oweb_user_templates_dir(): string {
    if ( OWEB_WP_CONTEXT && defined( 'WP_CONTENT_DIR' ) ) {
        return rtrim( WP_CONTENT_DIR, '/\\' ) . '/oweb-templates';
    }

    return (string) OWEB_USER_TEMPLATES_DIR;
}

/**
 * Returns the read-only store of the shipped form templates.
 *
 * @return OWEB_Form_Store
 */
function oweb_get_system_template_store(): OWEB_Form_Store {
    return new OWEB_Form_Store_File( OWEB_TEMPLATES_DIR );
}

/**
 * Returns the writable store of the user managed form templates.
 *
 * @return OWEB_Form_Store
 */
function oweb_get_user_template_store(): OWEB_Form_Store {
    return new OWEB_Form_Store_File( oweb_user_templates_dir() );
}

/**
 * Returns all form templates from the system and user stores merged into one
 * list, keyed by id. Each entry has the stored definition and its source
 * ('system' or 'user'); on an id collision the user template wins.
 *
 * @param OWEB_Form_Store|null $system Override the system store (tests).
 * @param OWEB_Form_Store|null $user   Override the user store (tests).
 * @return array<string, array{definition: OWEB_Form_Definition, source: string}>
 */
function oweb_list_templates( ?OWEB_Form_Store $system = null, ?OWEB_Form_Store $user = null ): array {
    $system = $system ? $system : oweb_get_system_template_store();
    $user   = $user ? $user : oweb_get_user_template_store();

    $templates = array();

    foreach ( $system->list() as $id => $definition ) {
        $templates[ $id ] = array(
            'definition' => $definition,
            'source'     => 'system',
        );
    }

    foreach ( $user->list() as $id => $definition ) {
        $templates[ $id ] = array(
            'definition' => $definition,
            'source'     => 'user',
        );
    }

    uasort(
        $templates,
        function ( $a, $b ) {
            $by_category = strcasecmp( $a['definition']->category, $b['definition']->category );
            if ( 0 !== $by_category ) {
                return $by_category;
            }
            return strcasecmp( $a['definition']->title, $b['definition']->title );
        }
    );

    return $templates;
}

/**
 * Returns a single template, preferring the user store over the system store.
 *
 * @param string            $id     Template id.
 * @param OWEB_Form_Store|null $user   Override the user store (tests).
 * @param OWEB_Form_Store|null $system Override the system store (tests).
 * @return array{definition: OWEB_Form_Definition, source: string}|null
 */
function oweb_get_template( string $id, ?OWEB_Form_Store $user = null, ?OWEB_Form_Store $system = null ): ?array {
    $user   = $user ? $user : oweb_get_user_template_store();
    $system = $system ? $system : oweb_get_system_template_store();

    $user_template = $user->get( $id );

    if ( $user_template ) {
        return array(
            'definition' => $user_template,
            'source'     => 'user',
        );
    }

    $system_template = $system->get( $id );

    if ( $system_template ) {
        return array(
            'definition' => $system_template,
            'source'     => 'system',
        );
    }

    return null;
}

/**
 * Starts a session when running outside of WordPress and none is active.
 *
 * @return bool
 */
function oweb_ensure_session(): bool {
    if ( function_exists( 'session_status' ) && PHP_SESSION_ACTIVE === session_status() ) {
        return true;
    }

    if ( function_exists( 'session_start' ) ) {
        @session_start();
    }

    return function_exists( 'session_status' ) && PHP_SESSION_ACTIVE === session_status();
}

/**
 * Returns the CSRF token store (session when possible, global fallback otherwise).
 *
 * @return array<string, mixed>
 */
function oweb_csrf_store(): array {
    if ( oweb_ensure_session() && isset( $_SESSION ) && is_array( $_SESSION ) ) {
        return $_SESSION;
    }

    if ( ! isset( $GLOBALS['oweb_csrf_store'] ) || ! is_array( $GLOBALS['oweb_csrf_store'] ) ) {
        $GLOBALS['oweb_csrf_store'] = array();
    }

    return $GLOBALS['oweb_csrf_store'];
}

/**
 * Persists the CSRF token store.
 *
 * @param array<string, mixed> $store Token store.
 */
function oweb_csrf_store_set( array $store ): void {
    if ( oweb_ensure_session() && isset( $_SESSION ) ) {
        $_SESSION = $store;
        return;
    }

    $GLOBALS['oweb_csrf_store'] = $store;
}

/**
 * Returns the standalone CSRF token, creating it on first use.
 *
 * In a WordPress context this returns an empty string; WordPress nonces are
 * handled by oweb_csrf_field()/oweb_csrf_verify() instead.
 *
 * @return string
 */
function oweb_csrf_token(): string {
    if ( OWEB_WP_CONTEXT ) {
        return '';
    }

    $store = oweb_csrf_store();

    if ( empty( $store['oweb_csrf_token'] ) ) {
        $store['oweb_csrf_token'] = bin2hex( random_bytes( 16 ) );
        oweb_csrf_store_set( $store );
    }

    return $store['oweb_csrf_token'];
}

/**
 * Outputs the CSRF field for a rendered form.
 *
 * Uses the WordPress nonce field when available and a session based token
 * otherwise.
 *
 * @param string $action CSRF action.
 * @param string $name   Field name.
 */
function oweb_csrf_field( string $action = 'oweb_form_action', string $name = '_wpnonce' ): void {
    if ( OWEB_WP_CONTEXT ) {
        if ( function_exists( 'is_user_logged_in' ) && ! is_user_logged_in() ) {
            return;
        }

        if ( function_exists( 'wp_nonce_field' ) ) {
            wp_nonce_field( $action, $name );
        }
        return;
    }

    $token = oweb_csrf_token();

    echo '<input type="hidden" id="' . esc_attr( $name ) . '" name="' . esc_attr( $name ) . '" value="' . esc_attr( $token ) . '">';
}

/**
 * Verifies a submitted CSRF token.
 *
 * @param string|null $token  Submitted token.
 * @param string      $action CSRF action.
 * @return bool
 */
function oweb_csrf_verify( $token, string $action = 'oweb_form_action' ): bool {
    if ( OWEB_WP_CONTEXT ) {
        if ( function_exists( 'is_user_logged_in' ) && ! is_user_logged_in() ) {
            return true;
        }

        if ( ! function_exists( 'wp_verify_nonce' ) ) {
            return false;
        }

        return (bool) wp_verify_nonce( (string) $token, $action );
    }

    $store = oweb_csrf_store();

    if ( empty( $store['oweb_csrf_token'] ) || '' === (string) $token ) {
        return false;
    }

    return hash_equals( $store['oweb_csrf_token'], (string) $token );
}
