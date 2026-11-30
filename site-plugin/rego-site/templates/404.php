<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
status_header( 404 );
rego_doc_open();
$crumb = '<nav class="crumb" aria-label="Konum"><a href="' . esc_url( home_url( '/' ) ) . '">Ana sayfa</a><span>/</span><b>Sayfa bulunamadı</b></nav>';
echo rego_hero_box( $crumb, 'Sayfa <span class="serif">bulunamadı</span>', 'Aradığınız sayfa taşınmış ya da kaldırılmış olabilir. Ana sayfadan ya da hizmetlerimizden devam edebilirsiniz.' ); // phpcs:ignore
echo '<section class="section tight-top"><div class="container"><div class="row" style="display:flex;gap:12px;flex-wrap:wrap"><a class="btn" href="' . esc_url( home_url( '/' ) ) . '">Ana sayfa</a><a class="btn ghost" href="' . esc_url( home_url( '/iletisim/' ) ) . '">İletişim</a></div></div></section>'; // phpcs:ignore
rego_doc_close();
