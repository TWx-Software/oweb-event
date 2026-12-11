<?php
/**
 * Admin UI for managing form templates.
 *
 * @package OWEB_Event
 */

/**
 * Template manager under the OPTIGEM Web Event settings menu.
 *
 * Lists the shipped (system) templates and the user managed templates, lets
 * the user start a new form from a template, export or delete templates and
 * import new ones. System templates are read-only.
 */
class OWEB_Template_Admin {

	const MENU_SLUG = 'oweb-form-templates';

	const EXPORT_ACTION = 'oweb_template_export';
	const IMPORT_ACTION = 'oweb_template_import';
	const DELETE_ACTION = 'oweb_template_delete';

	const NONCE = 'oweb_template_admin_nonce';

	/**
	 * Hook suffix of the template page as returned by add_submenu_page().
	 *
	 * @var string
	 */
	private $page_hook = '';

	/**
	 * Registers the menu page and the admin-post handlers.
	 */
	public function __construct() {
		add_action( 'admin_menu', array( $this, 'add_submenu' ) );
		add_action( 'admin_post_' . self::EXPORT_ACTION, array( $this, 'handle_export' ) );
		add_action( 'admin_post_' . self::IMPORT_ACTION, array( $this, 'handle_import' ) );
		add_action( 'admin_post_' . self::DELETE_ACTION, array( $this, 'handle_delete' ) );
	}

	/**
	 * Adds the template manager as a submenu of the OPTIGEM Web Event settings.
	 */
	public function add_submenu() {
		$this->page_hook = add_submenu_page(
			'optigem-web-event-config',
			'Form Vorlagen',
			'Form Vorlagen',
			'manage_options',
			self::MENU_SLUG,
			array( $this, 'render_page' )
		);
	}

	/**
	 * Renders the template list grouped by category plus the import form.
	 */
	public function render_page() {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}

		// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read only notice key.
		$notice = isset( $_GET['oweb_notice'] ) ? sanitize_key( wp_unslash( $_GET['oweb_notice'] ) ) : '';

		$grouped = array();

		foreach ( oweb_list_templates() as $item ) {
			$category = $item['definition']->category;

			if ( ! isset( $grouped[ $category ] ) ) {
				$grouped[ $category ] = array();
			}

			$grouped[ $category ][] = $item;
		}

		$creator_page = 'admin.php?page=' . OWEB_Form_Creator_Admin::MENU_SLUG . '&action=edit&template=';
		?>
		<div class="wrap">
			<h1><?php echo esc_html( get_admin_page_title() ); ?></h1>

			<?php $this->render_notice( $notice ); ?>

			<p>
				<?php echo esc_html__( 'Vorlagen sind vorgefertigte Formulare, aus denen Sie ein neues Formular erstellen können. Systemvorlagen werden mit dem Plugin ausgeliefert und sind schreibgeschützt.', 'oweb-event-plugin' ); ?>
			</p>

			<table class="widefat striped" style="max-width: 1000px;">
				<thead>
					<tr>
						<th><?php echo esc_html__( 'Kategorie', 'oweb-event-plugin' ); ?></th>
						<th><?php echo esc_html__( 'ID', 'oweb-event-plugin' ); ?></th>
						<th><?php echo esc_html__( 'Titel', 'oweb-event-plugin' ); ?></th>
						<th><?php echo esc_html__( 'Quelle', 'oweb-event-plugin' ); ?></th>
						<th><?php echo esc_html__( 'Aktionen', 'oweb-event-plugin' ); ?></th>
					</tr>
				</thead>
				<tbody>
					<?php if ( empty( $grouped ) ) : ?>
						<tr>
							<td colspan="5"><?php echo esc_html__( 'Noch keine Vorlagen vorhanden.', 'oweb-event-plugin' ); ?></td>
						</tr>
					<?php endif; ?>

