<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** True on views rendered with the Rego design (Elementor Canvas pages and the blog templates). */
function rego_is_view() {
	if ( is_admin() ) {
		return false;
	}
	if ( is_singular() ) {
		$tpl = get_page_template_slug( get_queried_object_id() );
		if ( 'elementor_canvas' === $tpl ) {
			return true;
		}
	}
	return (bool) apply_filters( 'rego_is_blog_view', false );
}

add_action( 'wp_enqueue_scripts', function () {
	wp_enqueue_style( 'rego-fonts', 'https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;500;600;700&family=Instrument+Serif:ital@0;1&display=swap', array(), null );
	$deps = array();
	if ( wp_style_is( 'elementor-frontend', 'registered' ) ) {
		$deps[] = 'elementor-frontend';
	}
	wp_enqueue_style( 'rego-site', REGO_SITE_URL . 'assets/rego.css', $deps, REGO_SITE_VER . '.' . filemtime( REGO_SITE_DIR . 'assets/rego.css' ) );
	wp_enqueue_style( 'rego-advisor', REGO_SITE_URL . 'assets/advisor.css', array( 'rego-site' ), REGO_SITE_VER . '.' . filemtime( REGO_SITE_DIR . 'assets/advisor.css' ) );
	wp_enqueue_script( 'rego-site', REGO_SITE_URL . 'assets/rego.js', array(), REGO_SITE_VER . '.' . filemtime( REGO_SITE_DIR . 'assets/rego.js' ), true );
	wp_localize_script( 'rego-site', 'REGO', array(
		'ajax' => admin_url( 'admin-ajax.php' ),
		'home' => wp_parse_url( home_url( '/' ), PHP_URL_PATH ) ?: '/',
		'kvkk' => ( function_exists( 'rego_is_en' ) && rego_is_en() ) ? home_url( '/en/privacy-notice/' ) : rego_kvkk_url(),
		'rc'   => ( rego_rc_keys() ? rego_rc_keys()[0] : '' ),
	) );
}, 20 );

/* The theme's own stylesheet is not needed on Rego pages (header, footer and content are all ours). */
add_action( 'wp_enqueue_scripts', function () {
	if ( ! rego_is_view() ) {
		return;
	}
	global $wp_styles;
	if ( empty( $wp_styles ) ) {
		return;
	}
	$theme_urls = array_unique( array( get_template_directory_uri(), get_stylesheet_directory_uri() ) );
	foreach ( (array) $wp_styles->queue as $h ) {
		$src = isset( $wp_styles->registered[ $h ] ) ? (string) $wp_styles->registered[ $h ]->src : '';
		foreach ( $theme_urls as $u ) {
			if ( $src && 0 === strpos( $src, $u ) ) {
				wp_dequeue_style( $h );
			}
		}
	}
	// Astra / Hello inline dynamic CSS
	foreach ( array( 'astra-theme-css', 'astra-theme-dynamic', 'astra-google-fonts', 'hello-elementor', 'hello-elementor-theme-style', 'hello-elementor-header-footer' ) as $h ) {
		wp_dequeue_style( $h );
	}
}, 999 );

add_filter( 'body_class', function ( $c ) {
	if ( rego_is_view() ) {
		$c[] = 'rego-site';
	}
	return $c;
} );

/* ------------------------------------------------------------------ header & footer */
function rego_render_template( $id ) {
	if ( ! $id || ! class_exists( '\Elementor\Plugin' ) ) {
		return;
	}
	$p = get_post( $id );
	if ( ! $p || 'publish' !== $p->post_status ) {
		return;
	}
	$html = \Elementor\Plugin::instance()->frontend->get_builder_content_for_display( $id, true );
	// header/footer logos are shown small: let the browser pick a small file instead of the 2500px original
	$html = preg_replace( '/\ssizes="[^"]*"/', ' sizes="(max-width: 760px) 160px, 240px"', $html );
	echo apply_filters( 'rego_template_html', $html, $id ); // phpcs:ignore
}

