<?php
/**
 * V-Probe (INSVISION optik ölçüm probu): görsel, sayfa ve listelerdeki kartlar.
 * Mevcut sitelerde güncellemeyle, yeni kurulumlarda kurulumla eklenir.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'REGO_VPROBE_BID', '9b3f2a1c7d5e4f60a8b9c0d1e2f3a4b5' );
define( 'REGO_VPROBE_IMG', 'https://www.insvision3d.com/wp-content/uploads/insv/v-probe/20261120/v-probe-handheld.webp' );

/** Ürün görselini medya kitaplığına alır (bir kez) ve medya haritasına ekler. */
function rego_vprobe_media() {
	$map = rego_media_map();
	if ( ! empty( $map[ REGO_VPROBE_BID ]['id'] ) && get_post( $map[ REGO_VPROBE_BID ]['id'] ) ) {
		return $map[ REGO_VPROBE_BID ];
	}
	require_once ABSPATH . 'wp-admin/includes/file.php';
	require_once ABSPATH . 'wp-admin/includes/media.php';
	require_once ABSPATH . 'wp-admin/includes/image.php';
	$id = media_sideload_image( REGO_VPROBE_IMG, 0, 'V-Probe optik ölçüm probu', 'id' );
	if ( is_wp_error( $id ) ) {
		// Sunucu dışarı bağlanamıyorsa üreticinin görseli doğrudan kullanılır; bir sonraki güncellemede yeniden denenir.
		$map[ REGO_VPROBE_BID ] = array( 'id' => 0, 'url' => REGO_VPROBE_IMG );
	} else {
		update_post_meta( $id, '_wp_attachment_image_alt', 'V-Probe optik ölçüm probu' );
		$map[ REGO_VPROBE_BID ] = array( 'id' => (int) $id, 'url' => wp_get_attachment_url( $id ) );
	}
	update_option( 'rego_media_map', $map, false );
	return $map[ REGO_VPROBE_BID ];
}

/** V-Probe sayfasını oluşturur (yoksa). */
function rego_vprobe_page() {
	if ( rego_find_by_key( 'cihaz-vprobe' ) ) {
		return;
	}
	$p = null;
	foreach ( (array) rego_data( 'pages.json' ) as $x ) {
		if ( 'cihaz-vprobe' === $x['key'] ) {
			$p = $x;
		}
	}
	if ( ! $p ) {
		return;
	}
	rego_vprobe_media();
	$ex = get_page_by_path( 'cihazlar/vprobe' );
	$id = $ex ? $ex->ID : wp_insert_post( array(
		'post_type'   => 'page',
		'post_title'  => $p['title'],
		'post_name'   => $p['slug'],
		'post_status' => 'publish',
		'post_parent' => rego_find_by_key( 'cihazlar' ),
		'menu_order'  => $p['order'],
	) );
	if ( ! $id || is_wp_error( $id ) ) {
		return;
	}
	update_post_meta( $id, '_rego_key', $p['key'] );
	update_post_meta( $id, '_wp_page_template', 'elementor_canvas' );
	rego_save_elementor( $id, $p['elementor'] );
	update_post_meta( $id, '_rego_seo_title', $p['seo']['t'] );
	update_post_meta( $id, '_rego_seo_desc', $p['seo']['d'] );
	update_post_meta( $id, '_rego_ld', wp_slash( rego_fill( $p['ld'] ) ) );
}

function rego_vprobe_link_of( $el ) {
	return (string) ( $el['settings']['link']['url'] ?? '' );
}

