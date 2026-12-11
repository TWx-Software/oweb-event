<?php

/**
 * WordPress CPT based OWEB_Form_Store.
 *
 * Definitions are stored as JSON post meta on the 'oweb_form' custom post
 * type. The post slug equals the definition id.
 *
 * This file is only loaded in a WordPress context (see load.php).
 *
 * @package OWEB_Event
 */

/**
 * WordPress CPT based OWEB_Form_Store.
 *
 * Definitions are stored as JSON post meta on the "oweb_form" custom post
 * type. The post slug equals the definition id.
 *
 * @since 1.0.0
 */
class OWEB_Form_Store_WP implements OWEB_Form_Store {

	const POST_TYPE = 'oweb_form';
	const META_KEY  = '_oweb_form_definition';

	/**
	 * Gets a definition by id.
	 *
	 * @param string $id Definition id (post slug).
	 * @return OWEB_Form_Definition|null
	 */
	public function get( string $id ): ?OWEB_Form_Definition {
		$post = $this->find_post( $id );

		if ( ! $post ) {
			return null;
		}

		$json = get_post_meta( $post->ID, self::META_KEY, true );

		if ( ! $json ) {
			return null;
		}

		return OWEB_Form_Definition::from_json( $json );
	}

	/**
	 * Saves a definition, inserting or updating the matching post.
	 *
	 * @param OWEB_Form_Definition $definition Definition to persist.
	 * @return bool
	 */
	public function save( OWEB_Form_Definition $definition ): bool {
		if ( '' === $definition->id ) {
			return false;
		}

		$args = array(
			'post_type'   => self::POST_TYPE,
			'post_status' => 'publish',
			'post_title'  => $definition->title,
			'post_name'   => $definition->id,
		);

		$post = $this->find_post( $definition->id, 'any' );

		if ( $post ) {
			$args['ID'] = $post->ID;
			$post_id    = wp_update_post( $args, true );
		} else {
			$post_id = wp_insert_post( $args, true );
		}

		if ( is_wp_error( $post_id ) || ! $post_id ) {
			return false;
		}

		update_post_meta( $post_id, self::META_KEY, $definition->to_json() );

		return true;
	}

	/**
	 * Deletes the definition matching an id.
	 *
	 * @param string $id Definition id.
	 * @return bool
	 */
	public function delete( string $id ): bool {
		$post = $this->find_post( $id, 'any' );

		if ( ! $post ) {
			return false;
		}

		return (bool) wp_delete_post( $post->ID, true );
	}

	/**
	 * Lists all stored definitions keyed by id.
	 *
	 * @return array<string, OWEB_Form_Definition>
	 */
	public function list(): array {
		$definitions = array();

		$posts = get_posts(
			array(
				'post_type'   => self::POST_TYPE,
				'post_status' => 'publish',
				'numberposts' => -1,
				'orderby'     => 'title',
				'order'       => 'ASC',
			)
		);

		foreach ( $posts as $post ) {
			$json = get_post_meta( $post->ID, self::META_KEY, true );

			if ( ! $json ) {
				continue;
			}

			$definition = OWEB_Form_Definition::from_json( $json );

			if ( $definition && '' !== $definition->id ) {
				$definitions[ $definition->id ] = $definition;
			}
		}

		return $definitions;
	}

	/**
	 * Exports a definition as JSON.
	 *
	 * @param string $id Definition id.
	 * @return string JSON or empty string when not found.
	 */
	public function export( string $id ): string {
		$definition = $this->get( $id );

		return $definition ? $definition->to_json() : '';
	}

	/**
	 * Imports a JSON definition.
	 *
	 * @param string $json Serialized OWEB_Form_Definition.
	 * @return bool
	 */
	public function import( string $json ): bool {
		$definition = OWEB_Form_Definition::from_json( $json );

		if ( ! $definition || '' === $definition->id ) {
			return false;
		}

		return $this->save( $definition );
	}

	/**
	 * Finds the oweb_form post matching an id (post slug).
	 *
	 * @param string $id Definition id (post slug).
	 * @param string $status Post status to search.
	 * @return WP_Post|null
	 */
	private function find_post( string $id, string $status = 'publish' ) {
		$posts = get_posts(
			array(
				'post_type'   => self::POST_TYPE,
				'name'        => $id,
				'post_status' => $status,
				'numberposts' => 1,
			)
		);

		return ! empty( $posts ) ? $posts[0] : null;
	}
}
