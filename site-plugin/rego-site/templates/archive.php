<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
rego_doc_open();

$home  = home_url( '/' );
$blogp = rego_blog_url();
$title = 'Blog';
$lede  = '3D tarama, tersine mühendislik ve kalite kontrol üzerine rehberler, bölgesel hizmet yazıları ve sahadan notlar.';
$crumb = '<nav class="crumb" aria-label="Konum"><a href="' . esc_url( $home ) . '">Ana sayfa</a><span>/</span>';
if ( is_category() || is_tag() ) {
	$term  = get_queried_object();
	$title = esc_html( $term->name );
	$lede  = $term->description ? esc_html( $term->description ) : $lede;
	$crumb .= '<a href="' . esc_url( $blogp ) . '">Blog</a><span>/</span><b>' . $title . '</b></nav>';
} elseif ( is_search() ) {
	$title = 'Arama: ' . esc_html( get_search_query() );
	$crumb .= '<a href="' . esc_url( $blogp ) . '">Blog</a><span>/</span><b>Arama</b></nav>';
} else {
	$crumb .= '<b>Blog</b></nav>';
}

echo rego_hero_box( $crumb, $title, $lede ); // phpcs:ignore

global $wp_query;
$rego_list = array_map( 'get_post', (array) $wp_query->posts );
$h = '<section class="section tight-top"><div class="container vsec" style="gap:36px">';
if ( is_home() ) {
	$all   = wp_count_posts()->publish;
	$h    .= '<div class="bl-filter rv" role="tablist" aria-label="Kategoriler"><button type="button" class="on" data-f="">Tümü <i>' . (int) $all . '</i></button>';
	foreach ( get_categories( array( 'hide_empty' => true, 'orderby' => 'count', 'order' => 'DESC' ) ) as $c ) {
		if ( 'uncategorized' === $c->slug || 'genel' === $c->slug ) {
			continue;
		}
		$h .= '<button type="button" data-f="' . esc_attr( $c->slug ) . '">' . esc_html( rego_cat_label( $c ) ) . ' <i>' . (int) $c->count . '</i></button>';
	}
	$h .= '</div>';
}
$h .= '<div class="bl-grid">';
foreach ( $rego_list as $i => $rp ) {
	$h .= rego_post_card( $rp, 0 === $i && ! is_paged() && is_home() );
}
if ( ! $rego_list ) {
	$h .= '<p class="body">Henüz yazı yok.</p>';
}
$h .= '</div>';
$pg = paginate_links( array( 'type' => 'list', 'prev_text' => '‹', 'next_text' => '›' ) );
if ( $pg ) {
	$h .= '<nav class="bl-pages">' . $pg . '</nav>';
}
$h .= '</div></section>';
$h .= rego_cta_band( '3D tarama ya da tersine mühendislik için <span class="serif">teklif</span> alın.' );
echo $h; // phpcs:ignore

rego_doc_close();