					<?php foreach ( $grouped as $category => $items ) : ?>
						<tr>
							<td colspan="5"><strong><?php echo esc_html( $category ? $category : __( 'Ohne Kategorie', 'oweb-event-plugin' ) ); ?></strong></td>
						</tr>
						<?php foreach ( $items as $item ) : ?>
							<?php
							$id      = $item['definition']->id;
							$source  = $item['source'];
							$is_user = 'user' === $source;
							?>
							<tr>
								<td></td>
								<td><code><?php echo esc_html( $id ); ?></code></td>
								<td><?php echo esc_html( $item['definition']->title ); ?></td>
								<td>
									<?php echo $is_user ? esc_html__( 'Benutzer', 'oweb-event-plugin' ) : esc_html__( 'System', 'oweb-event-plugin' ); ?>
								</td>
								<td>
									<a href="<?php echo esc_url( admin_url( $creator_page . rawurlencode( $id ) ) ); ?>">
										<?php echo esc_html__( 'Verwenden', 'oweb-event-plugin' ); ?>
									</a>
									|
									<a href="<?php echo esc_url( wp_nonce_url( admin_url( 'admin-post.php?action=' . self::EXPORT_ACTION . '&id=' . rawurlencode( $id ) ), self::NONCE ) ); ?>">
										<?php echo esc_html__( 'Exportieren', 'oweb-event-plugin' ); ?>
									</a>
									<?php if ( $is_user ) : ?>
										|
										<a class="oweb-delete" href="<?php echo esc_url( wp_nonce_url( admin_url( 'admin-post.php?action=' . self::DELETE_ACTION . '&id=' . rawurlencode( $id ) ), self::NONCE ) ); ?>"
											onclick="return confirm('<?php echo esc_js( __( 'Vorlage wirklich löschen?', 'oweb-event-plugin' ) ); ?>');">
											<?php echo esc_html__( 'Löschen', 'oweb-event-plugin' ); ?>
										</a>
									<?php endif; ?>
								</td>
							</tr>
						<?php endforeach; ?>
					<?php endforeach; ?>
				</tbody>
			</table>

			<h2><?php echo esc_html__( 'Vorlage importieren', 'oweb-event-plugin' ); ?></h2>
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
	 * Streams a template as a JSON download.
	 */
	public function handle_export() {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'Zugriff verweigert.', 'oweb-event-plugin' ) );
		}

		check_admin_referer( self::NONCE );

		$id     = isset( $_GET['id'] ) ? sanitize_key( wp_unslash( $_GET['id'] ) ) : '';
		$source = isset( $_GET['source'] ) ? sanitize_key( wp_unslash( $_GET['source'] ) ) : '';

		$store = 'user' === $source ? oweb_get_user_template_store() : oweb_get_system_template_store();
		$json  = $store->export( $id );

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
	 * Imports a template from an uploaded JSON file into the user store.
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

		if ( oweb_get_user_template_store()->import( $json ) ) {
			$this->redirect_list( 'imported' );
		}

		$this->redirect_list( 'import_error' );
	}

	/**
	 * Deletes a user managed template. System templates are read-only.
	 */
	public function handle_delete() {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'Zugriff verweigert.', 'oweb-event-plugin' ) );
		}

		check_admin_referer( self::NONCE );

		$id = isset( $_GET['id'] ) ? sanitize_key( wp_unslash( $_GET['id'] ) ) : '';

		if ( '' !== $id && oweb_get_user_template_store()->delete( $id ) ) {
			$this->redirect_list( 'deleted' );
		}

		$this->redirect_list( 'delete_error' );
	}

	/**
	 * Renders a feedback notice for the list page.
	 *
	 * @param string $notice Notice key from the redirect query arg.
	 */
	private function render_notice( $notice ) {
		$messages = array(
			'imported'     => __( 'Vorlage wurde importiert.', 'oweb-event-plugin' ),
			'import_error' => __( 'Import fehlgeschlagen. Die Datei ist kein gültiges Vorlagen-JSON.', 'oweb-event-plugin' ),
			'deleted'      => __( 'Vorlage wurde gelöscht.', 'oweb-event-plugin' ),
			'delete_error' => __( 'Löschen fehlgeschlagen.', 'oweb-event-plugin' ),
			'export_error' => __( 'Export fehlgeschlagen: Vorlage nicht gefunden.', 'oweb-event-plugin' ),
		);

		if ( '' === $notice || ! isset( $messages[ $notice ] ) ) {
			return;
		}

		$is_error = in_array( $notice, array( 'import_error', 'delete_error', 'export_error' ), true );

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
}
