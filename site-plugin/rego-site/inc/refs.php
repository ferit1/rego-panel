<?php
/**
 * Reference logos: Onar-San Makina was replaced with Redstar Aviation (1.9.14).
 * The logo ships with the plugin and is added to the media library once.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'REGO_REDSTAR_BID', '7c1e5a9d3b2f4e6a8d0c1b2a3f4e5d6c' );
define( 'REGO_ONARSAN_BID', 'c65fb8da0b13de522964b68b380e6139' );

/** Redstar logo in the media library (uploaded once from the plugin) => array( id, url ). */
function rego_redstar_media() {
	$map = rego_media_map();
	if ( ! empty( $map[ REGO_REDSTAR_BID ]['id'] ) && get_post( $map[ REGO_REDSTAR_BID ]['id'] ) ) {
		return $map[ REGO_REDSTAR_BID ];
	}
	$src = REGO_SITE_DIR . 'assets/refs/redstar-aviation.png';
	$url = REGO_SITE_URL . 'assets/refs/redstar-aviation.png';
	$id  = 0;
	$up  = wp_upload_bits( 'redstar-aviation.png', null, (string) file_get_contents( $src ) );
	if ( empty( $up['error'] ) ) {
		$id = wp_insert_attachment( array(
			'post_mime_type' => 'image/png',
			'post_title'     => 'Redstar Aviation',
			'post_status'    => 'inherit',
		), $up['file'] );
		if ( $id && ! is_wp_error( $id ) ) {
			require_once ABSPATH . 'wp-admin/includes/image.php';
			wp_update_attachment_metadata( $id, wp_generate_attachment_metadata( $id, $up['file'] ) );
			update_post_meta( $id, '_wp_attachment_image_alt', 'Redstar Aviation' );
			$url = wp_get_attachment_url( $id );
		} else {
			$id = 0;
		}
	}
	$map[ REGO_REDSTAR_BID ] = array( 'id' => (int) $id, 'url' => $url );
	update_option( 'rego_media_map', $map, false );
	return $map[ REGO_REDSTAR_BID ];
}

/** Swaps the Onar-San logo for Redstar's in the reference logo strip (Elementor data). */
function rego_swap_ref_logo( $data ) {
	$map = rego_media_map();
	$old = isset( $map[ REGO_ONARSAN_BID ]['id'] ) ? (int) $map[ REGO_ONARSAN_BID ]['id'] : -1;
	$is_old = function ( $img ) use ( $old ) {
		$alt = (string) ( $img['alt'] ?? '' );
		$url = (string) ( $img['url'] ?? '' );
		return ( $old > 0 && (int) ( $img['id'] ?? 0 ) === $old ) || false !== stripos( $alt, 'Onar-San' ) || false !== stripos( $url, 'onar-san' );
	};
	$new  = null;
	$walk = function ( &$els ) use ( &$walk, $is_old, &$new ) {
		foreach ( $els as &$el ) {
			if ( isset( $el['settings']['image'] ) && is_array( $el['settings']['image'] ) && $is_old( $el['settings']['image'] ) ) {
				if ( null === $new ) {
					$new = rego_redstar_media();
				}
				$el['settings']['image'] = array( 'id' => $new['id'], 'url' => $new['url'], 'alt' => 'Redstar Aviation', 'source' => 'library' );
			}
			if ( ! empty( $el['elements'] ) ) {
				$walk( $el['elements'] );
			}
		}
	};
	if ( is_array( $data ) ) {
		$walk( $data );
	}
	return $data;
}
