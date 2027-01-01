<?php
/**
 * Small schema-driven field engine shared by the settings screen and meta boxes.
 *
 * @package DevsignCore
 */

defined( 'ABSPATH' ) || exit;

/**
 * Field rendering and sanitising.
 */
class Devsign_Fields {

	/**
	 * Hooks.
	 */
	public static function init() {
		add_action( 'admin_enqueue_scripts', array( __CLASS__, 'assets' ) );
	}

	/**
	 * Load admin assets only on screens that use the fields.
	 *
	 * @param string $hook Screen hook.
	 */
	public static function assets( $hook ) {
		$screen = get_current_screen();
		$ours   = $screen && ( isset( devsign_post_types()[ $screen->post_type ] ) || Devsign_Applications::TYPE === $screen->post_type || 'dashboard' === $screen->id || false !== strpos( $hook, 'devsign' ) );
		if ( ! $ours ) {
			return;
		}
		wp_enqueue_media();
		wp_enqueue_style( 'devsign-admin', DEVSIGN_CORE_URL . 'assets/admin.css', array(), DEVSIGN_CORE_VERSION );
		wp_enqueue_script( 'devsign-admin', DEVSIGN_CORE_URL . 'assets/admin.js', array( 'jquery', 'jquery-ui-sortable' ), DEVSIGN_CORE_VERSION, true );
		$icons = array();
		foreach ( devsign_icons() as $name => $icon ) {
			$icons[ $name ] = array(
				'label' => $icon['label'],
				'group' => $icon['group'],
				'svg'   => devsign_icon( $name ),
			);
		}
		wp_localize_script(
			'devsign-admin',
			'devsignAdmin',
			array(
				'icons'   => $icons,
				'ajax'    => admin_url( 'admin-ajax.php' ),
				'nonce'   => wp_create_nonce( 'devsign_order' ),
				'strings' => array(
					'choose' => __( 'Choose image', 'devsign-core' ),
					'photos' => __( 'Choose photos', 'devsign-core' ),
					'video'  => __( 'Choose video', 'devsign-core' ),
					'delete' => __( 'Remove photo', 'devsign-core' ),
					'use'    => __( 'Use this image', 'devsign-core' ),
					'search' => __( 'Search icons…', 'devsign-core' ),
					'none'   => __( 'No icon', 'devsign-core' ),
					'close'  => __( 'Close', 'devsign-core' ),
					'remove' => __( 'Remove this item?', 'devsign-core' ),
					'failed' => __( 'The new order could not be saved. Reload and try again.', 'devsign-core' ),
				),
			)
		);
	}

	/**
	 * Render a labelled field.
	 *
	 * @param string $name  Input name.
	 * @param array  $field Field schema.
	 * @param mixed  $value Value.
	 */
	public static function row( $name, $field, $value ) {
		$id    = self::id( $name );
		$group = in_array( $field['type'], array( 'repeater', 'icon', 'image', 'video', 'gallery' ), true );
		echo '<div class="ds-field ds-field--' . esc_attr( $field['type'] ) . '">';
		if ( $group ) {
			echo '<span class="ds-field__label">' . esc_html( $field['label'] ) . '</span>';
		} else {
			echo '<label class="ds-field__label" for="' . esc_attr( $id ) . '">' . esc_html( $field['label'] ) . '</label>';
		}
		echo '<div class="ds-field__control">';
		self::control( $name, $field, $value );
		if ( ! empty( $field['help'] ) ) {
			echo '<p class="description">' . esc_html( $field['help'] ) . '</p>';
		}
		echo '</div></div>';
	}

	/**
	 * DOM id for an input name.
	 *
	 * @param string $name Name.
	 */
	private static function id( $name ) {
		return 'ds-' . trim( preg_replace( '/[^a-z0-9_]+/i', '-', $name ), '-' );
	}

