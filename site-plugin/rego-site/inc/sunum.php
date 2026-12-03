<?php
/* Password-protected web presentation at /sunum/ */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function rego_sunum_media_dir() {
	$u = wp_upload_dir( null, false );
	return array( trailingslashit( $u['basedir'] ) . 'rego-sunum', trailingslashit( $u['baseurl'] ) . 'rego-sunum' );
}

function rego_sunum_page_id() {
	$id = rego_find_by_key( 'sunum' );
	return $id ? $id : 0;
}

/** Create the page (once). The password lives in the page itself (WordPress "Parola korumalı"). */
function rego_create_sunum_page() {
	$id = rego_sunum_page_id();
	if ( ! $id ) {
		$ex = get_page_by_path( 'sunum' );
		$id = $ex ? $ex->ID : wp_insert_post( array(
			'post_type'     => 'page',
			'post_status'   => 'publish',
			'post_title'    => 'Sunum',
			'post_name'     => 'sunum',
			'post_content'  => '',
			'post_password' => 'rego' . wp_rand( 1000, 9999 ),
			'comment_status' => 'closed',
		) );
		if ( ! $id || is_wp_error( $id ) ) {
			return 0;
		}
		update_post_meta( $id, '_rego_key', 'sunum' );
	}
	if ( '' === get_post_field( 'post_password', $id ) ) {
		wp_update_post( array( 'ID' => $id, 'post_password' => 'rego' . wp_rand( 1000, 9999 ) ) );
	}
	return (int) $id;
}

function rego_is_sunum() {
	$id = rego_sunum_page_id();
	return $id && is_page( $id );
}

add_filter( 'template_include', function ( $t ) {
	return rego_is_sunum() ? REGO_SITE_DIR . 'templates/sunum.php' : $t;
}, 100 );

/* never index, never cache, keep out of the sitemap */
add_filter( 'wp_robots', function ( $r ) {
	if ( rego_is_sunum() ) {
		$r['noindex']  = true;
		$r['nofollow'] = true;
	}
	return $r;
} );
add_filter( 'wpseo_robots', function ( $r ) {
	return rego_is_sunum() ? 'noindex, nofollow' : $r;
} );
add_action( 'template_redirect', function () {
	if ( rego_is_sunum() ) {
		do_action( 'litespeed_control_set_nocache', 'rego sunum (parola korumalı)' );
		nocache_headers();
	}
}, 1 );
add_filter( 'wp_sitemaps_posts_query_args', function ( $args, $type ) {
	if ( 'page' === $type && rego_sunum_page_id() ) {
		$args['post__not_in'] = array_merge( (array) ( $args['post__not_in'] ?? array() ), array( rego_sunum_page_id() ) );
	}
	return $args;
}, 10, 2 );
add_filter( 'wpseo_exclude_from_sitemap_by_post_ids', function ( $ids ) {
	return rego_sunum_page_id() ? array_merge( (array) $ids, array( rego_sunum_page_id() ) ) : $ids;
} );

/* the deck markup with media urls filled in */
function rego_sunum_html() {
	// Panel → Ayarlar → Sunum ile yüklenen slaytlar (veritabanında) önce gelir; yoksa eklentideki dosya.
	$html = (string) get_option( 'rego_sunum_slides', '' );
	if ( '' === $html ) {
		$f = REGO_SITE_DIR . 'sunum/slides.html';
		if ( ! file_exists( $f ) ) {
			return '';
		}
		$html = file_get_contents( $f );
	}
	list( , $url ) = rego_sunum_media_dir();
	return str_replace( '{{SM}}', esc_url( untrailingslashit( $url ) ), $html );
}

function rego_sunum_fonts_href() {
	$d = json_decode( (string) @file_get_contents( REGO_SITE_DIR . 'sunum/deck.json' ), true );
	$fam = array();
	foreach ( (array) ( $d['faces'] ?? array() ) as $face ) {
		if ( ! empty( $face['href'] ) && preg_match( '/family=([^&]+)/', $face['href'], $m ) ) {
			$fam[] = 'family=' . $m[1];
		}
	}
	return $fam ? 'https://fonts.googleapis.com/css2?' . implode( '&', $fam ) . '&display=swap' : '';
}
