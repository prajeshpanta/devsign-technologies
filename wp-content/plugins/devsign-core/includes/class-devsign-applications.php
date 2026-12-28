<?php
/**
 * Job applications: form handling, private CV storage, statuses, emails and the admin screens.
 *
 * @package DevsignCore
 */

defined( 'ABSPATH' ) || exit;

/**
 * Applications.
 */
class Devsign_Applications {

	const TYPE         = 'ds_application';
	const MAX_SIZE     = 5242880; // CV size, 5 MB.
	const MAX_PER_HOUR = 5; // Applications per visitor.
	const MAX_ALL      = 60; // Applications per hour for the whole site.
	const MAX_EMAILS   = 60; // Emails per hour caused by the public form.
	const EXTENSIONS   = array( 'pdf', 'doc', 'docx' );

	/**
	 * Hooks.
	 */
	public static function init() {
		add_action( 'init', array( __CLASS__, 'register' ), 11 );
		add_action( 'rest_api_init', array( __CLASS__, 'route' ) );
		add_action( 'admin_post_devsign_apply', array( __CLASS__, 'fallback' ) );
		add_action( 'admin_post_nopriv_devsign_apply', array( __CLASS__, 'fallback' ) );
		add_action( 'admin_post_devsign_cv', array( __CLASS__, 'download' ) );
		add_action( 'admin_post_devsign_vacancy', array( __CLASS__, 'toggle_vacancy' ) );
		add_action( 'before_delete_post', array( __CLASS__, 'delete_file' ) );
		add_action( 'template_redirect', array( __CLASS__, 'expire_at_midnight' ) );
		add_action( 'save_post_ds_job', array( __CLASS__, 'purge' ), 20 );

		add_action( 'add_meta_boxes_' . self::TYPE, array( __CLASS__, 'meta_boxes' ) );
		add_action( 'save_post_' . self::TYPE, array( __CLASS__, 'save' ) );
		add_action( 'admin_menu', array( __CLASS__, 'menu_count' ), 99 );
		add_action( 'wp_dashboard_setup', array( __CLASS__, 'dashboard' ) );
		add_action( 'pre_get_posts', array( __CLASS__, 'filter_list' ) );
		add_action( 'restrict_manage_posts', array( __CLASS__, 'job_filter' ) );
		add_filter( 'views_edit-' . self::TYPE, array( __CLASS__, 'views' ) );
		add_filter( 'bulk_actions-edit-' . self::TYPE, array( __CLASS__, 'bulk_actions' ) );
		add_filter( 'handle_bulk_actions-edit-' . self::TYPE, array( __CLASS__, 'bulk' ), 10, 3 );
		add_filter( 'manage_' . self::TYPE . '_posts_columns', array( __CLASS__, 'columns' ) );
		add_action( 'manage_' . self::TYPE . '_posts_custom_column', array( __CLASS__, 'column' ), 10, 2 );
		add_filter( 'post_row_actions', array( __CLASS__, 'row_actions' ), 10, 2 );
		add_filter( 'display_post_states', array( __CLASS__, 'states' ), 10, 2 );
		add_filter(
			'post_date_column_status',
			static function ( $status, $post ) {
				return self::TYPE === $post->post_type ? '' : $status; // The column already says "Received".
			},
			10,
			2
		);
		add_filter( 'manage_ds_job_posts_columns', array( __CLASS__, 'job_columns' ), 20 );
		add_action( 'manage_ds_job_posts_custom_column', array( __CLASS__, 'job_column' ), 10, 2 );

		add_filter( 'wp_privacy_personal_data_exporters', array( __CLASS__, 'exporter' ) );
		add_filter( 'wp_privacy_personal_data_erasers', array( __CLASS__, 'eraser' ) );
	}

	/**
	 * Statuses in the order of the hiring process.
	 *
	 * @return array<string,string>
	 */
	public static function statuses() {
		return array(
			'new'         => __( 'New', 'devsign-core' ),
			'shortlisted' => __( 'Shortlisted', 'devsign-core' ),
			'interview'   => __( 'Interview', 'devsign-core' ),
			'selected'    => __( 'Selected', 'devsign-core' ),
			'rejected'    => __( 'Rejected', 'devsign-core' ),
		);
	}

	/**
	 * Status of an application.
	 *
	 * @param int $id Application.
	 */
	private static function status( $id ) {
		$status = get_post_meta( $id, '_app_status', true );
		return isset( self::statuses()[ $status ] ) ? $status : 'new';
	}

	/**
	 * Private storage below the Careers menu; visible to administrators only.
	 */
	public static function register() {
		register_post_type(
			self::TYPE,
			array(
				'labels'       => array(
					'name'               => __( 'Applications', 'devsign-core' ),
					'singular_name'      => __( 'Application', 'devsign-core' ),
					'edit_item'          => __( 'Application', 'devsign-core' ),
					'search_items'       => __( 'Search applications', 'devsign-core' ),
					'not_found'          => __( 'No applications yet.', 'devsign-core' ),
					'not_found_in_trash' => __( 'No applications in the Trash.', 'devsign-core' ),
				),
				'public'       => false,
				'show_ui'      => true,
				'show_in_menu' => 'edit.php?post_type=ds_job',
				'supports'     => array( '' ),
				'map_meta_cap' => false,
				'capabilities' => Devsign_Leads::capabilities(),
			)
		);
	}

	/* ---------- Public form ---------- */

	/**
	 * REST endpoint used by the enhanced form.
	 */
	public static function route() {
		register_rest_route(
			'devsign/v1',
			'/apply',
			array(
				'methods'             => 'POST',
				'permission_callback' => '__return_true', // Public form; protected by origin check, honeypot and rate limit.
				'callback'            => static function ( WP_REST_Request $request ) {
					$files  = $request->get_file_params();
					$result = self::process( $request->get_params(), isset( $files['cv'] ) ? $files['cv'] : array() );
					return is_wp_error( $result ) ? $result : rest_ensure_response( array( 'message' => self::message( 'sent' ) ) );
				},
			)
		);
	}

