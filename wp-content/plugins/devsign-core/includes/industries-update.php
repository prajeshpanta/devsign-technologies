<?php
/**
 * One-time content update: adds the industries in seed/industries.php, their section on the home page
 * and a link in the footer. Everything can be edited or removed in the dashboard afterwards.
 *
 * @package DevsignCore
 */

defined( 'ABSPATH' ) || exit;

add_action(
	'init',
	static function () {
		global $wpdb;
		$done = 'devsign_industries_2026';
		if ( get_option( $done ) || wp_installing() ) {
			return;
		}
		// Only one of several simultaneous visits gets to insert this row and does the work.
		if ( 1 !== $wpdb->query( $wpdb->prepare( "INSERT IGNORE INTO {$wpdb->options} (option_name, option_value, autoload) VALUES (%s, %s, 'yes')", $done, gmdate( 'c' ) ) ) ) { // phpcs:ignore WordPress.DB.DirectDatabaseQuery
			return;
		}
		wp_cache_delete( 'alloptions', 'options' );
		wp_cache_delete( 'notoptions', 'options' );

		if ( ! get_posts( array( 'post_type' => 'ds_industry', 'numberposts' => 1, 'post_status' => 'any', 'fields' => 'ids' ) ) ) {
			foreach ( require DEVSIGN_CORE_DIR . 'seed/industries.php' as $i => $industry ) {
				$id = wp_insert_post(
					wp_slash(
						array(
							'post_type'    => 'ds_industry',
							'post_status'  => 'publish',
							'post_name'    => $industry['slug'],
							'post_title'   => $industry['title'],
							'post_excerpt' => $industry['excerpt'],
							'menu_order'   => $i + 1,
						)
					)
				);
				if ( ! $id || is_wp_error( $id ) ) {
					continue;
				}
				$solutions = array();
				foreach ( $industry['solutions'] as $solution ) {
					$solutions[] = array_combine( array( 'icon', 'title', 'text' ), $solution );
				}
				update_post_meta( $id, '_devsign_solutions', wp_slash( $solutions ) );
				foreach ( array( 'icon', 'tagline', 'services', 'projects' ) as $key ) {
					update_post_meta( $id, '_devsign_' . $key, wp_slash( $industry[ $key ] ) );
				}
			}
		}

		// A saved list of home page sections does not know the new one yet: place it after the services.
		$options = get_option( 'devsign_options' );
		if ( ! empty( $options['home_sections'] ) && ! in_array( 'industries', wp_list_pluck( $options['home_sections'], 'section' ), true ) ) {
			$place = array_search( 'services', wp_list_pluck( $options['home_sections'], 'section' ), true );
			array_splice( $options['home_sections'], false === $place ? count( $options['home_sections'] ) : $place + 1, 0, array( array( 'section' => 'industries', 'show' => 1 ) ) );
			update_option( 'devsign_options', $options );
		}

		// Footer: below the link to the services.
		$menus = get_nav_menu_locations();
		$menu  = empty( $menus['footer-2'] ) ? 0 : (int) $menus['footer-2'];
		$items = $menu ? (array) wp_get_nav_menu_items( $menu ) : array();
		if ( $items && ! in_array( 'ds_industry', wp_list_pluck( $items, 'object' ), true ) ) {
			$after = count( $items );
			foreach ( array_values( $items ) as $n => $item ) {
				if ( 'ds_service' === $item->object ) {
					$after = $n + 1;
				}
			}
			foreach ( array_values( $items ) as $n => $item ) {
				$wpdb->update( $wpdb->posts, array( 'menu_order' => $n + 1 + ( $n >= $after ? 1 : 0 ) ), array( 'ID' => $item->ID ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
				clean_post_cache( $item->ID );
			}
			wp_update_nav_menu_item(
				$menu,
				0,
				array(
					'menu-item-title'    => __( 'Industries', 'devsign-core' ),
					'menu-item-object'   => 'ds_industry',
					'menu-item-type'     => 'post_type_archive',
					'menu-item-status'   => 'publish',
					'menu-item-position' => $after + 1,
				)
			);
		}

		flush_rewrite_rules( false );
		do_action( 'litespeed_purge_all' );
	},
	99
);
