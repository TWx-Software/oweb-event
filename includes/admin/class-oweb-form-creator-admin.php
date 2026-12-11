<?php
/**
 * Admin UI for the Form Creator.
 *
 * @package OWEB_Event
 */

/**
 * Row based form builder under the OPTIGEM Web Event settings menu.
 *
 * Provides a classic, row based form builder under the OPTIGEM Web Event
 * settings menu. Definitions are persisted through the active OWEB_Form_Store
 * (the oweb_form CPT in a WordPress deployment) and rendered on the frontend
 * with the [oweb-form-created] shortcode.
 */
class OWEB_Form_Creator_Admin {

	const MENU_SLUG = 'oweb-form-creator';

	const SAVE_ACTION   = 'oweb_form_save';
	const DELETE_ACTION = 'oweb_form_delete';
	const EXPORT_ACTION = 'oweb_form_export';
	const IMPORT_ACTION = 'oweb_form_import';

	const NONCE = 'oweb_form_creator_nonce';

	/**
	 * Hook suffix of the Form Creator page as returned by add_submenu_page().
	 *
	 * WordPress derives it from the sanitized parent menu title rather than
	 * from the parent slug, so it cannot be assembled from constants.
	 *
	 * @var string
	 */
	private $page_hook = '';

	/**
	 * Registers the menu page, assets and the admin-post handlers.
	 */
	public function __construct() {
		add_action( 'admin_menu', array( $this, 'add_submenu' ) );
		add_action( 'admin_enqueue_scripts', array( $this, 'enqueue_assets' ) );
		add_action( 'admin_post_' . self::SAVE_ACTION, array( $this, 'handle_save' ) );
		add_action( 'admin_post_' . self::DELETE_ACTION, array( $this, 'handle_delete' ) );
		add_action( 'admin_post_' . self::EXPORT_ACTION, array( $this, 'handle_export' ) );
		add_action( 'admin_post_' . self::IMPORT_ACTION, array( $this, 'handle_import' ) );
	}

	/**
	 * Adds the Form Creator as a submenu of the OPTIGEM Web Event settings.
	 */
	public function add_submenu() {
		$this->page_hook = add_submenu_page(
			'optigem-web-event-config',
			'Form Creator',
			'Form Creator',
			'manage_options',
			self::MENU_SLUG,
			array( $this, 'render_page' )
		);
	}

	/**
	 * Loads the builder assets only on the Form Creator page.
	 *
	 * @param string $hook_suffix Current admin page hook.
	 */
	public function enqueue_assets( $hook_suffix ) {
		if ( '' !== $this->page_hook && $this->page_hook !== $hook_suffix ) {
			return;
		}

		wp_enqueue_style(
			'oweb-form-creator',
			oweb_plugin_url( 'css/oweb-form-creator.css' ),
			array(),
			oweb_asset_version()
		);

		wp_enqueue_script(
			'oweb-form-creator',
			oweb_plugin_url( 'js/oweb-form-creator.js' ),
			array(),
			oweb_asset_version(),
			true
		);

		wp_localize_script(
			'oweb-form-creator',
			'OWEBFormCreator',
			array(
				'fields'       => $this->known_fields(),
				'templateBase' => admin_url( 'admin.php?page=' . self::MENU_SLUG . '&action=edit&template=' ),
				'i18n'         => array(
					'addRow'        => __( 'Reihe hinzufügen', 'oweb-event-plugin' ),
					'addAbove'      => __( 'Oberhalb einfügen', 'oweb-event-plugin' ),
					'addBelow'      => __( 'Unterhalb einfügen', 'oweb-event-plugin' ),
					'rowKind'       => __( 'Reihentyp', 'oweb-event-plugin' ),
					'moveUp'        => __( 'Nach oben', 'oweb-event-plugin' ),
					'moveDown'      => __( 'Nach unten', 'oweb-event-plugin' ),
					'removeRow'     => __( 'Reihe entfernen', 'oweb-event-plugin' ),
					'confirmRemove' => __( 'Diese Reihe wirklich entfernen?', 'oweb-event-plugin' ),
				),
			)
		);
	}