	/**
	 * Form submission without JavaScript.
	 */
	public static function fallback() {
		// phpcs:disable WordPress.Security.NonceVerification, WordPress.Security.ValidatedSanitizedInput -- public form on cached pages; process() checks the origin and cleans every value.
		$result = self::process( wp_unslash( $_POST ), isset( $_FILES['cv'] ) ? $_FILES['cv'] : array() );
		// phpcs:enable
		$back  = wp_get_referer() ? wp_get_referer() : home_url( '/' );
		$state = is_wp_error( $result ) ? $result->get_error_code() : 'sent';
		wp_safe_redirect( add_query_arg( 'apply', $state, remove_query_arg( 'apply', $back ) ) . '#apply' );
		exit;
	}

	/**
	 * Messages for the visitor.
	 *
	 * @param string $code State.
	 */
	public static function message( $code ) {
		$messages = array(
			'sent'    => devsign_option( 'apply_success' ),
			'invalid' => __( 'Please fill in your name, a valid email address and your phone number.', 'devsign-core' ),
			'file'    => __( 'Please attach your CV as a PDF or Word file, 5 MB at most.', 'devsign-core' ),
			'closed'  => __( 'Applications for this position are closed.', 'devsign-core' ),
			'limit'   => __( 'Too many applications were sent. Please try again later.', 'devsign-core' ),
			'failed'  => __( 'Your application could not be sent. Please email us instead.', 'devsign-core' ),
		);
		return isset( $messages[ $code ] ) ? $messages[ $code ] : '';
	}

	/**
	 * Error with the visitor message.
	 *
	 * @param string $code   State.
	 * @param int    $status HTTP status.
	 */
	private static function error( $code, $status ) {
		return new WP_Error( $code, self::message( $code ), array( 'status' => $status ) );
	}

	/**
	 * Validate, store and notify.
	 *
	 * @param array $input Unslashed input.
	 * @param array $file  Uploaded CV, as in $_FILES.
	 * @return true|WP_Error
	 */
	private static function process( $input, $file ) {
		if ( Devsign_Leads::is_foreign() ) {
			return self::error( 'failed', 403 );
		}
		// Cut before cleaning, so a huge request cannot keep the server busy.
		$get = static function ( $key, $max ) use ( $input ) {
			return isset( $input[ $key ] ) && is_string( $input[ $key ] ) ? trim( mb_substr( substr( $input[ $key ], 0, $max * 4 ), 0, $max ) ) : '';
		};
		// Honeypot: pretend success so bots do not adapt.
		if ( '' !== $get( 'website', 200 ) ) {
			return true;
		}
		$job = get_post( absint( $get( 'job', 20 ) ) );
		if ( ! $job || 'ds_job' !== $job->post_type || ! devsign_job_is_open( $job->ID ) ) {
			return self::error( 'closed', 410 );
		}
		$email = $get( 'email', 150 );
		$data  = array(
			'name'      => sanitize_text_field( $get( 'name', 120 ) ),
			'email'     => sanitize_email( $email ),
			'phone'     => trim( preg_replace( '/[^0-9+() -]/', '', $get( 'phone', 30 ) ) ),
			'portfolio' => esc_url_raw( $get( 'portfolio', 300 ), array( 'http', 'https' ) ),
			'message'   => sanitize_textarea_field( $get( 'message', 5000 ) ),
		);
		if ( '' === $data['name'] || $email !== $data['email'] || ! is_email( $email ) || strlen( preg_replace( '/\D/', '', $data['phone'] ) ) < 7 ) {
			return self::error( 'invalid', 422 );
		}
		$extension = self::check_file( $file );
		if ( ! $extension ) {
			return self::error( 'file', 422 );
		}
		if ( ! Devsign_Leads::allow( 'apply-' . Devsign_Leads::visitor(), self::MAX_PER_HOUR ) || ! Devsign_Leads::allow( 'apply-all', self::MAX_ALL ) ) {
			return self::error( 'limit', 429 );
		}

		$stored = bin2hex( random_bytes( 20 ) ) . '.cv'; // Neutral ending: the web server never runs or previews it.
		$folder = self::folder();
		if ( ! $folder || ! move_uploaded_file( $file['tmp_name'], $folder . $stored ) ) {
			return self::error( 'failed', 500 );
		}
		$id = wp_insert_post(
			wp_slash(
				array(
					'post_type'    => self::TYPE,
					'post_status'  => 'private',
					'post_title'   => $data['name'],
					'post_content' => $data['message'],
				)
			)
		);
		if ( ! $id ) {
			wp_delete_file( $folder . $stored );
			return self::error( 'failed', 500 );
		}
		$meta = array(
			'job'       => $job->ID,
			'job_title' => wp_specialchars_decode( wp_strip_all_tags( $job->post_title ), ENT_QUOTES ), // Kept when the job is deleted.
			'email'     => $data['email'],
			'phone'     => $data['phone'],
			'portfolio' => $data['portfolio'],
			'cv'        => $stored,
			'cv_type'   => $extension,
			'status'    => 'new',
		);
		foreach ( $meta as $key => $value ) {
			update_post_meta( $id, '_app_' . $key, wp_slash( $value ) );
		}

		$link = admin_url( 'post.php?action=edit&post=' . $id );
		$copy = self::named_copy( $id );
		$sent = Devsign_Leads::allow( 'apply-emails', self::MAX_EMAILS ) && self::mail(
			self::recipient(),
			/* translators: 1: job title, 2: applicant. */
			sprintf( __( 'New application for %1$s: %2$s', 'devsign-core' ), $meta['job_title'], $data['name'] ),
			sprintf(
				"%s: %s\n%s: %s\n%s: %s\n%s: %s\n%s\n\n%s\n\n%s\n%s",
				__( 'Position', 'devsign-core' ),
				$meta['job_title'],
				__( 'Name', 'devsign-core' ),
				$data['name'],
				__( 'Email', 'devsign-core' ),
				$data['email'],
				__( 'Phone', 'devsign-core' ),
				$data['phone'],
				$data['portfolio'] ? __( 'Portfolio', 'devsign-core' ) . ': ' . $data['portfolio'] : '',
				$data['message'],
				$copy ? __( 'The CV is attached. Open the application:', 'devsign-core' ) : __( 'Open the application and download the CV:', 'devsign-core' ),
				$link
			),
			$data['email'],
			$data['name'],
			$copy ? array( $copy ) : array()
		);
		if ( $copy ) {
			wp_delete_file( $copy );
			rmdir( dirname( $copy ) ); // phpcs:ignore WordPress.WP.AlternativeFunctions
		}
		update_post_meta( $id, '_app_mailed', $sent ? 1 : 0 );
		if ( devsign_option( 'apply_confirm' ) && Devsign_Leads::allow( 'apply-emails', self::MAX_EMAILS ) ) {
			self::mail_applicant( $id, self::template( 'received', $id ) );
		}

		/**
		 * Fires after an application has been stored.
		 *
		 * @param int $id Application post ID.
		 */
		do_action( 'devsign_application_created', $id );
		return true;
	}

