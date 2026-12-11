<?php

/**
 * File based OWEB_Form_Store used by standalone deployments.
 *
 * Definitions are stored as one JSON file per id inside a configured directory
 * (OWEB_FORM_DEFINITIONS_DIR, default: forms/definitions).
 */
class OWEB_Form_Store_File implements OWEB_Form_Store {

	/** @var string */
	private $dir;

	/**
	 * @param string|null $dir Absolute or (relative to the plugin root) path.
	 */
	public function __construct( ?string $dir = null ) {
		if ( $dir === null ) {
			$dir = (string) OWEB_FORM_DEFINITIONS_DIR;
		}

		if ( ! $this->is_absolute( $dir ) ) {
			$base = defined( 'OWEB_PLUGIN_DIR' ) ? OWEB_PLUGIN_DIR : dirname( __DIR__, 2 );
			$dir  = $base . '/' . $dir;
		}

		$this->dir = rtrim( $dir, '/\\' );
	}

	public function get( string $id ): ?OWEB_Form_Definition {
		$file = $this->path( $id );

		if ( ! file_exists( $file ) ) {
			return null;
		}

		$json = file_get_contents( $file );

		if ( false === $json ) {
			return null;
		}

		return OWEB_Form_Definition::from_json( $json );
	}

	public function save( OWEB_Form_Definition $definition ): bool {
		$safe_id = $this->sanitize_id( $definition->id );

		// Reject empty and unsafe ids instead of silently writing a different one.
		if ( '' === $safe_id || $safe_id !== $definition->id ) {
			return false;
		}

		if ( ! $this->ensure_dir() ) {
			return false;
		}

		$result = file_put_contents( $this->path( $definition->id ), $definition->to_json(), LOCK_EX );

		return false !== $result;
	}

	public function delete( string $id ): bool {
		$file = $this->path( $id );

		if ( ! file_exists( $file ) ) {
			return false;
		}

		return unlink( $file );
	}

	public function list(): array {
		$definitions = array();

		if ( ! is_dir( $this->dir ) ) {
			return $definitions;
		}

		$files = glob( $this->dir . '/*.json' );

		if ( false === $files ) {
			return $definitions;
		}

		foreach ( $files as $file ) {
			$json = file_get_contents( $file );

			if ( false === $json ) {
				continue;
			}

			$definition = OWEB_Form_Definition::from_json( $json );

			if ( $definition && '' !== $definition->id ) {
				$definitions[ $definition->id ] = $definition;
			}
		}

		ksort( $definitions );

		return $definitions;
	}

	public function export( string $id ): string {
		$definition = $this->get( $id );

		return $definition ? $definition->to_json() : '';
	}

	public function import( string $json ): bool {
		$definition = OWEB_Form_Definition::from_json( $json );

		if ( ! $definition || '' === $definition->id ) {
			return false;
		}

		return $this->save( $definition );
	}

	/**
	 * Resolves a store dir relative path against the plugin root.
	 *
	 * @param string $path
	 * @return bool
	 */
	private function is_absolute( string $path ): bool {
		return str_starts_with( $path, '/' ) || str_starts_with( $path, '\\' ) || 1 === preg_match( '/^[A-Za-z]:[\\\\\\/]/', $path );
	}

	/**
	 * Builds the absolute file path for a definition id.
	 *
	 * @param string $id
	 * @return string
	 */
	private function path( string $id ): string {
		return $this->dir . '/' . $this->sanitize_id( $id ) . '.json';
	}

	/**
	 * Restricts an id to safe filename characters.
	 *
	 * @param string $id
	 * @return string
	 */
	private function sanitize_id( string $id ): string {
		return (string) preg_replace( '/[^a-zA-Z0-9_-]/', '', $id );
	}

	/**
	 * Creates the store directory if it does not exist yet.
	 *
	 * @return bool
	 */
	private function ensure_dir(): bool {
		if ( is_dir( $this->dir ) ) {
			return true;
		}

		return @mkdir( $this->dir, 0755, true );
	}
}
