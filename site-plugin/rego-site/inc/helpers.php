<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function rego_data( $name ) {
	$f = REGO_SITE_DIR . 'data/' . $name;
	if ( ! file_exists( $f ) ) {
		return null;
	}
	return json_decode( file_get_contents( $f ), true );
}

function rego_data_raw( $name ) {
	$f = REGO_SITE_DIR . 'data/' . $name;
	return file_exists( $f ) ? file_get_contents( $f ) : '';
}

/** media map: blob id => [ 'id' => attachment id, 'url' => url ] */
function rego_media_map() {
	$m = get_option( 'rego_media_map', array() );
	return is_array( $m ) ? $m : array();
}

/** Replace {{HOME}}, {{MURL:x}}, {{MID:x}} placeholders inside a string. */
function rego_fill( $s ) {
	$map  = rego_media_map();
	$home = untrailingslashit( home_url() );
	$s    = str_replace( '{{HOME}}', $home, $s );
	$s    = preg_replace_callback( '/\{\{MURL:([0-9a-f]{32})\}\}/', function ( $m ) use ( $map ) {
		return isset( $map[ $m[1] ] ) ? $map[ $m[1] ]['url'] : '';
	}, $s );
	$s    = preg_replace_callback( '/\{\{MID:([0-9a-f]{32})\}\}/', function ( $m ) use ( $map ) {
		return isset( $map[ $m[1] ] ) ? (string) $map[ $m[1] ]['id'] : '';
	}, $s );
	return $s;
}

/** JSON-safe fill: placeholder values are escaped for use inside JSON strings. */
function rego_fill_json( $json ) {
	$map  = rego_media_map();
	$home = untrailingslashit( home_url() );
	$esc  = function ( $v ) {
		return substr( wp_json_encode( (string) $v, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ), 1, -1 );
	};
	$json = str_replace( '{{HOME}}', $esc( $home ), $json );
	$json = preg_replace_callback( '/\{\{MURL:([0-9a-f]{32})\}\}/', function ( $m ) use ( $map, $esc ) {
		return isset( $map[ $m[1] ] ) ? $esc( $map[ $m[1] ]['url'] ) : '';
	}, $json );
	$json = preg_replace_callback( '/\{\{MID:([0-9a-f]{32})\}\}/', function ( $m ) use ( $map ) {
		return isset( $map[ $m[1] ] ) ? (string) $map[ $m[1] ]['id'] : '';
	}, $json );
	return $json;
}

function rego_header_id() {
	return (int) get_option( 'rego_header_tpl', 0 );
}

function rego_footer_id() {
	return (int) get_option( 'rego_footer_tpl', 0 );
}

function rego_cat_names() {
	return array(
		'tersine' => 'Tersine Mühendislik',
		'bolge'   => 'Bölgesel Hizmetler',
		'kalite'  => '3D Taramalı Kalite Kontrol',
		'tarama'  => '3D Lazer Tarama',
	);
}

function rego_tr_date( $ts ) {
	if ( function_exists( 'rego_is_en' ) && rego_is_en() ) {
		return date( 'j F Y', $ts );
	}
	$mon = array( 'Ocak', 'Şubat', 'Mart', 'Nisan', 'Mayıs', 'Haziran', 'Temmuz', 'Ağustos', 'Eylül', 'Ekim', 'Kasım', 'Aralık' );
	return (int) date( 'j', $ts ) . ' ' . $mon[ (int) date( 'n', $ts ) - 1 ] . ' ' . date( 'Y', $ts );
}

/** "6 dk okuma" / "6 min read" */
function rego_rt_text( $rt ) {
	return $rt . ( function_exists( 'rego_is_en' ) && rego_is_en() ? ' min read' : ' dk okuma' );
}

function rego_arrow_svg() {
	return '<svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M2 8h11M9 4l4 4-4 4"/></svg>';
}

/** Short category label for cards and filters (long legacy names stay as the category title). */
function rego_cat_label( $term ) {
	$en    = function_exists( 'rego_is_en' ) && rego_is_en();
	$short = $en
		? array( 'tersine-muhendislik' => 'Reverse Engineering', 'bolgesel-hizmetler' => 'Regional Services', 'kalite-kontrol' => 'Quality Control with 3D Scanning', '3d-lazer-tarama' => '3D Laser Scanning' )
		: array( 'tersine-muhendislik' => 'Tersine Mühendislik', 'bolgesel-hizmetler' => 'Bölgesel Hizmetler', 'kalite-kontrol' => '3D Taramalı Kalite Kontrol', '3d-lazer-tarama' => '3D Lazer Tarama' );
	if ( isset( $short[ $term->slug ] ) ) {
		return $short[ $term->slug ];
	}
	$n = $term->name;
	if ( false !== ( $i = mb_strpos( $n, ':' ) ) ) {
		$n = mb_substr( $n, 0, $i );
	}
	if ( $en && null !== ( $t = rego_i18n_lookup( $n ) ) ) {
		$n = wp_strip_all_tags( $t );
	}
	return $n;
}