function rego_render_header() {
	if ( did_action( 'rego_header_done' ) ) {
		return;
	}
	do_action( 'rego_header_done' );
	echo '<a class="sr-only" href="#icerik">' . ( function_exists( 'rego_is_en' ) && rego_is_en() ? 'Skip to content' : 'İçeriğe geç' ) . '</a>';
	rego_render_template( rego_header_id() );
	echo '<main id="icerik">';
}

function rego_render_footer() {
	if ( did_action( 'rego_footer_done' ) ) {
		return;
	}
	do_action( 'rego_footer_done' );
	echo '</main>';
	rego_render_template( rego_footer_id() );
}

add_action( 'elementor/page_templates/canvas/before_content', function () {
	// do not wrap the header/footer templates themselves when they are opened in the editor
	if ( is_singular( 'elementor_library' ) ) {
		return;
	}
	rego_render_header();
} );
add_action( 'elementor/page_templates/canvas/after_content', function () {
	if ( is_singular( 'elementor_library' ) ) {
		return;
	}
	rego_render_footer();
} );

/* Elementor library previews (header/footer editing) also get the site CSS */
add_filter( 'rego_is_blog_view', function ( $v ) {
	return $v || is_singular( 'elementor_library' );
} );

/* ------------------------------------------------------------------ shortcode: latest posts cards */
function rego_post_card( $post, $feat = false ) {
	$cats  = get_the_category( $post->ID );
	$slugs = implode( ' ', wp_list_pluck( $cats, 'slug' ) );
	$cat   = $cats ? rego_cat_label( $cats[0] ) : '';
	$rt    = get_post_meta( $post->ID, '_rego_rt', true );
	$bg    = get_post_meta( $post->ID, '_rego_cover_bg', true );
	$img   = get_the_post_thumbnail_url( $post->ID, 'large' );
	$alt   = esc_attr( get_the_title( $post ) );
	$h     = '<a class="bl-card rv' . ( $feat ? ' feat' : '' ) . '" href="' . esc_url( get_permalink( $post ) ) . '" data-cats="' . esc_attr( $slugs ) . '">';
	$h    .= '<div class="bl-pic" style="background:' . esc_attr( $bg ? $bg : '#2a2c2c' ) . '">';
	if ( $img ) {
		$h .= '<img src="' . esc_url( $img ) . '" alt="' . $alt . '" loading="lazy"' . ( $bg ? ' class="contain"' : '' ) . '>';
	}
	$h .= '</div><div class="bl-cb"><p class="bl-meta"><span class="badge" style="color:var(--green)">' . esc_html( $cat ) . '</span><span>' . esc_html( rego_tr_date( get_post_time( 'U', false, $post ) ) ) . ( $rt ? ' · ' . esc_html( rego_rt_text( $rt ) ) : '' ) . '</span></p>';
	$h .= '<h3 class="' . ( $feat ? 'h4' : 'h5' ) . '">' . esc_html( get_the_title( $post ) ) . '</h3><p class="bl-ex">' . esc_html( get_the_excerpt( $post ) ) . '</p><span class="bl-more">Devamını oku ' . rego_arrow_svg() . '</span></div></a>';
	return $h;
}

add_shortcode( 'rego_son_yazilar', function ( $atts ) {
	$a = shortcode_atts( array(
		'adet'     => 3,
		'kategori' => '',
		// guides chosen for the home page; mark posts as "Bu yazıyı öne çıkar" (sticky) in WordPress to choose others
		'secili'   => '3d-tarama-nedir-rego-3d-tarama-ile-hangi-cozumleri-sunuyor,3d-tarama-ile-hata-analizi,parcasi-uretilmeyen-makineler-icin-yedek-parca',
	), $atts );
	$n     = (int) $a['adet'];
	$posts = array();
	$stick = array_filter( array_map( 'intval', (array) get_option( 'sticky_posts', array() ) ) );
	if ( $stick ) {
		$posts = get_posts( array( 'post__in' => $stick, 'numberposts' => $n, 'post_status' => 'publish', 'orderby' => 'date' ) );
	} elseif ( $a['secili'] && ! $a['kategori'] ) {
		$slugs = array_filter( array_map( 'trim', explode( ',', $a['secili'] ) ) );
		$posts = get_posts( array( 'post_name__in' => $slugs, 'numberposts' => $n, 'post_status' => 'publish', 'orderby' => 'post_name__in' ) );
	}
	if ( count( $posts ) < $n ) {
		$q = array( 'numberposts' => $n - count( $posts ), 'post_status' => 'publish', 'post__not_in' => wp_list_pluck( $posts, 'ID' ), 'ignore_sticky_posts' => true );
		if ( $a['kategori'] ) {
			$q['category_name'] = $a['kategori'];
		}
		$posts = array_merge( $posts, get_posts( $q ) );
	}
	$h     = '<div class="bl-grid" id="blogson">';
	foreach ( $posts as $p ) {
		$h .= rego_post_card( $p );
	}
	return $h . '</div>';
} );