	/**
	 * Dispatch between list and edit view.
	 */
	public function render_page() {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}

		// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- View routing, no state change.
		if ( isset( $_GET['action'] ) && 'edit' === $_GET['action'] ) {
			$this->render_edit_page();
			return;
		}

		$this->render_list_page();
	}

	/**
	 * Lists all stored forms with their actions and the import form.
	 */
	private function render_list_page() {
		$definitions = oweb_get_form_store()->list();
// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read only notice key.
		$notice = isset( $_GET['oweb_notice'] ) ? sanitize_key( wp_unslash( $_GET['oweb_notice'] ) ) : '';
		?>
		<div class="wrap">
			<h1><?php echo esc_html( get_admin_page_title() ); ?></h1>

			<?php $this->render_notice( $notice ); ?>

			<p>
				<a class="button button-primary"
					href="<?php echo esc_url( admin_url( 'admin.php?page=' . self::MENU_SLUG . '&action=edit' ) ); ?>">
					<?php echo esc_html__( 'Neues Formular erstellen', 'oweb-event-plugin' ); ?>
				</a>
			</p>

			<table class="widefat striped" style="max-width: 900px;">
				<thead>
					<tr>
						<th><?php echo esc_html__( 'ID', 'oweb-event-plugin' ); ?></th>
						<th><?php echo esc_html__( 'Titel', 'oweb-event-plugin' ); ?></th>
						<th><?php echo esc_html__( 'Shortcode', 'oweb-event-plugin' ); ?></th>
						<th><?php echo esc_html__( 'Aktionen', 'oweb-event-plugin' ); ?></th>
					</tr>
				</thead>
				<tbody>
					<?php if ( empty( $definitions ) ) : ?>
						<tr>
							<td colspan="4"><?php echo esc_html__( 'Noch keine Formulare vorhanden.', 'oweb-event-plugin' ); ?></td>
						</tr>
					<?php endif; ?>

					<?php foreach ( $definitions as $definition ) : ?>
						<tr>
							<td><code><?php echo esc_html( $definition->id ); ?></code></td>
							<td><?php echo esc_html( $definition->title ); ?></td>
							<td><code>[oweb-form-created id="<?php echo esc_attr( $definition->id ); ?>"]</code></td>
							<td>
								<a href="<?php echo esc_url( admin_url( 'admin.php?page=' . self::MENU_SLUG . '&action=edit&id=' . rawurlencode( $definition->id ) ) ); ?>">
									<?php echo esc_html__( 'Bearbeiten', 'oweb-event-plugin' ); ?>
								</a>
								|
								<a href="<?php echo esc_url( wp_nonce_url( admin_url( 'admin-post.php?action=' . self::EXPORT_ACTION . '&id=' . rawurlencode( $definition->id ) ), self::NONCE ) ); ?>">
									<?php echo esc_html__( 'Exportieren', 'oweb-event-plugin' ); ?>
								</a>
								|
								<a class="oweb-delete" href="<?php echo esc_url( wp_nonce_url( admin_url( 'admin-post.php?action=' . self::DELETE_ACTION . '&id=' . rawurlencode( $definition->id ) ), self::NONCE ) ); ?>"
									onclick="return confirm('<?php echo esc_js( __( 'Formular wirklich löschen?', 'oweb-event-plugin' ) ); ?>');">
									<?php echo esc_html__( 'Löschen', 'oweb-event-plugin' ); ?>
								</a>
							</td>
						</tr>
					<?php endforeach; ?>
				</tbody>
			</table>

			<h2><?php echo esc_html__( 'Formular importieren', 'oweb-event-plugin' ); ?></h2>
			<form action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" method="post" enctype="multipart/form-data">
				<?php wp_nonce_field( self::NONCE ); ?>
				<input type="hidden" name="action" value="<?php echo esc_attr( self::IMPORT_ACTION ); ?>">
				<input type="file" name="oweb_import_file" accept="application/json,.json">
				<?php submit_button( __( 'Importieren', 'oweb-event-plugin' ), 'secondary' ); ?>
			</form>
		</div>
		<?php
	}

	/**
	 * Renders the row based form builder.
	 */
	private function render_edit_page() {
		$definition = new OWEB_Form_Definition();

		// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read only edit target.
		$id = isset( $_GET['id'] ) ? sanitize_key( wp_unslash( $_GET['id'] ) ) : '';

		if ( '' !== $id ) {
			$definition = oweb_get_form_store()->get( $id );

			if ( ! $definition ) {
				$definition = new OWEB_Form_Definition();
			}
		}

		// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read only template preseed.
		$template_id = isset( $_GET['template'] ) ? sanitize_key( wp_unslash( $_GET['template'] ) ) : '';

		if ( '' === $id && '' !== $template_id ) {
			$template = oweb_get_template( $template_id );

			if ( $template ) {
				$template_definition             = $template['definition'];
				$definition->title               = $template_definition->title;
				$definition->info                = $template_definition->info;
				$definition->submit_button_text  = $template_definition->submit_button_text;
				$definition->single_person_mode  = $template_definition->single_person_mode;
				$definition->has_guardian_button = $template_definition->has_guardian_button;
				$definition->tags                = $template_definition->tags;
				$definition->category            = $template_definition->category;
				$definition->rows                = $template_definition->rows;
			}
		}

		$rows_json = wp_json_encode( $definition->rows, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES );
		$tags      = implode( ', ', $definition->tags );
		?>
		<div class="wrap">
			<h1><?php echo esc_html( $definition->id ? __( 'Formular bearbeiten', 'oweb-event-plugin' ) : __( 'Neues Formular erstellen', 'oweb-event-plugin' ) ); ?></h1>

			<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" id="oweb-form-creator-form">
				<?php wp_nonce_field( self::NONCE ); ?>
				<input type="hidden" name="action" value="<?php echo esc_attr( self::SAVE_ACTION ); ?>">
				<input type="hidden" name="oweb_category" value="<?php echo esc_attr( $definition->category ); ?>">

				<div class="oweb-save-top">
					<?php submit_button( __( 'Formular speichern', 'oweb-event-plugin' ) ); ?>
				</div>

				<?php if ( ! $definition->id && ! empty( oweb_list_templates() ) ) : ?>
					<div class="oweb-template-picker">
						<h2><?php echo esc_html__( 'Aus Vorlage erstellen', 'oweb-event-plugin' ); ?></h2>
						<p class="description">
							<?php echo esc_html__( 'Wählen Sie eine Vorlage, um das Formular vorzubefüllen. Sie können anschließend alle Angaben ändern.', 'oweb-event-plugin' ); ?>
						</p>
						<select id="oweb-template-pick">
							<option value=""><?php echo esc_html__( '— Vorlage wählen —', 'oweb-event-plugin' ); ?></option>
							<?php foreach ( $this->grouped_templates() as $category => $items ) : ?>
								<optgroup label="<?php echo esc_attr( $category ? $category : __( 'Ohne Kategorie', 'oweb-event-plugin' ) ); ?>">
									<?php foreach ( $items as $item ) : ?>
										<option value="<?php echo esc_attr( $item['definition']->id ); ?>"
											<?php selected( $template_id === $item['definition']->id ); ?>>
											<?php echo esc_html( $item['definition']->title ); ?>
										</option>
									<?php endforeach; ?>
								</optgroup>
							<?php endforeach; ?>
						</select>
					</div>
				<?php endif; ?>

				<table class="form-table" role="presentation">
					<tr>
						<th scope="row">
							<label for="oweb_id"><?php echo esc_html__( 'ID', 'oweb-event-plugin' ); ?></label>
						</th>
						<td>
							<input type="text" name="oweb_id" id="oweb_id" class="regular-text"
								value="<?php echo esc_attr( $definition->id ); ?>"
								<?php echo $definition->id ? 'readonly' : ''; ?>
								pattern="[a-zA-Z0-9_-]+" required>
							<p class="description">
								<?php echo esc_html__( 'Kurzname, ohne Leerzeichen. Wird für den Shortcode verwendet.', 'oweb-event-plugin' ); ?>
							</p>
						</td>
					</tr>
					<tr>
						<th scope="row">
							<label for="oweb_title"><?php echo esc_html__( 'Titel', 'oweb-event-plugin' ); ?></label>
						</th>
						<td>
							<input type="text" name="oweb_title" id="oweb_title" class="regular-text"
								value="<?php echo esc_attr( $definition->title ); ?>">
						</td>
					</tr>
					<tr>
						<th scope="row">
							<label for="oweb_info"><?php echo esc_html__( 'Einleitungstext', 'oweb-event-plugin' ); ?></label>
						</th>
						<td>
							<textarea name="oweb_info" id="oweb_info" class="large-text" rows="2"><?php echo esc_textarea( $definition->info ); ?></textarea>
						</td>
					</tr>
					<tr>
						<th scope="row">
							<label for="oweb_submit_text"><?php echo esc_html__( 'Button-Beschriftung', 'oweb-event-plugin' ); ?></label>
						</th>
						<td>
							<input type="text" name="oweb_submit_text" id="oweb_submit_text" class="regular-text"
								value="<?php echo esc_attr( $definition->submit_button_text ); ?>">
						</td>
					</tr>
					<tr>
						<th scope="row"><?php echo esc_html__( 'Optionen', 'oweb-event-plugin' ); ?></th>
						<td>
							<label>
								<input type="checkbox" name="oweb_single_person" value="1" <?php checked( $definition->single_person_mode ); ?>>
								<?php echo esc_html__( 'Einzelpersonenmodus (kein „Weitere Person hinzufügen“)', 'oweb-event-plugin' ); ?>
							</label>
							<br>
							<label>
								<input type="checkbox" name="oweb_guardian_button" value="1" <?php checked( $definition->has_guardian_button ); ?>>
								<?php echo esc_html__( 'Betreuer-Button anzeigen', 'oweb-event-plugin' ); ?>
							</label>
						</td>
					</tr>
					<tr>
						<th scope="row">
							<label for="oweb_tags"><?php echo esc_html__( 'Tags', 'oweb-event-plugin' ); ?></label>
						</th>
						<td>
							<input type="text" name="oweb_tags" id="oweb_tags" class="regular-text"
								value="<?php echo esc_attr( $tags ); ?>">
							<p class="description">
								<?php echo esc_html__( 'Kommagetrennt, z. B. oweb_guardian_billing, oweb_dryrun.', 'oweb-event-plugin' ); ?>
							</p>
						</td>
					</tr>
				</table>

				<h2><?php echo esc_html__( 'Formularaufbau', 'oweb-event-plugin' ); ?></h2>
				<p class="description">
					<?php echo esc_html__( 'Bauen Sie das Formular aus Reihen zusammen. Jede Reihe hat einen Typ und typabhängige Einstellungen.', 'oweb-event-plugin' ); ?>
				</p>

				<div id="oweb-builder-toolbar">
					<label for="oweb-add-kind"><?php echo esc_html__( 'Reihentyp', 'oweb-event-plugin' ); ?></label>
					<select id="oweb-add-kind">
						<?php foreach ( $this->kind_options() as $value => $label ) : ?>
							<option value="<?php echo esc_attr( $value ); ?>"><?php echo esc_html( $label ); ?></option>
						<?php endforeach; ?>
					</select>
					<button type="button" class="button" id="oweb-add-row"><?php echo esc_html__( 'Reihe hinzufügen', 'oweb-event-plugin' ); ?></button>
				</div>

				<div id="oweb-builder-rows"></div>

				<textarea name="oweb_rows" id="oweb_rows" class="hidden" readonly><?php echo esc_textarea( $rows_json ); ?></textarea>

				<?php submit_button( __( 'Formular speichern', 'oweb-event-plugin' ) ); ?>
			</form>
		</div>
		<?php
	}

	/**
	 * Persists a definition from the builder form.
	 */
	public function handle_save() {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'Zugriff verweigert.', 'oweb-event-plugin' ) );
		}

		check_admin_referer( self::NONCE );

		// phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- Decoded JSON rows, keys validated on use.
		$raw_rows = isset( $_POST['oweb_rows'] ) ? wp_unslash( $_POST['oweb_rows'] ) : '[]';
		$rows     = json_decode( $raw_rows, true );

		if ( ! is_array( $rows ) ) {
			$rows = array();
		}

		$definition = OWEB_Form_Definition::from_array(
			array(
				'id'                  => isset( $_POST['oweb_id'] ) ? sanitize_key( wp_unslash( $_POST['oweb_id'] ) ) : '',
				'title'               => isset( $_POST['oweb_title'] ) ? sanitize_text_field( wp_unslash( $_POST['oweb_title'] ) ) : '',
				'info'                => isset( $_POST['oweb_info'] ) ? sanitize_textarea_field( wp_unslash( $_POST['oweb_info'] ) ) : '',
				'submit_button_text'  => isset( $_POST['oweb_submit_text'] ) ? sanitize_text_field( wp_unslash( $_POST['oweb_submit_text'] ) ) : '',
				'single_person_mode'  => ! empty( $_POST['oweb_single_person'] ),
				'has_guardian_button' => ! empty( $_POST['oweb_guardian_button'] ),
// phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- Sanitized below via sanitize_tags().
				'tags'                => $this->sanitize_tags( isset( $_POST['oweb_tags'] ) ? wp_unslash( $_POST['oweb_tags'] ) : '' ),
				'category'            => isset( $_POST['oweb_category'] ) ? sanitize_text_field( wp_unslash( $_POST['oweb_category'] ) ) : '',
				'rows'                => $rows,
			)
		);

		if ( oweb_get_form_store()->save( $definition ) ) {
			$this->redirect_list( 'saved' );
		}

		$this->redirect_list( 'save_error' );
	}

	/**
	 * Deletes a stored definition.
	 */
	public function handle_delete() {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'Zugriff verweigert.', 'oweb-event-plugin' ) );
		}

		check_admin_referer( self::NONCE );

		$id = isset( $_GET['id'] ) ? sanitize_key( wp_unslash( $_GET['id'] ) ) : '';

		if ( '' !== $id && oweb_get_form_store()->delete( $id ) ) {
			$this->redirect_list( 'deleted' );
		}

		$this->redirect_list( 'delete_error' );
	}

	/**
	 * Streams a definition as a JSON download.
	 */
	public function handle_export() {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'Zugriff verweigert.', 'oweb-event-plugin' ) );
		}

		check_admin_referer( self::NONCE );

		$id   = isset( $_GET['id'] ) ? sanitize_key( wp_unslash( $_GET['id'] ) ) : '';
		$json = oweb_get_form_store()->export( $id );

		if ( '' === $json ) {
			$this->redirect_list( 'export_error' );
		}

		nocache_headers();
		header( 'Content-Type: application/json; charset=utf-8' );
		header( 'Content-Disposition: attachment; filename="' . $id . '.json"' );
		// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Raw JSON download with dedicated headers.
		echo $json;
		exit;
	}

	/**
	 * Imports a definition from an uploaded JSON file.
	 */
	public function handle_import() {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'Zugriff verweigert.', 'oweb-event-plugin' ) );
		}

		check_admin_referer( self::NONCE );

		if ( empty( $_FILES['oweb_import_file'] ) || empty( $_FILES['oweb_import_file']['tmp_name'] ) ) {
			$this->redirect_list( 'import_error' );
		}

		// phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- Validated below via is_uploaded_file().
		$file = $_FILES['oweb_import_file'];

		if ( ! is_uploaded_file( $file['tmp_name'] ) ) {
			$this->redirect_list( 'import_error' );
		}

		// phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- Reads the local uploaded file.
		$json = (string) file_get_contents( $file['tmp_name'] );

		if ( oweb_get_form_store()->import( $json ) ) {
			$this->redirect_list( 'imported' );
		}

		$this->redirect_list( 'import_error' );
	}

	/**
	 * Renders a feedback notice for the list page.
	 *
	 * @param string $notice Notice key from the redirect query arg.
	 */
	private function render_notice( $notice ) {
		$messages = array(
			'saved'        => __( 'Formular wurde gespeichert.', 'oweb-event-plugin' ),
			'save_error'   => __( 'Speichern fehlgeschlagen. Bitte überprüfen Sie die Eingaben.', 'oweb-event-plugin' ),
			'deleted'      => __( 'Formular wurde gelöscht.', 'oweb-event-plugin' ),
			'delete_error' => __( 'Löschen fehlgeschlagen.', 'oweb-event-plugin' ),
			'imported'     => __( 'Formular wurde importiert.', 'oweb-event-plugin' ),
			'import_error' => __( 'Import fehlgeschlagen. Die Datei ist kein gültiges Formular-JSON.', 'oweb-event-plugin' ),
			'export_error' => __( 'Export fehlgeschlagen: Formular nicht gefunden.', 'oweb-event-plugin' ),
		);

		if ( '' === $notice || ! isset( $messages[ $notice ] ) ) {
			return;
		}

		$is_error = in_array( $notice, array( 'save_error', 'delete_error', 'import_error', 'export_error' ), true );

		echo '<div class="notice notice-' . ( $is_error ? 'error' : 'success' ) . ' is-dismissible"><p>'
			. esc_html( $messages[ $notice ] ) . '</p></div>';
	}

	/**
	 * Redirects back to the list page with a notice.
	 *
	 * @param string $notice Notice key.
	 */
	private function redirect_list( $notice ) {
		wp_safe_redirect(
			admin_url( 'admin.php?page=' . self::MENU_SLUG . '&oweb_notice=' . $notice )
		);
		exit;
	}

	/**
	 * Returns the template list grouped by category, preserving the order of
	 * oweb_list_templates() (category then title).
	 *
	 * @return array<string, array<int, array{definition: OWEB_Form_Definition, source: string}>>
	 */
	private function grouped_templates(): array {
		$grouped = array();

		foreach ( oweb_list_templates() as $item ) {
			$category = $item['definition']->category;

			if ( ! isset( $grouped[ $category ] ) ) {
				$grouped[ $category ] = array();
			}

			$grouped[ $category ][] = $item;
		}

		return $grouped;
	}

	/**
	 * Returns the row kinds the builder can create.
	 *
	 * @return array<string, string>
	 */
	private function kind_options(): array {
		return array(
			'field'              => __( 'Feld', 'oweb-event-plugin' ),
			'line'               => __( 'Überschrift', 'oweb-event-plugin' ),
			'separator'          => __( 'Trenner', 'oweb-event-plugin' ),
			'fieldset_block'     => __( 'Abschnitt (Feldset)', 'oweb-event-plugin' ),
			'project_number'     => __( 'Projektnummer', 'oweb-event-plugin' ),
			'hidden'             => __( 'Verstecktes Feld', 'oweb-event-plugin' ),
			'participant'        => __( 'Teilnehmer-Block', 'oweb-event-plugin' ),
			'single_person_mode' => __( 'Einzelpersonenmodus', 'oweb-event-plugin' ),
		);
	}

	/**
	 * Returns all known API fields for the builder autocomplete.
	 *
	 * @return array<string, string>
	 */
	private function known_fields(): array {
		$fields = array();

		foreach ( array( OWEB_Person::$data_map, OWEB_Participant::$data_map ) as $map ) {
			foreach ( $map as $key => $item ) {
				$fields[ $key ] = isset( $item[1] ) ? $item[1] : $key;
			}
		}

		ksort( $fields );

		return $fields;
	}

	/**
	 * Splits a tag string into sanitized, unique tags.
	 *
	 * @param mixed $raw Raw tag list.
	 * @return string[]
	 */
	private function sanitize_tags( $raw ): array {
		if ( ! is_string( $raw ) ) {
			return array();
		}

		$tags = preg_split( '/[\s,]+/', $raw, -1, PREG_SPLIT_NO_EMPTY );
		$tags = array_map( 'sanitize_key', $tags );

		return array_values( array_unique( array_filter( $tags ) ) );
	}
}
