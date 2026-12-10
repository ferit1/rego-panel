<?php
/**
 * Plugin Name: Rego Technology Site
 * Description: Rego Technology web sitesinin Elementor sayfalarını, header/footer şablonlarını, blog yazılarını ve görsellerini kurar. Sitenin tasarım dosyalarını (CSS/JS), iletişim formunu ve SEO etiketlerini sağlar.
 * Version: 1.9.17
 * Author: Rego Technology
 * Text Domain: rego-site
 * Requires at least: 6.3
 * Requires PHP: 7.4
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'REGO_SITE_VER', '1.9.17' );
define( 'REGO_SITE_DIR', plugin_dir_path( __FILE__ ) );
define( 'REGO_SITE_URL', plugin_dir_url( __FILE__ ) );

require_once REGO_SITE_DIR . 'inc/helpers.php';
require_once REGO_SITE_DIR . 'inc/installer.php';
require_once REGO_SITE_DIR . 'inc/frontend.php';
require_once REGO_SITE_DIR . 'inc/blog.php';
require_once REGO_SITE_DIR . 'inc/form.php';
require_once REGO_SITE_DIR . 'inc/seo.php';
require_once REGO_SITE_DIR . 'inc/advisor.php';
require_once REGO_SITE_DIR . 'inc/refs.php';
require_once REGO_SITE_DIR . 'inc/kvkk.php';
require_once REGO_SITE_DIR . 'inc/sunum.php';
require_once REGO_SITE_DIR . 'inc/vprobe.php';
require_once REGO_SITE_DIR . 'inc/i18n.php';

register_activation_hook( __FILE__, function () {
	add_option( 'rego_redirect_setup', 1 );
	rego_register_types();
	flush_rewrite_rules();
} );

add_action( 'admin_init', function () {
	if ( get_option( 'rego_redirect_setup' ) ) {
		delete_option( 'rego_redirect_setup' );
		if ( ! isset( $_GET['activate-multi'] ) && ! get_option( 'rego_installed' ) ) {
			wp_safe_redirect( admin_url( 'admin.php?page=rego-setup' ) );
			exit;
		}
	}
} );

/* one-time fixes for sites installed with an earlier version */
add_action( 'init', function () {
	$v = get_option( 'rego_site_ver', '1.0.0' );
	if ( version_compare( $v, '1.0.1', '<' ) ) {
		$id = rego_find_by_key( 'iletisim' );
		if ( $id ) {
			$d = get_post_meta( $id, '_elementor_data', true );
			$n = str_replace( 'Tabakhane Mah. Mehmet Akif Ersoy Cd. No:53\/A, 54200 Erenler\/Sakarya', 'Rego Technology, Mehmet Akif Ersoy Cd. No:53, Tabakhane, 54200 Erenler, Sakarya', $d );
			$n = str_replace( 'Tabakhane Mah. Mehmet Akif Ersoy Cd. No:53/A, 54200 Erenler/Sakarya', 'Rego Technology, Mehmet Akif Ersoy Cd. No:53, Tabakhane, 54200 Erenler, Sakarya', $n );
			if ( $n !== $d ) {
				update_post_meta( $id, '_elementor_data', wp_slash( $n ) );
			}
		}
		if ( class_exists( '\Elementor\Plugin' ) ) {
			\Elementor\Plugin::$instance->files_manager->clear_cache();
		}
	}
	if ( version_compare( $v, '1.0.9', '<' ) ) {
		// remove the "Her proje aynı yolu izler" process section from the home page
		$id = rego_find_by_key( 'home' );
		if ( $id ) {
			$data = json_decode( get_post_meta( $id, '_elementor_data', true ), true );
			if ( is_array( $data ) ) {
				$has = function ( $el ) use ( &$has ) {
					$c = ' ' . ( $el['settings']['css_classes'] ?? '' ) . ' ';
					if ( false !== strpos( $c, ' sticky-wrap ' ) ) {
						return true;
					}
					foreach ( $el['elements'] ?? array() as $ch ) {
						if ( $has( $ch ) ) {
							return true;
						}
					}
					return false;
				};
				$new = array_values( array_filter( $data, function ( $el ) use ( $has ) {
					return ! $has( $el );
				} ) );
				if ( count( $new ) !== count( $data ) ) {
					update_post_meta( $id, '_elementor_data', wp_slash( wp_json_encode( $new ) ) );
				}
			}
		}
		if ( class_exists( '\Elementor\Plugin' ) ) {
			\Elementor\Plugin::$instance->files_manager->clear_cache();
		}
	}
	if ( version_compare( $v, '1.2.0', '<' ) ) {
		foreach ( array( 'cihazlar', 'home' ) as $pk ) {
			$id = rego_find_by_key( $pk );
			if ( ! $id ) {
				continue;
			}
			$data = json_decode( get_post_meta( $id, '_elementor_data', true ), true );
			$new  = rego_apply_patches( $pk, $data );
			if ( is_array( $new ) && $new !== $data ) {
				update_post_meta( $id, '_elementor_data', wp_slash( wp_json_encode( $new ) ) );
			}
		}
		if ( class_exists( '\Elementor\Plugin' ) ) {
			\Elementor\Plugin::$instance->files_manager->clear_cache();
		}
	}
	if ( version_compare( $v, '1.5.0', '<' ) && get_option( 'rego_installed' ) ) {
		rego_upgrade_editable_pages();
	}
	if ( version_compare( $v, '1.6.0', '<' ) && get_option( 'rego_installed' ) ) {
		rego_create_sunum_page();
	}
	if ( version_compare( $v, '1.8.0', '<' ) && get_option( 'rego_installed' ) ) {
		foreach ( array( 'home' => 'page', 'cihazlar' => 'page', 'iletisim' => 'page', 'tpl-footer' => 'elementor_library' ) as $pk => $pt ) {
			$id = rego_find_by_key( $pk, $pt );
			if ( ! $id ) {
				continue;
			}
			$data = json_decode( get_post_meta( $id, '_elementor_data', true ), true );
			$new  = rego_apply_patches( $pk, $data );
			if ( is_array( $new ) && $new !== $data ) {
				update_post_meta( $id, '_elementor_data', wp_slash( wp_json_encode( $new ) ) );
			}
		}
		if ( class_exists( '\\Elementor\\Plugin' ) ) {
			\Elementor\Plugin::$instance->files_manager->clear_cache();
		}
	}
	if ( version_compare( $v, '1.8.1', '<' ) && get_option( 'rego_installed' ) ) {
		foreach ( array( 'cihaz-alphascan', 'cihaz-alphavista', 'cihaz-vtrack', 'cihaz-betascan', 'cihaz-apex', 'cihaz-autoscan' ) as $pk ) {
			$id = rego_find_by_key( $pk );
			if ( ! $id ) {
				continue;
			}
			$data = json_decode( get_post_meta( $id, '_elementor_data', true ), true );
			$new  = rego_apply_patches( $pk, $data );
			if ( is_array( $new ) && $new !== $data ) {
				update_post_meta( $id, '_elementor_data', wp_slash( wp_json_encode( $new ) ) );
			}
		}
		if ( class_exists( '\\Elementor\\Plugin' ) ) {
			\Elementor\Plugin::$instance->files_manager->clear_cache();
		}
	}
	if ( version_compare( $v, '1.9.0', '<' ) && get_option( 'rego_installed' ) ) {
		rego_vprobe_media();
		rego_vprobe_page();
	}
	if ( $v !== REGO_SITE_VER && get_option( 'rego_installed' ) ) {
		// every update: re-apply all (idempotent) content patches, so nothing depends on which version came before
		foreach ( array( 'home' => 'page', 'cihazlar' => 'page', 'iletisim' => 'page', 'tpl-footer' => 'elementor_library', 'cihaz-alphascan' => 'page', 'cihaz-alphavista' => 'page', 'cihaz-vtrack' => 'page', 'cihaz-betascan' => 'page', 'cihaz-apex' => 'page', 'cihaz-autoscan' => 'page', 'tarama' => 'page', 'tpl-header' => 'elementor_library' ) as $pk => $pt ) {
			$id = rego_find_by_key( $pk, $pt );
			if ( ! $id ) {
				continue;
			}
			$data = json_decode( get_post_meta( $id, '_elementor_data', true ), true );
			$new  = rego_apply_patches( $pk, $data );
			if ( is_array( $new ) && $new !== $data ) {
				update_post_meta( $id, '_elementor_data', wp_slash( wp_json_encode( $new ) ) );
			}
		}
		if ( class_exists( '\\Elementor\\Plugin' ) ) {
			\Elementor\Plugin::$instance->files_manager->clear_cache();
		}
	}
	if ( $v !== REGO_SITE_VER ) {
		update_option( 'rego_site_ver', REGO_SITE_VER );
		// new design files: drop cached pages so visitors get them right away
		do_action( 'litespeed_purge_all' );
		if ( function_exists( 'rocket_clean_domain' ) ) {
			rocket_clean_domain();
		}
	}
} );

/* never render the removed process section, even if the page data still contains it */
add_filter( 'elementor/frontend/builder_content_data', function ( $data, $post_id ) {
	if ( ! is_array( $data ) || (int) $post_id !== (int) get_option( 'page_on_front' ) ) {
		return $data;
	}
	$has = function ( $el ) use ( &$has ) {
		if ( false !== strpos( ' ' . ( $el['settings']['css_classes'] ?? '' ) . ' ', ' sticky-wrap ' ) ) {
			return true;
		}
		foreach ( $el['elements'] ?? array() as $ch ) {
			if ( $has( $ch ) ) {
				return true;
			}
		}
		return false;
	};
	return array_values( array_filter( $data, function ( $el ) use ( $has ) {
		return ! $has( $el );
	} ) );
}, 10, 2 );