	/**
	 * Render the bare control.
	 *
	 * @param string $name  Input name.
	 * @param array  $field Field schema.
	 * @param mixed  $value Value.
	 */
	public static function control( $name, $field, $value ) {
		$id = self::id( $name );
		switch ( $field['type'] ) {
			case 'textarea':
			case 'map':
				printf( '<textarea id="%s" name="%s" rows="%d" class="large-text">%s</textarea>', esc_attr( $id ), esc_attr( $name ), isset( $field['rows'] ) ? (int) $field['rows'] : 3, esc_textarea( $value ) );
				break;
			case 'select':
				printf( '<select id="%s" name="%s">', esc_attr( $id ), esc_attr( $name ) );
				foreach ( $field['options'] as $key => $label ) {
					printf( '<option value="%s"%s>%s</option>', esc_attr( $key ), selected( (string) $value, (string) $key, false ), esc_html( $label ) );
				}
				echo '</select>';
				break;
			case 'toggle':
				printf( '<input type="hidden" name="%1$s" value="0"><input type="checkbox" id="%2$s" name="%1$s" value="1"%3$s>', esc_attr( $name ), esc_attr( $id ), checked( (bool) $value, true, false ) );
				break;
			case 'image':
				$src = $value ? wp_get_attachment_image_url( (int) $value, 'medium' ) : '';
				printf(
					'<div class="ds-image" data-ds-image><input type="hidden" name="%s" value="%s"><span class="ds-image__preview">%s</span><button type="button" class="button" data-ds-pick>%s</button> <button type="button" class="button-link button-link-delete" data-ds-clear%s>%s</button></div>',
					esc_attr( $name ),
					esc_attr( $value ? (int) $value : '' ),
					$src ? '<img src="' . esc_url( $src ) . '" alt="">' : '',
					esc_html__( 'Choose image', 'devsign-core' ),
					$src ? '' : ' hidden',
					esc_html__( 'Remove', 'devsign-core' )
				);
				break;
			case 'video':
				$file = $value ? get_attached_file( (int) $value ) : '';
				printf(
					'<div class="ds-image" data-ds-image="video"><input type="hidden" name="%s" value="%s"><span class="ds-image__preview">%s</span><button type="button" class="button" data-ds-pick>%s</button> <button type="button" class="button-link button-link-delete" data-ds-clear%s>%s</button></div>',
					esc_attr( $name ),
					esc_attr( $value ? (int) $value : '' ),
					$file ? '<code>' . esc_html( wp_basename( $file ) ) . '</code>' : '',
					esc_html__( 'Choose video', 'devsign-core' ),
					$value ? '' : ' hidden',
					esc_html__( 'Remove', 'devsign-core' )
				);
				break;
			case 'gallery':
				printf( '<div class="ds-gallery" data-ds-gallery><input type="hidden" name="%s" value="%s"><ul class="ds-gallery__list">', esc_attr( $name ), esc_attr( $value ) );
				foreach ( wp_parse_id_list( $value ) as $image ) {
					printf( '<li data-id="%d">%s<button type="button" aria-label="%s">&times;</button></li>', (int) $image, wp_get_attachment_image( $image, 'thumbnail', false, array( 'alt' => '' ) ), esc_attr__( 'Remove photo', 'devsign-core' ) );
				}
				echo '</ul><button type="button" class="button" data-ds-photos>' . esc_html__( 'Choose photos', 'devsign-core' ) . '</button></div>';
				break;
			case 'icon':
				$icons = devsign_icons();
				$auto  = ! $value && ! empty( $field['auto'] ) && isset( $icons[ $field['auto'] ] ) ? $field['auto'] : '';
				/* translators: %s: icon name. */
				$empty = $auto ? sprintf( __( 'Automatic: %s', 'devsign-core' ), $icons[ $auto ]['label'] ) : __( 'Choose icon', 'devsign-core' );
				printf(
					'<div class="ds-iconpick" data-ds-icon><input type="hidden" name="%s" value="%s"><button type="button" class="button ds-iconpick__btn" data-ds-icon-open><span class="ds-iconpick__preview">%s</span><span class="ds-iconpick__name">%s</span></button></div>',
					esc_attr( $name ),
					esc_attr( $value ),
					devsign_icon( $value ? (string) $value : $auto ), // phpcs:ignore WordPress.Security.EscapeOutput
					esc_html( isset( $icons[ $value ] ) ? $icons[ $value ]['label'] : $empty )
				);
				break;
			case 'repeater':
				self::repeater( $name, $field, is_array( $value ) ? $value : array() );
				break;
			default:
				$type = in_array( $field['type'], array( 'number', 'email', 'color', 'date' ), true ) ? $field['type'] : 'text';
				printf(
					'<input type="%s" id="%s" name="%s" value="%s" class="%s"%s>',
					esc_attr( $type ),
					esc_attr( $id ),
					esc_attr( $name ),
					esc_attr( $value ),
					'text' === $type || 'email' === $type ? 'regular-text' : '',
					'number' === $type ? ' step="any" min="0"' : ''
				);
		}
	}

