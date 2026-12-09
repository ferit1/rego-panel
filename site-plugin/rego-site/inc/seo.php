<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** When a dedicated SEO plugin is active it owns titles, descriptions and schema. */
function rego_seo_plugin_active() {
	return defined( 'WPSEO_VERSION' ) || class_exists( 'RankMath' ) || defined( 'AIOSEO_VERSION' ) || defined( 'SEOPRESS_VERSION' ) || class_exists( 'The_SEO_Framework\Load' );
}

function rego_base() {
	return untrailingslashit( home_url() );
}

function rego_seo_current() {
	$o = array( 't' => '', 'd' => '', 'url' => '', 'type' => 'website', 'img' => '', 'ld' => array() );
	if ( is_front_page() || is_singular() ) {
		$id      = get_queried_object_id();
		$o['t']  = get_post_meta( $id, '_rego_seo_title', true );
		$o['d']  = get_post_meta( $id, '_rego_seo_desc', true );
		$o['url'] = get_permalink( $id );
		$ld      = get_post_meta( $id, '_rego_ld', true );
		if ( $ld ) {
			$dec = json_decode( $ld, true );
			if ( is_array( $dec ) ) {
				$o['ld'] = isset( $dec['@context'] ) ? array( $dec ) : $dec;
			}
		}
		if ( has_post_thumbnail( $id ) ) {
			$o['img'] = get_the_post_thumbnail_url( $id, 'large' );
		}
		if ( is_singular( 'post' ) ) {
			$p       = get_post( $id );
			$o['type'] = 'article';
			if ( ! $o['t'] ) {
				$o['t'] = get_the_title( $p );
			}
			if ( false === strpos( $o['t'], 'Rego' ) ) {
				$o['t'] .= ' | Rego Technology';
			}
			if ( ! $o['d'] ) {
				$o['d'] = wp_strip_all_tags( get_the_excerpt( $p ) );
			}
			$cats    = get_the_category( $id );
			$o['ld'] = array(
				array(
					'@context'         => 'https://schema.org',
					'@type'            => 'BlogPosting',
					'headline'         => get_the_title( $p ),
					'description'      => $o['d'],
					'datePublished'    => get_post_time( 'c', true, $p ),
					'dateModified'     => get_post_modified_time( 'c', true, $p ),
					'inLanguage'       => 'tr-TR',
					'mainEntityOfPage' => get_permalink( $p ),
					'keywords'         => get_post_meta( $id, '_rego_kw', true ),
					'articleSection'   => implode( ', ', wp_list_pluck( $cats, 'name' ) ),
					'image'            => $o['img'] ? $o['img'] : null,
					'author'           => array( '@type' => 'Organization', 'name' => 'Rego Technology' ),
					'publisher'        => array( '@id' => rego_base() . '/#org' ),
				),
				rego_crumb_ld( array( array( 'Ana sayfa', '/' ), array( 'Blog', wp_make_link_relative( rego_blog_url() ) ), array( get_the_title( $p ), wp_make_link_relative( get_permalink( $p ) ) ) ) ),
			);
		}
	} elseif ( is_home() ) {
		$o['t']   = 'Blog | 3D Tarama ve Tersine Mühendislik Yazıları | Rego Technology';
		$o['d']   = '3D tarama, tersine mühendislik ve 3D taramalı kalite kontrol üzerine rehberler, bölgesel hizmet yazıları ve sahadan notlar.';
		$o['url'] = get_permalink( get_option( 'page_for_posts' ) );
		$o['ld']  = array( rego_crumb_ld( array( array( 'Ana sayfa', '/' ), array( 'Blog', wp_make_link_relative( $o['url'] ) ) ) ) );
	} elseif ( is_category() ) {
		$t        = get_queried_object();
		$o['t']   = $t->name . ' Yazıları | Rego Technology';
		$o['d']   = $t->description ? $t->description : $t->name . ' üzerine Rego Technology blog yazıları.';
		$o['url'] = get_category_link( $t );
	}
	if ( function_exists( 'rego_is_en' ) && rego_is_en() && is_category() ) {
		$t        = get_queried_object();
		$label    = rego_cat_label( $t );
		$desc     = $t->description ? rego_i18n_lookup( $t->description ) : null;
		$o['t']   = $label . ' Articles | Rego Technology';
		$o['d']   = $desc ? wp_strip_all_tags( $desc ) : 'Rego Technology blog articles on ' . $label . '.';
		$o['url'] = home_url( '/en/category/' . $t->slug . '/' );
		$o['ld']  = array();
	}
	if ( function_exists( 'rego_is_en' ) && rego_is_en() && ( is_front_page() || is_singular( array( 'page', 'post' ) ) ) ) {
		$id  = get_queried_object_id();
		$en  = rego_en_seo( $id );
		$o['t']   = ! empty( $en['t'] ) ? $en['t'] : $o['t'];
		$o['d']   = ! empty( $en['d'] ) ? $en['d'] : $o['d'];
		$o['url'] = rego_en_url_for( $id ) ?: $o['url'];
		$o['ld']  = array(); // the structured data is written in Turkish
	}
	return $o;
}

