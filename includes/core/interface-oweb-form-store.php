<?php

/**
 * Storage abstraction for OWEB form definitions.
 *
 * WordPress deployments use the CPT based store (OWEB_Form_Store_WP),
 * standalone deployments the file based store (OWEB_Form_Store_File).
 * The interface keeps the rest of the plugin completely WP-free.
 */
interface OWEB_Form_Store {

	/**
	 * Returns a stored form definition by id, or null when it does not exist.
	 *
	 * @param string $id
	 * @return OWEB_Form_Definition|null
	 */
	public function get( string $id ): ?OWEB_Form_Definition;

	/**
	 * Persists a form definition. Returns true on success.
	 *
	 * @param OWEB_Form_Definition $definition
	 * @return bool
	 */
	public function save( OWEB_Form_Definition $definition ): bool;

	/**
	 * Deletes a stored form definition. Returns true on success.
	 *
	 * @param string $id
	 * @return bool
	 */
	public function delete( string $id ): bool;

	/**
	 * Returns all stored definitions keyed by id.
	 *
	 * @return array<string,OWEB_Form_Definition>
	 */
	public function list(): array;

	/**
	 * Returns the JSON export of a definition, or an empty string when it does not exist.
	 *
	 * @param string $id
	 * @return string
	 */
	public function export( string $id ): string;

	/**
	 * Imports a definition from its JSON representation. Returns true on success.
	 *
	 * @param string $json
	 * @return bool
	 */
	public function import( string $json ): bool;
}
