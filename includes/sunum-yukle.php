<?php
/**
 * /sunum sayfasının slaytlarını panelden yükleme.
 *
 * Panel → Ayarlar → Sunum bölümünden bir sunum dosyası (.html) yüklenir. Dosya tam sunum sayfası
 * (Rego_Technology_Sunum.html gibi, içinde id="rs-stage" olan) ya da yalnızca slaytlar (slides.html)
 * olabilir. Slaytlar veritabanında saklanır (herkese açık bir dosya olarak değil, çünkü /sunum
 * şifreli bir sayfa); Rego Site eklentisi /sunum sayfasını açarken önce buna bakar. Böylece
 * eklenti güncellemeleri yüklenen sunumun üzerine yazmaz.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'REGO_SUNUM_OPT', 'rego_sunum_slides' );
define( 'REGO_SUNUM_ONCEKI_OPT', 'rego_sunum_slides_onceki' );
define( 'REGO_SUNUM_BILGI_OPT', 'rego_sunum_bilgi' );

/** Yüklenen dosyadan yalnızca slaytları (rs-stage içeriğini) çıkarır, medya adreslerini {{SM}} yer tutucusuna çevirir. */
function rego_sunum_slaytlari_ayikla( $html ) {
	$html = (string) $html;
	$bas  = strpos( $html, '<div id="rs-stage">' );
	if ( false !== $bas ) {
		$bas += strlen( '<div id="rs-stage">' );
		$son  = strpos( $html, '<div class="rs-prog"', $bas );
		if ( false === $son ) {
			return new WP_Error( 'rego_sunum', 'Dosyada sunumun bitişi bulunamadı (rs-prog).', array( 'status' => 400 ) );
		}
		$html = substr( $html, $bas, $son - $bas );
		// rs-stage ve rs-deck kapanışları
		$html = preg_replace( '#\s*</div>\s*</div>\s*$#', '', rtrim( $html ) );
	}
	$html = trim( $html );
	if ( 0 !== strpos( $html, '<section' ) || substr_count( $html, '<section' ) < 1 ) {
		return new WP_Error( 'rego_sunum', 'Bu dosyada sunum slaytı bulunamadı. Rego sunum dosyasını (.html) yükleyin.', array( 'status' => 400 ) );
	}
	// Mutlak medya adresleri → {{SM}} (sunum medyası uploads/rego-sunum altında)
	$html = preg_replace( '#https?://(?:www\.)?regotechnology\.com/wp-content/uploads/rego-sunum/#i', '{{SM}}/', $html );
	$up   = wp_upload_dir( null, false );
	$html = str_replace( trailingslashit( $up['baseurl'] ) . 'rego-sunum/', '{{SM}}/', $html );
	return $html . "\n";
}

function rego_sunum_durum() {
	$b = get_option( REGO_SUNUM_BILGI_OPT, array() );
	return array(
		'yuklu'   => '' !== (string) get_option( REGO_SUNUM_OPT, '' ),
		'onceki'  => '' !== (string) get_option( REGO_SUNUM_ONCEKI_OPT, '' ),
		'tarih'   => $b['tarih'] ?? '',
		'kisi'    => $b['kisi'] ?? '',
		'dosya'   => $b['dosya'] ?? '',
		'slayt'   => (int) ( $b['slayt'] ?? 0 ),
		'adres'   => home_url( '/sunum/' ),
		'yetki'   => current_user_can( 'unfiltered_html' ),
	);
}

function rego_api_sunum_yukle( WP_REST_Request $req ) {
	$files = $req->get_file_params();
	if ( empty( $files['dosya'] ) || ! empty( $files['dosya']['error'] ) || ! is_uploaded_file( $files['dosya']['tmp_name'] ) ) {
		return new WP_Error( 'rego_sunum', 'Dosya alınamadı.', array( 'status' => 400 ) );
	}
	if ( $files['dosya']['size'] > 8 * MB_IN_BYTES ) {
		return new WP_Error( 'rego_sunum', 'Dosya çok büyük (en fazla 8 MB). Görseller dosyanın içinde değil, sunucuda olmalı.', array( 'status' => 400 ) );
	}
	$slaytlar = rego_sunum_slaytlari_ayikla( file_get_contents( $files['dosya']['tmp_name'] ) );
	if ( is_wp_error( $slaytlar ) ) {
		return $slaytlar;
	}
	$eski = (string) get_option( REGO_SUNUM_OPT, '' );
	if ( '' === $eski && function_exists( 'rego_sunum_html' ) && defined( 'REGO_SITE_DIR' ) && file_exists( REGO_SITE_DIR . 'sunum/slides.html' ) ) {
		$eski = (string) file_get_contents( REGO_SITE_DIR . 'sunum/slides.html' );
	}
	if ( '' !== $eski ) {
		update_option( REGO_SUNUM_ONCEKI_OPT, $eski, false );
	}
	update_option( REGO_SUNUM_OPT, $slaytlar, false );
	update_option( REGO_SUNUM_BILGI_OPT, array(
		'tarih' => current_time( 'mysql' ),
		'kisi'  => wp_get_current_user()->display_name,
		'dosya' => sanitize_file_name( $files['dosya']['name'] ),
		'slayt' => substr_count( $slaytlar, '<section' ),
	), false );
	do_action( 'litespeed_purge_all' );
	return rego_sunum_durum();
}

function rego_api_sunum_geri_al() {
	$onceki = (string) get_option( REGO_SUNUM_ONCEKI_OPT, '' );
	if ( '' === $onceki ) {
		return new WP_Error( 'rego_sunum', 'Geri dönülecek önceki sürüm yok.', array( 'status' => 400 ) );
	}
	$simdiki = (string) get_option( REGO_SUNUM_OPT, '' );
	update_option( REGO_SUNUM_OPT, $onceki, false );
	update_option( REGO_SUNUM_ONCEKI_OPT, $simdiki, false );
	$b          = get_option( REGO_SUNUM_BILGI_OPT, array() );
	$b['tarih'] = current_time( 'mysql' );
	$b['kisi']  = wp_get_current_user()->display_name;
	$b['dosya'] = 'Önceki sürüm';
	$b['slayt'] = substr_count( $onceki, '<section' );
	update_option( REGO_SUNUM_BILGI_OPT, $b, false );
	do_action( 'litespeed_purge_all' );
	return rego_sunum_durum();
}

add_action( 'rest_api_init', function () {
	// Yüklenen HTML /sunum sayfasında çalışır; bu yüzden ham HTML yetkisi de gerekir.
	$yetki = function () { return current_user_can( 'rego_ayarlar' ) && current_user_can( 'unfiltered_html' ); };
	register_rest_route( 'rego/v1', '/sunum', array(
		array( 'methods' => 'GET', 'callback' => 'rego_sunum_durum', 'permission_callback' => function () { return current_user_can( 'rego_ayarlar' ); } ),
		array( 'methods' => 'POST', 'callback' => 'rego_api_sunum_yukle', 'permission_callback' => $yetki ),
	) );
	register_rest_route( 'rego/v1', '/sunum/geri-al', array(
		'methods' => 'POST', 'callback' => 'rego_api_sunum_geri_al', 'permission_callback' => $yetki,
	) );
} );