function rego_crumb_ld( $items ) {
	$list = array();
	foreach ( $items as $i => $it ) {
		$list[] = array( '@type' => 'ListItem', 'position' => $i + 1, 'name' => $it[0], 'item' => rego_base() . $it[1] );
	}
	return array( '@context' => 'https://schema.org', '@type' => 'BreadcrumbList', 'itemListElement' => $list );
}

add_filter( 'pre_get_document_title', function ( $t ) {
	if ( rego_seo_plugin_active() ) {
		return $t;
	}
	$o = rego_seo_current();
	return $o['t'] ? $o['t'] : $t;
}, 20 );

add_action( 'wp_head', function () {
	$gsc = get_option( 'rego_gsc' );
	if ( $gsc ) {
		echo '<meta name="google-site-verification" content="' . esc_attr( $gsc ) . "\">\n";
	}
	echo '<meta name="theme-color" content="#1C1D1D">' . "\n";
	if ( rego_seo_plugin_active() ) {
		return;
	}
	$o = rego_seo_current();
	if ( $o['d'] ) {
		echo '<meta name="description" content="' . esc_attr( $o['d'] ) . "\">\n";
	}
	echo '<meta name="robots" content="index, follow, max-image-preview:large">' . "\n";
	if ( is_home() && $o['url'] ) {
		echo '<link rel="canonical" href="' . esc_url( $o['url'] ) . "\">\n";
	}
	$t = $o['t'] ? $o['t'] : wp_get_document_title();
	echo '<meta property="og:locale" content="' . ( function_exists( 'rego_is_en' ) && rego_is_en() ? 'en_US' : 'tr_TR' ) . '">' . "\n";
	echo '<meta property="og:site_name" content="Rego Technology">' . "\n";
	echo '<meta property="og:type" content="' . esc_attr( $o['type'] ) . "\">\n";
	echo '<meta property="og:title" content="' . esc_attr( $t ) . "\">\n";
	if ( $o['d'] ) {
		echo '<meta property="og:description" content="' . esc_attr( $o['d'] ) . "\">\n";
	}
	if ( $o['url'] ) {
		echo '<meta property="og:url" content="' . esc_url( $o['url'] ) . "\">\n";
	}
	if ( $o['img'] ) {
		echo '<meta property="og:image" content="' . esc_url( $o['img'] ) . "\">\n";
	}
	echo '<meta name="twitter:card" content="summary_large_image">' . "\n";
	$g = rego_data_raw( 'ld_global.json' );
	if ( $g ) {
		echo '<script type="application/ld+json">' . rego_fill( $g ) . "</script>\n"; // phpcs:ignore
	}
	foreach ( $o['ld'] as $ld ) {
		if ( $ld ) {
			echo '<script type="application/ld+json">' . wp_json_encode( $ld, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . "</script>\n"; // phpcs:ignore
		}
	}
}, 2 );

/* ---------- simple SEO box on the page / post edit screen ---------- */
add_action( 'add_meta_boxes', function () {
	if ( rego_seo_plugin_active() ) {
		return;
	}
	foreach ( array( 'page', 'post' ) as $pt ) {
		add_meta_box( 'rego_seo', 'SEO (Google sonuç başlığı ve açıklaması)', 'rego_seo_box', $pt, 'normal', 'high' );
	}
} );

function rego_seo_box( $post ) {
	wp_nonce_field( 'rego_seo', 'rego_seo_nonce' );
	$t = get_post_meta( $post->ID, '_rego_seo_title', true );
	$d = get_post_meta( $post->ID, '_rego_seo_desc', true );
	echo '<p><label><b>Başlık</b> (55–60 karakter önerilir)<br><input type="text" name="rego_seo_title" value="' . esc_attr( $t ) . '" style="width:100%"></label></p>';
	echo '<p><label><b>Açıklama</b> (140–160 karakter önerilir)<br><textarea name="rego_seo_desc" rows="3" style="width:100%">' . esc_textarea( $d ) . '</textarea></label></p>';
}

add_action( 'save_post', function ( $id ) {
	if ( ! isset( $_POST['rego_seo_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['rego_seo_nonce'] ) ), 'rego_seo' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $id ) ) {
		return;
	}
	update_post_meta( $id, '_rego_seo_title', sanitize_text_field( wp_unslash( $_POST['rego_seo_title'] ?? '' ) ) );
	update_post_meta( $id, '_rego_seo_desc', sanitize_textarea_field( wp_unslash( $_POST['rego_seo_desc'] ?? '' ) ) );
} );
