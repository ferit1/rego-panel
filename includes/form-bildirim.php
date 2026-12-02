<?php
/**
 * Web sitesi formundan mesaj gelince (Rego Site, yazı türü rego_mesaj) panel kullanıcılarına bildirim:
 * paneldeki zil + masaüstü bildirimi; WhatsApp açıldığında WhatsApp.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function rego_form_alan( $metin, $anahtar ) {
	return preg_match( '/^\s*' . $anahtar . '\s*:\s*(.+)$/miu', (string) $metin, $m ) ? trim( wp_strip_all_tags( $m[1] ) ) : '';
}

add_action( 'wp_insert_post', function ( $id, $post, $update ) {
	if ( $update || 'rego_mesaj' !== $post->post_type || get_post_meta( $id, '_rego_bildirildi', true ) ) {
		return;
	}
	update_post_meta( $id, '_rego_bildirildi', 1 );
	global $wpdb;
	$c      = (string) $post->post_content;
	$ad     = rego_form_alan( $c, 'Ad\s*soyad' );
	$firma  = rego_form_alan( $c, 'Firma' );
	$tel    = rego_form_alan( $c, 'Telefon' );
	$hizmet = rego_form_alan( $c, 'Hizmet' );
	$baslik = 'Yeni web formu: ' . ( $ad ? $ad : preg_replace( '/\s+–.*$/u', '', $post->post_title ) ) . ( $firma ? ' (' . $firma . ')' : '' );
	$mesaj  = implode( ' · ', array_filter( array( $hizmet, $tel ) ) );
	$now    = current_time( 'mysql' );
	$users  = get_users( array( 'role__in' => array( 'administrator', 'rego_yonetici', 'rego_satis' ), 'fields' => 'ID' ) );
	foreach ( array_unique( array_map( 'intval', $users ) ) as $uid ) {
		if ( get_user_meta( $uid, 'rego_pasif', true ) ) {
			continue;
		}
		$wpdb->insert( rego_t( 'bildirim' ), array(
			'user_id' => $uid, 'hatirlatma_id' => 0, 'baslik' => mb_substr( $baslik, 0, 250 ), 'mesaj' => $mesaj,
			'link' => 'mesaj/' . (int) $id, 'okundu' => 0, 'created_at' => $now,
		) );
		if ( function_exists( 'rego_wa_gonder' ) ) {
			rego_wa_gonder( $uid, $baslik, $mesaj );
		}
	}
}, 20, 3 );