/* ---------- fast page changes: prerender links on hover (visitors only), smooth cross-page fade ---------- */
add_filter( 'wp_speculation_rules_configuration', function ( $config ) {
	if ( is_user_logged_in() ) {
		return $config;
	}
	return array( 'mode' => 'prerender', 'eagerness' => 'moderate' );
} );

/* fallback for WordPress versions before 6.8 */
add_action( 'wp_footer', function () {
	if ( function_exists( 'wp_get_speculation_rules_configuration' ) || is_user_logged_in() ) {
		return;
	}
	$rules = array( 'prerender' => array( array(
		'source'    => 'document',
		'where'     => array( 'and' => array(
			array( 'href_matches' => wp_parse_url( home_url( '/' ), PHP_URL_PATH ) . '*' ),
			array( 'not' => array( 'href_matches' => array( '/wp-*.php', '/wp-admin/*', '/*\\?*' ) ) ),
		) ),
		'eagerness' => 'moderate',
	) ) );
	echo '<script type="speculationrules">' . wp_json_encode( $rules ) . '</script>';
} );

add_action( 'wp_head', function () {
	echo '<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>' . "\n";
}, 1 );

/* Elementor's own Google Fonts request is not needed: the site fonts are loaded above */
add_filter( 'elementor/frontend/print_google_fonts', '__return_false' );

/* ---------- speed (1.3.0) ---------- */
function rego_is_edit_context() {
	return is_user_logged_in() || isset( $_GET['elementor-preview'] ) || isset( $_GET['preview'] ) || ( class_exists( '\Elementor\Plugin' ) && \Elementor\Plugin::$instance->preview && \Elementor\Plugin::$instance->preview->is_preview_mode() );
}

/* Visitors on Rego pages do not need Elementor's frontend JS, jQuery or theme scripts: everything interactive is in rego.js. */
add_action( 'wp_print_footer_scripts', 'rego_trim_scripts', 1 );
add_action( 'wp_print_scripts', 'rego_trim_scripts', 1 );
function rego_trim_scripts() {
	if ( ! rego_is_view() || rego_is_edit_context() || ! apply_filters( 'rego_trim_scripts', true ) ) {
		return;
	}
	// widgets added later in the editor that need Elementor's JS (animations, carousels, tabs...) keep it
	if ( is_singular() ) {
		$d = (string) get_post_meta( get_queried_object_id(), '_elementor_data', true );
		if ( preg_match( '/"_?animation"\s*:\s*"[a-z]|"widgetType"\s*:\s*"(?!heading"|text-editor"|image"|button"|html"|shortcode"|google_maps"|spacer"|divider"|icon"|icon-list"|icon-box"|image-box")/i', $d ) ) {
			return;
		}
	}
	global $wp_scripts;
	if ( empty( $wp_scripts ) ) {
		return;
	}
	$drop = array( 'elementor-frontend', 'elementor-frontend-modules', 'elementor-webpack-runtime', 'elementor-waypoints', 'jquery-ui-core', 'swiper', 'elementor-dialog', 'hello-theme-frontend', 'astra-theme-js', 'astra-flexibility', 'astra-mobile-cart' );
	$theme_urls = array_unique( array( get_template_directory_uri(), get_stylesheet_directory_uri() ) );
	foreach ( (array) $wp_scripts->queue as $h ) {
		$src = isset( $wp_scripts->registered[ $h ] ) ? (string) $wp_scripts->registered[ $h ]->src : '';
		foreach ( $theme_urls as $u ) {
			if ( $src && 0 === strpos( $src, $u ) ) {
				$drop[] = $h;
			}
		}
	}
	foreach ( $drop as $h ) {
		wp_dequeue_script( $h );
	}
	// jQuery only when nothing left still needs it
	$needs = function ( $h, $seen = array() ) use ( &$needs, $wp_scripts ) {
		if ( isset( $seen[ $h ] ) || empty( $wp_scripts->registered[ $h ] ) ) {
			return false;
		}
		$seen[ $h ] = 1;
		foreach ( $wp_scripts->registered[ $h ]->deps as $d ) {
			if ( in_array( $d, array( 'jquery', 'jquery-core', 'jquery-migrate' ), true ) || $needs( $d, $seen ) ) {
				return true;
			}
		}
		return false;
	};
	$keep = false;
	foreach ( (array) $wp_scripts->queue as $h ) {
		if ( ! in_array( $h, array( 'jquery', 'jquery-core', 'jquery-migrate' ), true ) && $needs( $h ) ) {
			$keep = true;
			break;
		}
	}
	if ( ! $keep ) {
		foreach ( array( 'jquery', 'jquery-core', 'jquery-migrate' ) as $h ) {
			wp_dequeue_script( $h );
		}
	}
}

