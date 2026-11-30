<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function rego_blog_is_listing() {
	return is_home() || is_category() || is_tag() || is_author() || is_date() || is_search();
}

add_filter( 'rego_is_blog_view', function ( $v ) {
	return $v || rego_blog_is_listing() || is_singular( 'post' ) || is_404();
} );

add_filter( 'template_include', function ( $t ) {
	if ( is_singular( 'post' ) ) {
		return REGO_SITE_DIR . 'templates/single.php';
	}
	if ( rego_blog_is_listing() ) {
		return REGO_SITE_DIR . 'templates/archive.php';
	}
	if ( is_404() ) {
		return REGO_SITE_DIR . 'templates/404.php';
	}
	return $t;
}, 99 );

function rego_doc_open() {
	?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php
	wp_body_open();
	rego_render_header();
}

function rego_doc_close() {
	rego_render_footer();
	wp_footer();
	echo "\n</body>\n</html>";
}

function rego_hero_box( $crumb, $h1, $lede = '' ) {
	return '<section class="wide sp-hero bl-hero"><div class="wide-in"><div class="blob a1" style="background:var(--teal)"></div><div class="blob a2" style="background:var(--violet)"></div><div class="blob a3" style="background:var(--green)"></div><div class="dots"></div><div class="noise"></div>' . $crumb . '<h1 class="display">' . $h1 . '</h1>' . ( $lede ? '<p class="sp-lede">' . $lede . '</p>' : '' ) . '</div></section>';
}

function rego_cta_band( $t ) {
	return '<section class="wide mid" style="padding-top:10px"><div class="wide-in"><div class="blob b1"></div><div class="blob b2"></div><div class="blob b3"></div><div class="noise"></div><div class="mid-in rv"><h2 class="h4" style="font-size:clamp(28px,3.4vw,50px)">' . $t . '</h2><a class="btn" href="' . esc_url( home_url( '/iletisim/' ) ) . '">Bize ulaşın</a></div></div></section>';
}

function rego_arrow_link( $href, $t ) {
	return '<a class="arrow-link" href="' . esc_url( $href ) . '">' . esc_html( $t ) . '</a>';
}

/* show every post on the blog page so the category filter works without paging */
add_action( 'pre_get_posts', function ( $q ) {
	if ( ! is_admin() && $q->is_main_query() && ( $q->is_home() || $q->is_category() ) ) {
		$q->set( 'posts_per_page', 60 );
	}
}, 99 );

function rego_blog_url() {
	$id = rego_find_by_key( 'blog' );
	if ( ! $id && get_option( 'page_for_posts' ) ) {
		$id = (int) get_option( 'page_for_posts' );
	}
	return $id ? get_permalink( $id ) : home_url( '/blog/' );
}

/* Blog page content (the page itself is an Elementor page; this shortcode is the filter + post grid) */
add_shortcode( 'rego_blog_liste', function ( $atts ) {
	$a     = shortcode_atts( array( 'adet' => 60 ), $atts );
	$posts = get_posts( array( 'numberposts' => (int) $a['adet'], 'post_status' => 'publish' ) );
	$h     = '<div class="bl-filter rv" role="tablist" aria-label="Kategoriler"><button type="button" class="on" data-f="">Tümü <i>' . count( $posts ) . '</i></button>';
	foreach ( get_categories( array( 'hide_empty' => true, 'orderby' => 'count', 'order' => 'DESC' ) ) as $c ) {
		if ( 'uncategorized' === $c->slug || 'genel' === $c->slug ) {
			continue;
		}
		$h .= '<button type="button" data-f="' . esc_attr( $c->slug ) . '">' . esc_html( rego_cat_label( $c ) ) . ' <i>' . (int) $c->count . '</i></button>';
	}
	$h .= '</div><div class="bl-grid">';
	foreach ( $posts as $i => $rp ) {
		$h .= rego_post_card( $rp, 0 === $i );
	}
	if ( ! $posts ) {
		$h .= '<p class="body">Henüz yazı yok.</p>';
	}
	return $h . '</div>';
} );

/* Old-site addresses still listed by Google (e.g. /sakarya-geyve-3d-modelleme/) now 404.
   Send them permanently (301) to the matching service page so Google drops them and the service pages get the credit. */
add_action( 'template_redirect', function () {
	if ( ! is_404() ) {
		return;
	}
	$path = trim( (string) wp_parse_url( isset( $_SERVER['REQUEST_URI'] ) ? wp_unslash( $_SERVER['REQUEST_URI'] ) : '', PHP_URL_PATH ), '/' );
	$base = trim( (string) wp_parse_url( home_url( '/' ), PHP_URL_PATH ), '/' );
	if ( $base && 0 === strpos( $path, $base ) ) {
		$path = trim( substr( $path, strlen( $base ) ), '/' );
	}
	if ( '' === $path || preg_match( '#^(wp-|feed|xmlrpc|\.well-known)|\.(php|js|css|png|jpe?g|gif|webp|svg|ico|xml|txt|map|woff2?)$#i', $path ) ) {
		return;
	}
	$slug = strtolower( remove_accents( urldecode( $path ) ) );
	$map  = array(
		'ucretsiz|nedir|nasil|rehber'                                  => 'blog',
		'tersine|reverse|modelleme|tasarim|cizim|cad|yedek-parca|kalip' => 'tersine',
		'kalite|olcum|olcu|sapma|inspection|metroloji'                => 'kalite',
		'egitim|danismanlik|kurs|yazilim'                              => 'egitim',
		'cihaz|tarayici|scanner|insvision|alphascan|vtrack|v-track'    => 'cihazlar',
		'iletisim|contact|teklif'                                      => 'iletisim',
		'hakkimizda|kurumsal|about'                                    => 'kurumsal',
		'blog|haber|makale'                                            => 'blog',
		'tarama|scan|3d|lazer'                                         => 'tarama',
	);
	foreach ( $map as $re => $key ) {
		if ( preg_match( '#(' . $re . ')#', $slug ) ) {
			$id = rego_find_by_key( $key );
			if ( $id ) {
				wp_safe_redirect( get_permalink( $id ), 301, 'Rego' );
				exit;
			}
		}
	}
}, 5 );
