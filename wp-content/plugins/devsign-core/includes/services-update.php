<?php
/**
 * One-time content update: brings an existing website to the twelve services in seed/services-2026.php.
 * New services are created, existing ones get their new title and card text unless someone has edited them.
 *
 * @package DevsignCore
 */

defined( 'ABSPATH' ) || exit;

add_action(
	'init',
	static function () {
		global $wpdb;
		$done = 'devsign_services_2026';
		if ( get_option( $done ) || wp_installing() || ! get_posts( array( 'post_type' => 'ds_service', 'numberposts' => 1, 'fields' => 'ids' ) ) ) {
			return;
		}
		// Only one of several simultaneous visits gets to insert this row and does the work.
		if ( 1 !== $wpdb->query( $wpdb->prepare( "INSERT IGNORE INTO {$wpdb->options} (option_name, option_value, autoload) VALUES (%s, %s, 'yes')", $done, gmdate( 'c' ) ) ) ) { // phpcs:ignore WordPress.DB.DirectDatabaseQuery
			return;
		}
		wp_cache_delete( 'alloptions', 'options' );
		wp_cache_delete( 'notoptions', 'options' );

		$plain = static function ( $text ) {
			return trim( html_entity_decode( $text, ENT_QUOTES, 'UTF-8' ) );
		};
		$ids   = array();
		foreach ( require DEVSIGN_CORE_DIR . 'seed/services-2026.php' as $i => $service ) {
			$found = get_posts( array( 'post_type' => 'ds_service', 'name' => $service['slug'], 'numberposts' => 1, 'post_status' => array( 'publish', 'draft', 'pending', 'private', 'future' ) ) );
			$post  = array( 'menu_order' => $i + 1 );
			if ( $found ) {
				$post['ID'] = $found[0]->ID;
				if ( isset( $service['was'] ) ) {
					foreach ( array( 'title', 'excerpt' ) as $part ) {
						if ( $plain( $found[0]->{'post_' . $part} ) === $service['was'][ $part ] ) {
							$post[ 'post_' . $part ] = $service[ $part ];
						}
					}
				}
			} else {
				$post += array(
					'post_type'    => 'ds_service',
					'post_status'  => 'publish',
					'post_name'    => $service['slug'],
					'post_title'   => $service['title'],
					'post_excerpt' => $service['excerpt'],
					'post_content' => isset( $service['content'] ) ? "<!-- wp:paragraph -->\n<p>" . implode( "</p>\n<!-- /wp:paragraph -->\n\n<!-- wp:paragraph -->\n<p>", $service['content'] ) . "</p>\n<!-- /wp:paragraph -->" : '',
				);
			}
			$id = $found ? wp_update_post( wp_slash( $post ) ) : wp_insert_post( wp_slash( $post ) );
			if ( ! $id || is_wp_error( $id ) ) {
				continue;
			}
			$ids[ $service['slug'] ] = $id;
			foreach ( $service['meta'] as $key => $value ) {
				if ( ! metadata_exists( 'post', $id, '_devsign_' . $key ) ) {
					update_post_meta( $id, '_devsign_' . $key, wp_slash( $value ) );
				}
			}
		}

		// Footer links that had no page of their own until now.
		$links = array( 'Web Development' => 'web-design-development', 'Cloud Services' => 'hosting-cloud-services' );
		foreach ( get_posts( array( 'post_type' => 'nav_menu_item', 'numberposts' => -1 ) ) as $item ) {
			if ( isset( $links[ $item->post_title ], $ids[ $links[ $item->post_title ] ] ) && 'ds_service' === get_post_meta( $item->ID, '_menu_item_object', true ) ) {
				update_post_meta( $item->ID, '_menu_item_type', 'post_type' );
				update_post_meta( $item->ID, '_menu_item_object_id', (string) $ids[ $links[ $item->post_title ] ] );
			}
		}
	},
	99
);