add_action( 'wp_enqueue_scripts', function () {
	wp_script_add_data( 'rego-site', 'strategy', 'defer' );
	// the selection assistant styles are only needed where it is shown
	if ( is_singular() && ! preg_match( '/rego_cihaz_(secici|karsilastirma)/', (string) get_post_meta( get_queried_object_id(), '_elementor_data', true ) ) && ! rego_is_edit_context() ) {
		wp_dequeue_style( 'rego-advisor' );
	}
}, 30 );

/* Images further down the page: let the browser size them to their slot ("sizes=auto") so cards and logos do not download the large originals. */
add_filter( 'wp_content_img_tag', function ( $t ) {
	if ( false !== strpos( $t, 'loading="lazy"' ) && preg_match( '/\ssizes="(?!auto)[^"]*"/', $t ) ) {
		$t = preg_replace( '/\ssizes="([^"]*)"/', ' sizes="auto, $1"', $t );
	}
	return $t;
}, 20 );

/* Reference logos slide in with a CSS animation, which lazy loading does not notice: load them straight away. */
function rego_logo_ids() {
	static $ids = null;
	if ( null === $ids ) {
		$ids = array();
		$map = rego_media_map();
		foreach ( array( '69870f8e41342f88abb862e27400d708', '1a6467686a4997526bfd55cf7205542c', '0ee1057a615980d22ee5a5c94adbd425', '1ca42d5575041140fc96f6f13aa4a2db', 'ffe0045526a24fc3fb41c9d8fbb9b562', 'ed0acada44285cfaf580ea0c97703a46', 'bd0f4222847bb86e5b951cbb5276ae03', '0b91c949a0cec60b857e8d1931f7d12e', 'daa762a35c9d7967302478672d502429', 'c116ee424647d4b318663959902b0d38', '0c3e88751128c6bbcb95e4890bf6f8f3', '45251830b3f160830dcdc01b49156168', 'd9c0f46216276199a33736392e55d4b7', 'c65fb8da0b13de522964b68b380e6139', '2bf18b40e87f76d89b34e45a7e415e33', '66f09327e49135a3b0d4e5dde416b3fb', '7c1e5a9d3b2f4e6a8d0c1b2a3f4e5d6c' ) as $b ) {
			if ( ! empty( $map[ $b ]['id'] ) ) {
				$ids[ (int) $map[ $b ]['id'] ] = true;
			}
		}
	}
	return $ids;
}
add_filter( 'wp_get_attachment_image_attributes', function ( $a, $att ) {
	if ( $att && isset( rego_logo_ids()[ (int) $att->ID ] ) ) {
		$a['loading'] = 'eager';
		unset( $a['sizes'] );
	}
	return $a;
}, 20, 2 );
add_filter( 'wp_content_img_tag', function ( $t, $ctx, $id ) {
	if ( $id && isset( rego_logo_ids()[ (int) $id ] ) ) {
		$t = str_replace( ' loading="lazy"', ' loading="eager"', $t );
	}
	return $t;
}, 30, 3 );