	/**
	 * Render a sortable repeater.
	 *
	 * @param string $name  Input name.
	 * @param array  $field Schema.
	 * @param array  $rows  Rows.
	 */
	private static function repeater( $name, $field, $rows ) {
		echo '<div class="ds-repeater" data-ds-repeater>';
		// Marker so that removing every row still saves an empty list.
		printf( '<input type="hidden" name="%s[__present]" value="1">', esc_attr( $name ) );
		echo '<div class="ds-repeater__rows" data-ds-rows>';
		foreach ( array_values( $rows ) as $i => $row ) {
			self::repeater_row( $name . '[' . $i . ']', $field, $row );
		}
		echo '</div><template data-ds-template>';
		self::repeater_row( $name . '[__i__]', $field, array() );
		echo '</template><button type="button" class="button" data-ds-add>' . esc_html__( 'Add item', 'devsign-core' ) . '</button></div>';
	}

	/**
	 * One repeater row.
	 *
	 * @param string $name  Row name prefix.
	 * @param array  $field Schema.
	 * @param array  $row   Values.
	 */
	private static function repeater_row( $name, $field, $row ) {
		echo '<div class="ds-row" data-ds-row><span class="ds-row__handle dashicons dashicons-move" title="' . esc_attr__( 'Drag to reorder', 'devsign-core' ) . '"></span><div class="ds-row__fields">';
		foreach ( $field['fields'] as $key => $sub ) {
			$value = isset( $row[ $key ] ) ? $row[ $key ] : ( isset( $sub['default'] ) ? $sub['default'] : '' );
			self::row( $name . '[' . $key . ']', $sub, $value );
		}
		echo '</div><div class="ds-row__actions">';
		printf( '<button type="button" class="button-link" data-ds-up aria-label="%s">&uarr;</button>', esc_attr__( 'Move up', 'devsign-core' ) );
		printf( '<button type="button" class="button-link" data-ds-down aria-label="%s">&darr;</button>', esc_attr__( 'Move down', 'devsign-core' ) );
		printf( '<button type="button" class="button-link button-link-delete" data-ds-remove>%s</button>', esc_html__( 'Remove', 'devsign-core' ) );
		echo '</div></div>';
	}

	/**
	 * Sanitise a submitted (already unslashed) value.
	 *
	 * @param array $field Schema.
	 * @param mixed $value Raw value.
	 * @return mixed
	 */
	public static function sanitize( $field, $value ) {
		if ( 'repeater' === $field['type'] ) {
			$rows = array();
			foreach ( is_array( $value ) ? $value : array() as $index => $row ) {
				if ( '__present' === $index || '__i__' === $index || ! is_array( $row ) ) {
					continue;
				}
				$clean = array();
				$empty = true;
				foreach ( $field['fields'] as $key => $sub ) {
					$clean[ $key ] = self::sanitize( $sub, isset( $row[ $key ] ) ? $row[ $key ] : '' );
					if ( ! in_array( $sub['type'], array( 'toggle', 'select' ), true ) && '' !== $clean[ $key ] && 0 !== $clean[ $key ] ) {
						$empty = false;
					}
				}
				if ( ! $empty || ! empty( $field['keep_empty'] ) ) {
					$rows[] = $clean;
				}
			}
			return $rows;
		}
		$value = is_scalar( $value ) ? (string) $value : '';
		switch ( $field['type'] ) {
			case 'textarea':
				return trim( devsign_kses( $value ) );
			case 'map':
				return self::sanitize_map( $value );
			case 'url':
				return esc_url_raw( trim( $value ), array( 'http', 'https', 'mailto', 'tel' ) );
			case 'email':
				return sanitize_email( $value );
			case 'number':
				return is_numeric( $value ) ? $value + 0 : '';
			case 'image':
			case 'video':
				return absint( $value );
			case 'gallery':
				return implode( ',', array_filter( wp_parse_id_list( $value ) ) );
			case 'toggle':
				return $value ? 1 : 0;
			case 'color':
				return (string) sanitize_hex_color( $value );
			case 'date':
				return preg_match( '/^\d{4}-\d{2}-\d{2}$/', $value ) ? $value : '';
			case 'select':
				return isset( $field['options'][ $value ] ) ? $value : (string) array_key_first( $field['options'] );
			case 'icon':
				return isset( devsign_icons()[ $value ] ) ? $value : '';
			default:
				return sanitize_text_field( $value );
		}
	}

	/**
	 * Accept an address, a Google embed URL or a pasted Google embed code.
	 *
	 * @param string $value Raw value.
	 * @return string Address, embed URL or an empty string.
	 */
	private static function sanitize_map( $value ) {
		$value = trim( $value );
		if ( preg_match( '/<iframe[^>]*\ssrc=["\']([^"\']+)/i', $value, $match ) ) {
			$value = html_entity_decode( $match[1] );
		}
		if ( preg_match( '#^https?:#i', $value ) ) {
			return preg_match( '#^https://(www|maps)\.google\.com/maps(/embed)?\?#', $value ) ? esc_url_raw( $value ) : '';
		}
		return sanitize_text_field( $value );
	}
}
