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
	try {
		rego_form_bildirim_gonder( $id, $post );
	} catch ( Throwable $e ) {
		error_log( 'rego form bildirim: ' . $e->getMessage() );
		update_option( 'rego_form_son_hata', current_time( 'mysql' ) . ' bildirim: ' . $e->getMessage(), false );
	}
}, 20, 3 );

function rego_form_bildirim_gonder( $id, $post ) {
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
}

/*
 * Her yeni form mesajının bir kopyası technologyrego@gmail.com adresine gider (konu "Site formu: …").
 * Böylece mesajlar WordPress paneline girmeden de takip edilebilir.
 */
add_action( 'wp_insert_post', function ( $id, $post, $update ) {
	if ( $update || 'rego_mesaj' !== $post->post_type || wp_is_post_revision( $id ) || get_post_meta( $id, '_rego_gmail_kopya', true ) ) {
		return;
	}
	update_post_meta( $id, '_rego_gmail_kopya', 1 );
	$alici = apply_filters( 'rego_form_kopya_adresi', 'technologyrego@gmail.com' );
	if ( ! $alici ) {
		return;
	}
	$govde  = 'Başlık: ' . $post->post_title . "\n";
	$govde .= 'Tarih: ' . get_post_time( 'd.m.Y H:i', false, $post ) . "\n\n";
	$govde .= trim( wp_strip_all_tags( (string) $post->post_content ) ) . "\n\n";
	$govde .= 'Mesajı sitede aç: ' . admin_url( 'post.php?post=' . (int) $id . '&action=edit' ) . "\n";
	$basliklar = array( 'Content-Type: text/plain; charset=UTF-8' );
	if ( function_exists( 'rego_mail_from' ) ) {
		$basliklar[] = 'From: Rego Technology Web <' . rego_mail_from() . '>'; // the site's own address, like the main form e-mail
	}
	$eposta    = preg_match( '/[A-Z0-9._%+-]+@[A-Z0-9.-]+\.[A-Z]{2,}/i', (string) $post->post_content, $em ) ? $em[0] : '';
	if ( $eposta && is_email( $eposta ) ) {
		$basliklar[] = 'Reply-To: ' . $eposta; // "Yanıtla" doğrudan formu dolduran kişiye gider
	}
	try {
		wp_mail( $alici, 'Site formu: ' . $post->post_title, $govde, $basliklar );
	} catch ( Throwable $e ) {
		// the site's mail setup can throw; the form must still answer "message received"
		error_log( 'rego form kopya: ' . $e->getMessage() );
		update_option( 'rego_form_son_hata', current_time( 'mysql' ) . ' kopya: ' . $e->getMessage(), false );
	}
}, 25, 3 );