/** Bir cihaz kartını V-Probe kartına çevirir (yeni kimliklerle). */
function rego_vprobe_card_from( $card ) {
	$img = rego_media_map()[ REGO_VPROBE_BID ] ?? array( 'id' => 0, 'url' => REGO_VPROBE_IMG );
	$badge = 0;
	$fix = function ( &$el ) use ( &$fix, $img, &$badge ) {
		$el['id'] = rego_el_id();
		$s = &$el['settings'];
		if ( isset( $s['link']['url'] ) ) {
			$s['link']['url'] = preg_replace( '#/cihazlar/[a-z0-9-]+/$#', '/cihazlar/vprobe/', $s['link']['url'] );
		}
		$w = $el['widgetType'] ?? '';
		if ( 'image' === $w ) {
			$s['image'] = array( 'url' => $img['url'], 'id' => $img['id'] ? (string) $img['id'] : '', 'alt' => 'V-Probe', 'source' => $img['id'] ? 'library' : 'url' );
		} elseif ( 'heading' === $w ) {
			$s['title'] = 'V-Probe';
		} elseif ( 'text-editor' === $w ) {
			$t = (string) ( $s['editor'] ?? '' );
			if ( false !== strpos( $t, 'badge' ) ) {
				$s['editor'] = 0 === $badge++ ? '<p class="badge">Kablosuz optik ölçüm probu</p>' : '<p class="badge muted">0,025 mm</p>';
			} elseif ( '' !== trim( wp_strip_all_tags( $t ) ) && false === strpos( $t, '<' ) ) {
				$s['editor'] = 'V-Probe'; // header mega menu: plain device name
			}
		}
		unset( $s );
		if ( ! empty( $el['elements'] ) ) {
			foreach ( $el['elements'] as &$ch ) {
				$fix( $ch );
			}
		}
	};
	$fix( $card );
	return $card;
}

/** Cihaz listelerine (kartlar, menü, alt bilgi) V-Probe'u ekler. Tekrar çalıştırıldığında bir şey değiştirmez. */
function rego_vprobe_patch( $key, $data ) {
	if ( ! is_array( $data ) || 'cihaz-vprobe' === $key ) {
		return $data;
	}
	$json = wp_json_encode( $data );
	if ( 'tpl-footer' === $key ) {
		if ( false !== strpos( $json, 'cihazlar\/vprobe\/' ) ) {
			return $data;
		}
		$walk = function ( &$els ) use ( &$walk ) {
			foreach ( $els as &$el ) {
				$t = (string) ( $el['settings']['editor'] ?? '' );
				if ( false !== strpos( $t, 'foot-col' ) && preg_match( '#<a href="([^"]*)/cihazlar/vtrack/">V-Track</a>#', $t, $m ) ) {
					$el['settings']['editor'] = str_replace( $m[0], $m[0] . '<a href="' . $m[1] . '/cihazlar/vprobe/">V-Probe</a>', $t );
					return true;
				}
				if ( ! empty( $el['elements'] ) && $walk( $el['elements'] ) ) {
					return true;
				}
			}
			return false;
		};
		$walk( $data );
		return $data;
	}
	if ( ! in_array( $key, array( 'home', 'tarama', 'cihazlar', 'tpl-header' ), true ) && 0 !== strpos( $key, 'cihaz-' ) ) {
		return $data;
	}
	// Kart listesi: aynı üstte cihaz linkli kardeşler; içinde vprobe yoksa V-Track'in (yoksa sonuncunun) ardına ekle.
	$walk = function ( &$els ) use ( &$walk ) {
		$idx = array();
		foreach ( $els as $i => $el ) {
			if ( preg_match( '#/cihazlar/([a-z0-9-]+)/$#', rego_vprobe_link_of( $el ), $m ) ) {
				$idx[ $m[1] ] = $i;
			}
		}
		if ( count( $idx ) >= 3 ) {
			if ( isset( $idx['vprobe'] ) ) {
				return true;
			}
			$at = isset( $idx['vtrack'] ) ? $idx['vtrack'] : max( $idx );
			array_splice( $els, $at + 1, 0, array( rego_vprobe_card_from( $els[ $at ] ) ) );
			return true;
		}
		foreach ( $els as &$el ) {
			if ( ! empty( $el['elements'] ) && $walk( $el['elements'] ) ) {
				return true;
			}
		}
		return false;
	};
	$walk( $data );
	return $data;
}
