<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
rego_doc_open();
the_post();
$p     = get_post();
$home  = home_url( '/' );
$blogp = rego_blog_url();
$cats  = get_the_category();
$rt    = get_post_meta( $p->ID, '_rego_rt', true );
$bg    = get_post_meta( $p->ID, '_rego_cover_bg', true );
$img   = get_the_post_thumbnail_url( $p->ID, 'full' );
$title = get_the_title();

$h  = '<article class="post">';
$h .= '<section class="wide sp-hero bl-hero post-hero"><div class="wide-in"><div class="blob a1" style="background:var(--teal)"></div><div class="blob a2" style="background:var(--violet)"></div><div class="dots"></div><div class="noise"></div>';
$h .= '<nav class="crumb" aria-label="Konum"><a href="' . esc_url( $home ) . '">Ana sayfa</a><span>/</span><a href="' . esc_url( $blogp ) . '">Blog</a>' . ( $cats ? '<span>/</span><a href="' . esc_url( get_category_link( $cats[0] ) ) . '"><b>' . esc_html( rego_cat_label( $cats[0] ) ) . '</b></a>' : '' ) . '</nav>';
$h .= '<h1 class="post-h1">' . esc_html( $title ) . '</h1><p class="post-meta"><span>' . esc_html( rego_tr_date( get_post_time( 'U' ) ) ) . '</span>' . ( $rt ? '<span>' . esc_html( rego_rt_text( $rt ) ) . '</span>' : '' ) . ( $cats ? '<span>' . esc_html( implode( ' · ', array_map( 'rego_cat_label', $cats ) ) ) . '</span>' : '' ) . '</p>';
if ( $img ) {
	$h .= '<figure class="post-cover" style="background:' . esc_attr( $bg ? $bg : '#2a2c2c' ) . '"><img src="' . esc_url( $img ) . '" alt="' . esc_attr( $title ) . '"' . ( $bg ? ' class="contain"' : '' ) . '></figure>';
}
$h .= '</div></section>';
echo $h; // phpcs:ignore
?>
<section class="section tight-top"><div class="container post-wrap"><div class="prose"><?php the_content(); ?></div>
<aside class="post-side">
	<div class="side-card toc" hidden><p class="badge muted">İçindekiler</p><ol></ol></div>
	<div class="side-card"><p class="badge muted">Hizmetlerimiz</p><a href="<?php echo esc_url( home_url( '/3d-tarama/' ) ); ?>">3D Tarama Hizmeti</a><a href="<?php echo esc_url( home_url( '/tersine-muhendislik/' ) ); ?>">Tersine Mühendislik</a><a href="<?php echo esc_url( home_url( '/kalite-kontrol/' ) ); ?>">Kalite Kontrol</a><a href="<?php echo esc_url( home_url( '/egitim-danismanlik/' ) ); ?>">Eğitim &amp; Danışmanlık</a></div>
	<div class="side-card cta"><p class="h5">Parçanız için teklif alın</p><p>Türkiye'nin her yerinde yerinde 3D tarama ve tersine mühendislik.</p><a class="btn" href="<?php echo esc_url( home_url( '/iletisim/' ) ); ?>">Teklif alın</a><a class="side-tel" href="tel:+908502424263">0850 242 42 63</a></div>
</aside></div></section>
<?php
$cat_ids = wp_list_pluck( $cats, 'term_id' );
$rel     = get_posts( array( 'numberposts' => 3, 'post__not_in' => array( $p->ID ), 'category__in' => $cat_ids ) );
if ( count( $rel ) < 3 ) {
	$rel = array_merge( $rel, get_posts( array( 'numberposts' => 3 - count( $rel ), 'post__not_in' => array_merge( array( $p->ID ), wp_list_pluck( $rel, 'ID' ) ) ) ) );
}
$h = '';
if ( $rel ) {
	$h .= '<section class="section tight-top"><div class="container vsec" style="gap:36px"><div class="rv"><h2 class="h2">Benzer yazılar</h2></div><div class="bl-grid">';
	foreach ( $rel as $r ) {
		$h .= rego_post_card( $r );
	}
	$h .= '</div><div class="sec-foot"><p>Tüm yazılara blog sayfasından göz atın.</p>' . rego_arrow_link( $blogp, 'Tüm yazılar' ) . '</div></div></section>';
}
$h .= '</article>' . rego_cta_band( 'Bu konuda <span class="serif">destek</span> mi gerekiyor?' );
echo $h; // phpcs:ignore
rego_doc_close();