	/**
	 * Check size, ending and the first bytes of a CV.
	 *
	 * @param array $file Entry of $_FILES.
	 * @return string Extension, empty when the file is not acceptable.
	 */
	private static function check_file( $file ) {
		if ( ! is_array( $file ) || ! isset( $file['error'], $file['tmp_name'], $file['name'] ) || is_array( $file['name'] ) || UPLOAD_ERR_OK !== $file['error'] || ! is_uploaded_file( $file['tmp_name'] ) ) {
			return '';
		}
		$size      = filesize( $file['tmp_name'] );
		$extension = strtolower( pathinfo( $file['name'], PATHINFO_EXTENSION ) );
		if ( ! $size || $size > self::MAX_SIZE || ! in_array( $extension, self::EXTENSIONS, true ) ) {
			return '';
		}
		$bytes = file_get_contents( $file['tmp_name'] ); // phpcs:ignore WordPress.WP.AlternativeFunctions -- local temporary file.
		$valid = array(
			'pdf'  => false !== strpos( substr( $bytes, 0, 1024 ), '%PDF-' ),
			'doc'  => 0 === strpos( $bytes, "\xD0\xCF\x11\xE0\xA1\xB1\x1A\xE1" ),
			'docx' => 0 === strpos( $bytes, "PK\x03\x04" ) && false !== strpos( $bytes, 'word/document' ),
		);
		return $valid[ $extension ] ? $extension : '';
	}

	/**
	 * Private folder of the CVs. The names are random and Apache/LiteSpeed refuse direct access.
	 *
	 * @return string Path with trailing slash, empty when it cannot be created.
	 */
	private static function folder() {
		$folder = trailingslashit( wp_upload_dir()['basedir'] ) . 'devsign-cv/';
		if ( ! wp_mkdir_p( $folder ) ) {
			return '';
		}
		$guards = array(
			'.htaccess' => "<IfModule mod_authz_core.c>\nRequire all denied\n</IfModule>\n<IfModule !mod_authz_core.c>\nOrder allow,deny\nDeny from all\n</IfModule>\n",
			'index.php' => "<?php // Silence is golden.\n",
		);
		foreach ( $guards as $name => $content ) {
			if ( ! file_exists( $folder . $name ) && false === file_put_contents( $folder . $name, $content ) ) { // phpcs:ignore WordPress.WP.AlternativeFunctions
				return '';
			}
		}
		return $folder;
	}

	/**
	 * Path of a stored CV.
	 *
	 * @param int $id Application.
	 * @return string Empty when missing.
	 */
	private static function file( $id ) {
		$name = (string) get_post_meta( $id, '_app_cv', true );
		$path = preg_match( '/^[a-f0-9]{40}\.cv$/', $name ) ? trailingslashit( wp_upload_dir()['basedir'] ) . 'devsign-cv/' . $name : '';
		return $path && is_file( $path ) ? $path : '';
	}

	/**
	 * Readable file name of a CV, for downloads and emails.
	 *
	 * @param int $id Application.
	 */
	private static function file_name( $id ) {
		$type = get_post_meta( $id, '_app_cv_type', true );
		return sanitize_file_name( 'CV ' . remove_accents( get_post_field( 'post_title', $id ) ) ) . '.' . ( in_array( $type, self::EXTENSIONS, true ) ? $type : 'pdf' );
	}

	/**
	 * Temporary copy with a readable name. Mail programs need the real ending to show a preview.
	 *
	 * @param int $id Application.
	 * @return string Path, empty when it cannot be made.
	 */
	private static function named_copy( $id ) {
		$source = self::file( $id );
		$folder = get_temp_dir() . 'devsign-' . bin2hex( random_bytes( 12 ) );
		if ( ! $source || ! mkdir( $folder, 0700 ) ) { // phpcs:ignore WordPress.WP.AlternativeFunctions
			return '';
		}
		$copy = $folder . '/' . self::file_name( $id );
		if ( ! copy( $source, $copy ) ) {
			rmdir( $folder ); // phpcs:ignore WordPress.WP.AlternativeFunctions
			return '';
		}
		return $copy;
	}

	/**
	 * Remove the CV together with its application.
	 *
	 * @param int $id Post.
	 */
	public static function delete_file( $id ) {
		if ( self::TYPE === get_post_type( $id ) && self::file( $id ) ) {
			wp_delete_file( self::file( $id ) );
		}
	}

	/**
	 * Address of the CV download for administrators.
	 *
	 * @param int $id Application.
	 */
	private static function download_url( $id ) {
		return wp_nonce_url( admin_url( 'admin-post.php?action=devsign_cv&id=' . $id ), 'devsign_cv_' . $id );
	}

