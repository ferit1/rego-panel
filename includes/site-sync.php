<?php
/**
 * Keeps the "Rego Site" plugin up to date: a copy ships inside Rego Panel (site-plugin/rego-site),
 * and whenever that copy is newer than the installed one it replaces the installed files.
 * So one "Şimdi güncelle" in the panel updates both plugins.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function rego_site_ver_of( $file ) {
	if ( ! file_exists( $file ) ) {
		return '';
	}
	$h = file_get_contents( $file, false, null, 0, 2048 );
	return preg_match( '/^\s*\*\s*Version:\s*([0-9.]+)/mi', (string) $h, $m ) ? $m[1] : '';
}

function rego_site_bundled_dir() {
	return REGO_PANEL_DIR . 'site-plugin/rego-site';
}

function rego_site_durum() {
	$hedef = WP_PLUGIN_DIR . '/rego-site';
	return array(
		'kurulu'  => rego_site_ver_of( $hedef . '/rego-site.php' ),
		'paket'   => rego_site_ver_of( rego_site_bundled_dir() . '/rego-site.php' ),
	);
}

function rego_site_copy_dir( $src, $dst ) {
	if ( ! wp_mkdir_p( $dst ) ) {
		return false;
	}
	foreach ( scandir( $src ) as $f ) {
		if ( '.' === $f || '..' === $f ) {
			continue;
		}
		$a = $src . '/' . $f;
		$b = $dst . '/' . $f;
		if ( is_dir( $a ) ) {
			if ( ! rego_site_copy_dir( $a, $b ) ) {
				return false;
			}
		} elseif ( ! copy( $a, $b ) ) {
			return false;
		}
	}
	return true;
}

function rego_site_rm( $dir ) {
	if ( ! is_dir( $dir ) ) {
		return;
	}
	foreach ( scandir( $dir ) as $f ) {
		if ( '.' === $f || '..' === $f ) {
			continue;
		}
		$p = $dir . '/' . $f;
		is_dir( $p ) ? rego_site_rm( $p ) : @unlink( $p );
	}
	@rmdir( $dir );
}

/** Replaces the installed Rego Site with the bundled copy when the bundled one is newer. Returns the new version or ''. */
function rego_site_sync() {
	$d = rego_site_durum();
	if ( ! $d['kurulu'] || ! $d['paket'] || ! version_compare( $d['paket'], $d['kurulu'], '>' ) ) {
		return '';
	}
	if ( get_transient( 'rego_site_sync_lock' ) ) {
		return '';
	}
	set_transient( 'rego_site_sync_lock', 1, 120 );
	$hedef = WP_PLUGIN_DIR . '/rego-site';
	$yeni  = $hedef . '.__yeni';
	$eski  = $hedef . '.__eski';
	rego_site_rm( $yeni );
	rego_site_rm( $eski );
	$ok = rego_site_copy_dir( rego_site_bundled_dir(), $yeni );
	if ( $ok && @rename( $hedef, $eski ) ) {
		if ( @rename( $yeni, $hedef ) ) {
			rego_site_rm( $eski );
		} else {
			@rename( $eski, $hedef ); // put the old one back
			$ok = false;
		}
	} else {
		$ok = false;
	}
	rego_site_rm( $yeni );
	delete_transient( 'rego_site_sync_lock' );
	if ( function_exists( 'opcache_reset' ) ) {
		@opcache_reset();
	}
	return $ok ? $d['paket'] : '';
}

/* After every Rego Panel update the next page load brings Rego Site along. */
add_action( 'admin_init', 'rego_site_sync' );
add_action( 'rego_hatirlatma_cron', 'rego_site_sync' );
add_action( 'init', function () {
	if ( is_user_logged_in() && current_user_can( 'rego_ayarlar' ) ) {
		rego_site_sync();
	}
}, 99 );
