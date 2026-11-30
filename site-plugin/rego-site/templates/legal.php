<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
rego_doc_open();
the_post();
$crumb = '<nav class="crumb" aria-label="Konum"><a href="' . esc_url( home_url( '/' ) ) . '">Ana sayfa</a><span>/</span><b>' . esc_html( get_the_title() ) . '</b></nav>';
// title = page title; the line under it = the page's "Özet" (empty = no line). Both are edited in Sayfalar → Düzenle.
echo rego_hero_box( $crumb, esc_html( get_the_title() ), esc_html( trim( get_post_field( 'post_excerpt', get_the_ID() ) ) ) ); // phpcs:ignore
?>
<section class="section tight-top"><div class="container legal-wrap"><div class="prose"><?php the_content(); ?></div></div></section>
<?php
rego_doc_close();