	/**
	 * Send a CV to an administrator.
	 */
	public static function download() {
		$id = isset( $_GET['id'] ) ? absint( $_GET['id'] ) : 0;
		check_admin_referer( 'devsign_cv_' . $id );
		if ( ! current_user_can( 'manage_options' ) || self::TYPE !== get_post_type( $id ) ) {
			wp_die( esc_html__( 'You are not allowed to do this.', 'devsign-core' ), 403 );
		}
		$path = self::file( $id );
		if ( ! $path ) {
			wp_die( esc_html__( 'The CV could not be found.', 'devsign-core' ), 404 );
		}
		$type  = get_post_meta( $id, '_app_cv_type', true );
		$types = array( 'pdf' => 'application/pdf', 'doc' => 'application/msword', 'docx' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document' );
		$name  = self::file_name( $id );
		while ( ob_get_level() ) {
			ob_end_clean();
		}
		nocache_headers();
		header( 'Content-Type: ' . ( isset( $types[ $type ] ) ? $types[ $type ] : 'application/octet-stream' ) );
		header( 'Content-Disposition: attachment; filename="' . $name . '"' );
		header( 'X-Content-Type-Options: nosniff' );
		header( 'Content-Length: ' . filesize( $path ) );
		readfile( $path ); // phpcs:ignore WordPress.WP.AlternativeFunctions
		exit;
	}

	/* ---------- Emails ---------- */

	/**
	 * Where new applications are announced.
	 */
	private static function recipient() {
		foreach ( array( devsign_option( 'apply_recipient' ), devsign_option( 'form_recipient' ) ) as $email ) {
			if ( $email ) {
				return $email;
			}
		}
		return get_option( 'admin_email' );
	}

	/**
	 * Send a plain text email.
	 *
	 * @param string $to         Recipient.
	 * @param string $subject    Subject.
	 * @param string $text       Text.
	 * @param string $reply      Reply address.
	 * @param string $reply_name Reply name.
	 * @param array  $files      Paths of attachments.
	 */
	private static function mail( $to, $subject, $text, $reply, $reply_name, $files = array() ) {
		return wp_mail(
			$to,
			sprintf( '[%s] %s', wp_specialchars_decode( get_option( 'blogname' ), ENT_QUOTES ), $subject ),
			$text,
			array( 'Reply-To: ' . str_replace( array( '<', '>', ',', '"' ), '', $reply_name ) . ' <' . $reply . '>' ),
			$files
		);
	}

	/**
	 * Email text from Site Settings for one applicant.
	 *
	 * @param string $key Received or a status.
	 * @param int    $id  Application.
	 */
	private static function template( $key, $id ) {
		$text = wp_specialchars_decode( wp_strip_all_tags( (string) devsign_option( 'apply_mail_' . $key ) ), ENT_QUOTES );
		return strtr(
			$text,
			array(
				'{name}'    => get_post_field( 'post_title', $id, 'raw' ),
				'{job}'     => get_post_meta( $id, '_app_job_title', true ),
				'{company}' => wp_specialchars_decode( get_option( 'blogname' ), ENT_QUOTES ),
			)
		);
	}

	/**
	 * Write to an applicant.
	 *
	 * @param int    $id   Application.
	 * @param string $text Text.
	 */
	private static function mail_applicant( $id, $text ) {
		if ( '' === trim( $text ) ) {
			return false;
		}
		/* translators: %s: job title. */
		$subject = sprintf( __( 'Your application for %s', 'devsign-core' ), get_post_meta( $id, '_app_job_title', true ) );
		return self::mail( get_post_meta( $id, '_app_email', true ), $subject, $text, self::recipient(), get_option( 'blogname' ) );
	}

	/* ---------- One application ---------- */

	/**
	 * Boxes of the detail screen.
	 */
	public static function meta_boxes() {
		remove_meta_box( 'submitdiv', self::TYPE, 'side' );
		remove_meta_box( 'slugdiv', self::TYPE, 'normal' );
		add_meta_box( 'ds-app', __( 'Applicant', 'devsign-core' ), array( __CLASS__, 'box_applicant' ), self::TYPE, 'normal', 'high' );
		add_meta_box( 'ds-app-status', __( 'Status', 'devsign-core' ), array( __CLASS__, 'box_status' ), self::TYPE, 'side', 'high' );
	}

	/**
	 * Applicant details.
	 *
	 * @param WP_Post $post Application.
	 */
	public static function box_applicant( $post ) {
		$get   = static function ( $key ) use ( $post ) {
			return (string) get_post_meta( $post->ID, '_app_' . $key, true );
		};
		$job   = (int) $get( 'job' );
		$rows  = array(
			__( 'Name', 'devsign-core' )      => '<strong>' . esc_html( $post->post_title ) . '</strong>',
			__( 'Position', 'devsign-core' )  => get_post( $job ) ? '<a href="' . esc_url( get_edit_post_link( $job ) ) . '">' . esc_html( $get( 'job_title' ) ) . '</a>' : esc_html( $get( 'job_title' ) ),
			__( 'Email', 'devsign-core' )     => '<a href="' . esc_url( 'mailto:' . $get( 'email' ) ) . '">' . esc_html( $get( 'email' ) ) . '</a>',
			__( 'Phone', 'devsign-core' )     => '<a href="' . esc_url( devsign_tel( $get( 'phone' ) ) ) . '">' . esc_html( $get( 'phone' ) ) . '</a>',
			__( 'Portfolio', 'devsign-core' ) => $get( 'portfolio' ) ? '<a href="' . esc_url( $get( 'portfolio' ) ) . '" target="_blank" rel="noopener noreferrer">' . esc_html( $get( 'portfolio' ) ) . '</a>' : '—',
			__( 'Received', 'devsign-core' )  => esc_html( get_the_date( '', $post ) . ' ' . get_the_time( '', $post ) ),
			__( 'CV', 'devsign-core' )        => self::file( $post->ID ) ? '<a class="button button-primary" href="' . esc_url( self::download_url( $post->ID ) ) . '">' . esc_html( sprintf( /* translators: %s: file type. */ __( 'Download CV (%s)', 'devsign-core' ), strtoupper( $get( 'cv_type' ) ) ) ) . '</a>' : esc_html__( 'The CV could not be found.', 'devsign-core' ),
			__( 'Message', 'devsign-core' )   => $post->post_content ? wp_kses_post( wpautop( esc_html( $post->post_content ) ) ) : '—',
		);
		echo '<div class="ds-app">';
		foreach ( $rows as $label => $html ) {
			echo '<div class="ds-field"><span class="ds-field__label">' . esc_html( $label ) . '</span><div class="ds-field__control ds-app__value">' . $html . '</div></div>'; // phpcs:ignore WordPress.Security.EscapeOutput -- escaped above.
		}
		echo '<div class="ds-field"><label class="ds-field__label" for="ds-app-notes">' . esc_html__( 'Private notes', 'devsign-core' ) . '</label><div class="ds-field__control"><textarea id="ds-app-notes" name="ds_app[notes]" rows="4" class="large-text">' . esc_textarea( $get( 'notes' ) ) . '</textarea><p class="description">' . esc_html__( 'Only administrators see them.', 'devsign-core' ) . '</p></div></div></div>';
	}

	/**
	 * Status, message to the applicant and history.
	 *
	 * @param WP_Post $post Application.
	 */
	public static function box_status( $post ) {
		$current   = self::status( $post->ID );
		$templates = array();
		wp_nonce_field( 'devsign_app', 'devsign_app_nonce' );
		echo '<p><label class="screen-reader-text" for="ds-app-status-select">' . esc_html__( 'Status', 'devsign-core' ) . '</label><select id="ds-app-status-select" name="ds_app[status]" class="widefat">';
		foreach ( self::statuses() as $key => $label ) {
			$templates[ $key ] = 'new' === $key ? '' : self::template( $key, $post->ID );
			printf( '<option value="%s"%s>%s</option>', esc_attr( $key ), selected( $current, $key, false ), esc_html( $label ) );
		}
		echo '</select></p><p><label><input type="checkbox" name="ds_app[email]" value="1" data-ds-app-email> ' . esc_html__( 'Email the applicant', 'devsign-core' ) . '</label></p>';
		echo '<div data-ds-app-message="' . esc_attr( wp_json_encode( $templates ) ) . '"><p><label for="ds-app-message">' . esc_html__( 'Message', 'devsign-core' ) . '</label><textarea id="ds-app-message" name="ds_app[message]" rows="11" class="widefat">' . esc_textarea( $templates[ $current ] ) . '</textarea></p><p class="description">' . esc_html__( 'You can change the text before sending it. The standard texts are in Site Settings → Careers.', 'devsign-core' ) . '</p></div>';
		echo '<p class="ds-app__save"><button type="submit" class="button button-primary button-large">' . esc_html__( 'Save', 'devsign-core' ) . '</button> <a class="button-link-delete" href="' . esc_url( get_delete_post_link( $post->ID ) ) . '">' . esc_html__( 'Move to Trash', 'devsign-core' ) . '</a></p>';
		$log = (array) get_post_meta( $post->ID, '_app_log', true );
		if ( array_filter( $log ) ) {
			echo '<h4>' . esc_html__( 'History', 'devsign-core' ) . '</h4><ul class="ds-app__log">';
			foreach ( array_reverse( array_filter( $log ) ) as $entry ) {
				echo '<li><strong>' . esc_html( $entry['text'] ) . '</strong><br>' . esc_html( wp_date( get_option( 'date_format' ) . ' ' . get_option( 'time_format' ), $entry['time'] ) . ( $entry['user'] ? ', ' . $entry['user'] : '' ) ) . '</li>';
			}
			echo '</ul>';
		}
	}

	/**
	 * Save the detail screen.
	 *
	 * @param int $id Application.
	 */
	public static function save( $id ) {
		if ( ! isset( $_POST['devsign_app_nonce'], $_POST['ds_app'] ) || ! wp_verify_nonce( sanitize_key( $_POST['devsign_app_nonce'] ), 'devsign_app' ) || ! current_user_can( 'manage_options' ) || ! isset( $_POST['post_ID'] ) || (int) $_POST['post_ID'] !== (int) $id ) {
			return;
		}
		$data = (array) wp_unslash( $_POST['ds_app'] ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput -- sanitised below.
		$text = static function ( $key ) use ( $data ) {
			return isset( $data[ $key ] ) && is_string( $data[ $key ] ) ? sanitize_textarea_field( $data[ $key ] ) : '';
		};
		update_post_meta( $id, '_app_notes', wp_slash( $text( 'notes' ) ) );
		self::set_status( $id, $text( 'status' ) );
		if ( ! empty( $data['email'] ) && '' !== $text( 'message' ) ) {
			$sent = self::mail_applicant( $id, $text( 'message' ) );
			self::log( $id, $sent ? __( 'Email sent to the applicant', 'devsign-core' ) : __( 'Email could not be sent', 'devsign-core' ) );
		}
	}

	/**
	 * Change the status and remember it in the history.
	 *
	 * @param int    $id     Application.
	 * @param string $status Status.
	 */
	private static function set_status( $id, $status ) {
		if ( isset( self::statuses()[ $status ] ) && self::status( $id ) !== $status ) {
			update_post_meta( $id, '_app_status', $status );
			self::log( $id, self::statuses()[ $status ] );
		}
	}

	/**
	 * Add a line to the history.
	 *
	 * @param int    $id   Application.
	 * @param string $text Text.
	 */
	private static function log( $id, $text ) {
		$log   = array_filter( (array) get_post_meta( $id, '_app_log', true ) );
		$log[] = array( 'time' => time(), 'text' => $text, 'user' => wp_get_current_user()->display_name );
		update_post_meta( $id, '_app_log', wp_slash( array_slice( $log, -50 ) ) );
	}

	/* ---------- List of applications ---------- */

	/**
	 * Number of applications per status, without the Trash.
	 *
	 * @return array<string,int>
	 */
	private static function counts() {
		global $wpdb;
		$rows   = $wpdb->get_results( $wpdb->prepare( "SELECT m.meta_value AS status, COUNT(*) AS total FROM {$wpdb->posts} p JOIN {$wpdb->postmeta} m ON m.post_id = p.ID AND m.meta_key = '_app_status' WHERE p.post_type = %s AND p.post_status = 'private' GROUP BY m.meta_value", self::TYPE ), OBJECT_K ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
		$counts = array();
		foreach ( self::statuses() as $key => $label ) {
			$counts[ $key ] = isset( $rows[ $key ] ) ? (int) $rows[ $key ]->total : 0;
		}
		return $counts;
	}

	/**
	 * Address of the list, optionally filtered.
	 *
	 * @param array $args Query arguments.
	 */
	private static function list_url( $args = array() ) {
		return add_query_arg( array( 'post_type' => self::TYPE ) + $args, admin_url( 'edit.php' ) );
	}

	/**
	 * Requested filter value.
	 *
	 * @param string $key Query argument.
	 */
	private static function requested( $key ) {
		return isset( $_GET[ $key ] ) ? sanitize_key( $_GET[ $key ] ) : ''; // phpcs:ignore WordPress.Security.NonceVerification -- read-only filter.
	}

	/**
	 * Number of new applications in the menu.
	 */
	public static function menu_count() {
		global $menu, $submenu;
		$new = current_user_can( 'manage_options' ) ? self::counts()['new'] : 0;
		if ( ! $new ) {
			return;
		}
		$bubble = ' <span class="awaiting-mod"><span class="pending-count">' . (int) $new . '</span></span>';
		$parent = 'edit.php?post_type=ds_job';
		foreach ( (array) $menu as $i => $item ) {
			if ( $parent === $item[2] ) {
				$menu[ $i ][0] .= $bubble; // phpcs:ignore WordPress.WP.GlobalVariablesOverride
			}
		}
		foreach ( isset( $submenu[ $parent ] ) ? $submenu[ $parent ] : array() as $i => $item ) {
			if ( 'edit.php?post_type=' . self::TYPE === $item[2] ) {
				$submenu[ $parent ][ $i ][0] .= $bubble; // phpcs:ignore WordPress.WP.GlobalVariablesOverride
			}
		}
	}

	/**
	 * Status links above the list.
	 *
	 * @param array $views Default links.
	 */
	public static function views( $views ) {
		$counts  = self::counts();
		$current = self::requested( 'app_status' );
		$trash   = isset( $views['trash'] ) ? array( 'trash' => $views['trash'] ) : array();
		$links   = array();
		foreach ( array( '' => __( 'All', 'devsign-core' ) ) + self::statuses() as $key => $label ) {
			$links[ $key ? $key : 'all' ] = sprintf(
				'<a href="%s"%s>%s <span class="count">(%d)</span></a>',
				esc_url( self::list_url( $key ? array( 'app_status' => $key ) : array() ) ),
				$key === $current && 'trash' !== self::requested( 'post_status' ) ? ' class="current" aria-current="page"' : '',
				esc_html( $label ),
				$key ? $counts[ $key ] : array_sum( $counts )
			);
		}
		return $links + $trash;
	}

	/**
	 * Drop-down with the jobs.
	 *
	 * @param string $type Post type.
	 */
	public static function job_filter( $type ) {
		if ( self::TYPE !== $type ) {
			return;
		}
		$current = absint( self::requested( 'app_job' ) );
		echo '<label class="screen-reader-text" for="ds-app-job">' . esc_html__( 'Filter by position', 'devsign-core' ) . '</label><select id="ds-app-job" name="app_job"><option value="">' . esc_html__( 'All positions', 'devsign-core' ) . '</option>';
		foreach ( get_posts( array( 'post_type' => 'ds_job', 'post_status' => array( 'publish', 'draft', 'private', 'pending', 'future' ), 'numberposts' => -1, 'orderby' => 'title', 'order' => 'ASC' ) ) as $job ) {
			printf( '<option value="%d"%s>%s</option>', (int) $job->ID, selected( $current, $job->ID, false ), esc_html( $job->post_title ) );
		}
		echo '</select>';
		if ( self::requested( 'app_status' ) ) {
			echo '<input type="hidden" name="app_status" value="' . esc_attr( self::requested( 'app_status' ) ) . '">';
		}
	}

	/**
	 * Apply the filters.
	 *
	 * @param WP_Query $query Query.
	 */
	public static function filter_list( $query ) {
		if ( ! is_admin() || ! $query->is_main_query() || self::TYPE !== $query->get( 'post_type' ) ) {
			return;
		}
		$meta = array();
		if ( isset( self::statuses()[ self::requested( 'app_status' ) ] ) ) {
			$meta[] = array( 'key' => '_app_status', 'value' => self::requested( 'app_status' ) );
		}
		if ( absint( self::requested( 'app_job' ) ) ) {
			$meta[] = array( 'key' => '_app_job', 'value' => absint( self::requested( 'app_job' ) ) );
		}
		if ( $meta ) {
			$query->set( 'meta_query', $meta );
		}
	}

	/**
	 * Bulk actions.
	 *
	 * @param array $actions Actions.
	 */
	public static function bulk_actions( $actions ) {
		unset( $actions['edit'] );
		if ( 'trash' === self::requested( 'post_status' ) ) {
			return $actions;
		}
		foreach ( self::statuses() as $key => $label ) {
			/* translators: %s: status. */
			$actions[ 'ds_' . $key ] = sprintf( __( 'Mark as %s', 'devsign-core' ), $label );
		}
		return $actions;
	}

	/**
	 * Run a bulk action.
	 *
	 * @param string $url    Return address.
	 * @param string $action Action.
	 * @param int[]  $ids    Applications.
	 */
	public static function bulk( $url, $action, $ids ) {
		if ( 0 === strpos( $action, 'ds_' ) && current_user_can( 'manage_options' ) ) {
			foreach ( $ids as $id ) {
				if ( self::TYPE === get_post_type( $id ) ) {
					self::set_status( (int) $id, substr( $action, 3 ) );
				}
			}
		}
		return $url;
	}

	/**
	 * List columns.
	 */
	public static function columns() {
		return array(
			'cb'         => '<input type="checkbox">',
			'title'      => __( 'Name', 'devsign-core' ),
			'app_status' => __( 'Status', 'devsign-core' ),
			'app_job'    => __( 'Position', 'devsign-core' ),
			'app_reach'  => __( 'Contact', 'devsign-core' ),
			'app_cv'     => __( 'CV', 'devsign-core' ),
			'date'       => __( 'Received', 'devsign-core' ),
		);
	}

	/**
	 * Coloured status.
	 *
	 * @param string $status Status.
	 */
	private static function badge( $status ) {
		return '<span class="ds-badge ds-badge--' . esc_attr( $status ) . '">' . esc_html( self::statuses()[ $status ] ) . '</span>';
	}

	/**
	 * Column output.
	 *
	 * @param string $column Column.
	 * @param int    $id     Application.
	 */
	public static function column( $column, $id ) {
		switch ( $column ) {
			case 'app_status':
				echo self::badge( self::status( $id ) ); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped in helper.
				if ( ! get_post_meta( $id, '_app_mailed', true ) ) {
					echo '<br><small>' . esc_html__( 'Notification email failed', 'devsign-core' ) . '</small>';
				}
				break;
			case 'app_job':
				echo esc_html( get_post_meta( $id, '_app_job_title', true ) );
				break;
			case 'app_reach':
				echo esc_html( get_post_meta( $id, '_app_email', true ) ) . '<br>' . esc_html( get_post_meta( $id, '_app_phone', true ) );
				break;
			case 'app_cv':
				if ( self::file( $id ) ) {
					echo '<a href="' . esc_url( self::download_url( $id ) ) . '">' . esc_html__( 'Download', 'devsign-core' ) . '</a>';
				}
				break;
		}
	}

	/**
	 * Links below the names. Quick Edit has nothing to edit here.
	 *
	 * @param array   $actions Links.
	 * @param WP_Post $post    Post.
	 */
	public static function row_actions( $actions, $post ) {
		if ( self::TYPE === $post->post_type ) {
			unset( $actions['inline hide-if-no-js'] );
		} elseif ( 'ds_job' === $post->post_type && 'publish' === $post->post_status && current_user_can( 'edit_post', $post->ID ) ) {
			$closed                = 'closed' === devsign_meta( 'vacancy', $post->ID );
			$actions['ds_vacancy'] = '<a href="' . esc_url( wp_nonce_url( admin_url( 'admin-post.php?action=devsign_vacancy&id=' . $post->ID ), 'devsign_vacancy_' . $post->ID ) ) . '">' . ( $closed ? esc_html__( 'Open vacancy', 'devsign-core' ) : esc_html__( 'Close vacancy', 'devsign-core' ) ) . '</a>';
		}
		return $actions;
	}

	/**
	 * "Private" beside every name would say nothing.
	 *
	 * @param array   $states States.
	 * @param WP_Post $post   Post.
	 */
	public static function states( $states, $post ) {
		return self::TYPE === $post->post_type ? array() : $states;
	}

	/* ---------- Job openings ---------- */

	/**
	 * Open or close a vacancy from the list.
	 */
	public static function toggle_vacancy() {
		$id = isset( $_GET['id'] ) ? absint( $_GET['id'] ) : 0;
		check_admin_referer( 'devsign_vacancy_' . $id );
		if ( 'ds_job' !== get_post_type( $id ) || ! current_user_can( 'edit_post', $id ) ) {
			wp_die( esc_html__( 'You are not allowed to do this.', 'devsign-core' ), 403 );
		}
		update_post_meta( $id, '_devsign_vacancy', 'closed' === devsign_meta( 'vacancy', $id ) ? 'open' : 'closed' );
		self::purge( $id );
		wp_safe_redirect( wp_get_referer() ? wp_get_referer() : admin_url( 'edit.php?post_type=ds_job' ) );
		exit;
	}

	/**
	 * Clear the cached job pages.
	 *
	 * @param int $id Job.
	 */
	public static function purge( $id ) {
		do_action( 'litespeed_purge_post', $id );
		do_action( 'litespeed_purge_posttype', 'ds_job' );
	}

	/**
	 * Cached job pages must not outlive a deadline.
	 */
	public static function expire_at_midnight() {
		if ( is_singular( 'ds_job' ) || is_post_type_archive( 'ds_job' ) ) {
			$midnight = new DateTime( 'tomorrow', wp_timezone() );
			do_action( 'litespeed_control_set_ttl', max( 60, $midnight->getTimestamp() - time() ) );
		}
	}

	/**
	 * Columns of the job list.
	 *
	 * @param array $columns Columns.
	 */
	public static function job_columns( $columns ) {
		$date = isset( $columns['date'] ) ? array( 'date' => $columns['date'] ) : array();
		unset( $columns['ds_icon'], $columns['date'] );
		return $columns + array(
			'job_state'    => __( 'Vacancy', 'devsign-core' ),
			'job_type'     => __( 'Job type', 'devsign-core' ),
			'job_location' => __( 'Location', 'devsign-core' ),
			'job_deadline' => __( 'Apply by', 'devsign-core' ),
			'job_apps'     => __( 'Applications', 'devsign-core' ),
		) + $date;
	}

	/**
	 * Column output of the job list.
	 *
	 * @param string $column Column.
	 * @param int    $id     Job.
	 */
	public static function job_column( $column, $id ) {
		switch ( $column ) {
			case 'job_state':
				$open = devsign_job_is_open( $id );
				if ( 'publish' !== get_post_status( $id ) ) {
					echo '—';
					break;
				}
				$label = $open ? __( 'Open', 'devsign-core' ) : ( 'closed' === devsign_meta( 'vacancy', $id ) ? __( 'Closed', 'devsign-core' ) : __( 'Deadline passed', 'devsign-core' ) );
				echo '<span class="ds-badge ds-badge--' . ( $open ? 'selected' : 'rejected' ) . '">' . esc_html( $label ) . '</span>';
				break;
			case 'job_type':
				echo esc_html( devsign_job_type( $id ) );
				break;
			case 'job_location':
				echo esc_html( devsign_meta( 'location', $id ) );
				break;
			case 'job_deadline':
				$deadline = devsign_meta( 'deadline', $id );
				echo $deadline ? esc_html( date_i18n( get_option( 'date_format' ), strtotime( $deadline ) ) ) : '—';
				break;
			case 'job_apps':
				if ( current_user_can( 'manage_options' ) ) {
					$total = count( get_posts( array( 'post_type' => self::TYPE, 'post_status' => 'private', 'numberposts' => -1, 'fields' => 'ids', 'meta_key' => '_app_job', 'meta_value' => $id ) ) ); // phpcs:ignore WordPress.DB.SlowDBQuery
					echo $total ? '<a href="' . esc_url( self::list_url( array( 'app_job' => $id ) ) ) . '">' . (int) $total . '</a>' : '0';
				}
				break;
		}
	}

	/* ---------- Dashboard ---------- */

	/**
	 * Box on the WordPress dashboard.
	 */
	public static function dashboard() {
		if ( current_user_can( 'manage_options' ) ) {
			wp_add_dashboard_widget( 'devsign-applications', __( 'Job applications', 'devsign-core' ), array( __CLASS__, 'widget' ) );
		}
	}

	/**
	 * Content of the dashboard box.
	 */
	public static function widget() {
		$jobs = devsign_items( 'ds_job' );
		$open = count( array_filter( wp_list_pluck( $jobs, 'ID' ), 'devsign_job_is_open' ) );
		/* translators: %d: number of vacancies. */
		echo '<p><a href="' . esc_url( admin_url( 'edit.php?post_type=ds_job' ) ) . '">' . esc_html( sprintf( _n( '%d open vacancy', '%d open vacancies', $open, 'devsign-core' ), $open ) ) . '</a></p><ul class="ds-app__counts">';
		foreach ( self::counts() as $status => $total ) {
			echo '<li><a href="' . esc_url( self::list_url( array( 'app_status' => $status ) ) ) . '"><strong>' . (int) $total . '</strong>' . self::badge( $status ) . '</a></li>'; // phpcs:ignore WordPress.Security.EscapeOutput -- escaped in helper.
		}
		echo '</ul>';
		$latest = get_posts( array( 'post_type' => self::TYPE, 'post_status' => 'private', 'numberposts' => 5 ) );
		if ( ! $latest ) {
			echo '<p>' . esc_html__( 'No applications yet.', 'devsign-core' ) . '</p>';
			return;
		}
		echo '<ul class="ds-app__latest">';
		foreach ( $latest as $post ) {
			echo '<li><a href="' . esc_url( get_edit_post_link( $post->ID ) ) . '">' . esc_html( $post->post_title ) . '</a><span>' . esc_html( get_post_meta( $post->ID, '_app_job_title', true ) . ', ' . get_the_date( '', $post ) ) . '</span></li>';
		}
		echo '</ul>';
	}

	/* ---------- Privacy ---------- */

	/**
	 * Applications by email address.
	 *
	 * @param string $email Email.
	 */
	private static function by_email( $email ) {
		return get_posts( array( 'post_type' => self::TYPE, 'post_status' => array( 'private', 'trash' ), 'numberposts' => -1, 'meta_key' => '_app_email', 'meta_value' => $email ) ); // phpcs:ignore WordPress.DB.SlowDBQuery
	}

	/**
	 * WordPress privacy export.
	 *
	 * @param array $items Exporters.
	 */
	public static function exporter( $items ) {
		$items['devsign-applications'] = array(
			'exporter_friendly_name' => __( 'Job applications', 'devsign-core' ),
			'callback'               => static function ( $email ) {
				$out = array();
				foreach ( self::by_email( $email ) as $post ) {
					$data = array(
						array( 'name' => __( 'Name', 'devsign-core' ), 'value' => $post->post_title ),
						array( 'name' => __( 'Date', 'devsign-core' ), 'value' => $post->post_date ),
						array( 'name' => __( 'Message', 'devsign-core' ), 'value' => $post->post_content ),
					);
					foreach ( array( 'job_title' => __( 'Position', 'devsign-core' ), 'phone' => __( 'Phone', 'devsign-core' ), 'portfolio' => __( 'Portfolio', 'devsign-core' ) ) as $key => $label ) {
						$data[] = array( 'name' => $label, 'value' => get_post_meta( $post->ID, '_app_' . $key, true ) );
					}
					$out[] = array( 'group_id' => 'devsign-applications', 'group_label' => __( 'Job applications', 'devsign-core' ), 'item_id' => 'application-' . $post->ID, 'data' => $data );
				}
				return array( 'data' => $out, 'done' => true );
			},
		);
		return $items;
	}

	/**
	 * WordPress privacy erasure. Deleting an application also deletes its CV.
	 *
	 * @param array $items Erasers.
	 */
	public static function eraser( $items ) {
		$items['devsign-applications'] = array(
			'eraser_friendly_name' => __( 'Job applications', 'devsign-core' ),
			'callback'             => static function ( $email ) {
				$posts = self::by_email( $email );
				foreach ( $posts as $post ) {
					wp_delete_post( $post->ID, true );
				}
				return array( 'items_removed' => count( $posts ), 'items_retained' => false, 'messages' => array(), 'done' => true );
			},
		);
		return $items;
	}
}
