<?php
/**
 * Official manufacturer videos on the device pages (/cihazlar/<cihaz>/).
 * The device pages are rendered by the Rego Site plugin, so the section is placed
 * client-side: right before "Teknik özellikler" (fallback: before "Diğer cihazlar").
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function rego_cihaz_videolari() {
	$u = 'https://www.insvision3d.com';
	return array(
		'alphascan'  => array( 'ad' => 'AlphaScan', 'video' => $u . '/wp-content/themes/teke/file/07e9e9ee-dc2f-4b55-99e6-c2e6bdba0138.mp4', 'kapak' => $u . '/wp-content/themes/teke/picture/91772405-d6de-4d46-8b69-f59ee639dabe.jpg' ),
		'alphavista' => array( 'ad' => 'AlphaVista', 'video' => $u . '/wp-content/uploads/legacy-media/legacy-7ee8c715c8ee568c825743445894f56d.mp4', 'kapak' => $u . '/wp-content/themes/teke/assets/media/images/307eae76-1729-44b2-b99b-6b291de3621e.jpg' ),
		'vtrack'     => array( 'ad' => 'V-Track', 'video' => $u . '/wp-content/uploads/insv/v-track/036d4814263634d2-v-track-en-20261028.mp4', 'kapak' => $u . '/wp-content/themes/teke/picture/v-track-video-cover.jpg' ),
		'betascan'   => array( 'ad' => 'BetaScan Elite S1', 'video' => $u . '/wp-content/uploads/insv/auto-media/videos/8b87f6cde1f7aeb3-betascan-en.mp4', 'kapak' => '' ),
		'autoscan'   => array( 'ad' => 'AlphaAutoScan-400', 'video' => $u . '/wp-content/uploads/legacy-media/legacy-09765207db9e9dd3c7b5b7aa6d4508cd.mp4', 'kapak' => $u . '/wp-content/themes/teke/assets/media/images/d576d2f3-b7cd-44ac-a795-dbd39cce289c.png' ),
		'apex'       => array( 'ad' => 'Apex 3D', 'video' => $u . '/wp-content/uploads/insv/apex3d/c85a55fd04c2edfd-apex-3d-overseas.mp4', 'kapak' => '' ),
		'vprobe'     => array( 'ad' => 'V-Probe', 'video' => $u . '/wp-content/uploads/insv/v-probe/20261120-original/v-probe-demo-en.mp4', 'kapak' => $u . '/wp-content/uploads/insv/v-probe/20261120/v-probe-contact-probing.webp' ),
	);
}

/*
 * Videos hosted on the site itself. The manufacturer's server does not always let other sites play its files,
 * so these are downloaded once (from a fixed commit of the panel's GitHub repo) into uploads/rego-panel/video.
 */
define( 'REGO_MEDYA_SHA', '5107eb7bd77d61300546d4d1175ca5427a7f854e' );
function rego_cv_yerel_liste() {
	return array(
		'alphascan' => array( 'video' => 'alphascan.mp4', 'kapak' => 'alphascan-kapak.jpg' ),
	);
}
function rego_cv_dizin() {
	$u = wp_upload_dir();
	return array( trailingslashit( $u['basedir'] ) . 'rego-panel/video/', trailingslashit( $u['baseurl'] ) . 'rego-panel/video/' );
}
function rego_cv_kaynak( $dosya ) {
	return 'https://raw.githubusercontent.com/ferit1/rego-panel/' . REGO_MEDYA_SHA . '/medya/' . rawurlencode( $dosya );
}
/** Downloads missing local videos (one file per run, so a request never waits long). */
function rego_cv_indir() {
	if ( get_transient( 'rego_cv_kilit' ) ) {
		return;
	}
	list( $dir ) = rego_cv_dizin();
	foreach ( rego_cv_yerel_liste() as $v ) {
		foreach ( array( $v['kapak'], $v['video'] ) as $f ) {
			if ( file_exists( $dir . $f ) ) {
				continue;
			}
			$fail = (int) get_option( 'rego_cv_hata_' . md5( $f ), 0 );
			if ( $fail && time() - $fail < HOUR_IN_SECONDS ) {
				continue; // try again in an hour
			}
			set_transient( 'rego_cv_kilit', 1, 5 * MINUTE_IN_SECONDS );
			wp_mkdir_p( $dir );
			$tmp = $dir . $f . '.part';
			$res = wp_remote_get( rego_cv_kaynak( $f ), array( 'timeout' => 180, 'stream' => true, 'filename' => $tmp ) );
			$ok  = ! is_wp_error( $res ) && 200 === (int) wp_remote_retrieve_response_code( $res ) && file_exists( $tmp ) && filesize( $tmp ) > 1000;
			if ( $ok && @rename( $tmp, $dir . $f ) ) {
				delete_option( 'rego_cv_hata_' . md5( $f ) );
			} else {
				@unlink( $tmp );
				update_option( 'rego_cv_hata_' . md5( $f ), time(), false );
			}
			delete_transient( 'rego_cv_kilit' );
			return;
		}
	}
}
add_action( 'admin_init', 'rego_cv_indir' );
add_action( 'rego_hatirlatma_cron', 'rego_cv_indir' );
add_action( 'init', function () {
	if ( is_user_logged_in() && current_user_can( 'rego_ayarlar' ) ) {
		rego_cv_indir();
	}
}, 100 );

/** Local copy if present (falls back to the repo file, then to the manufacturer's). */
function rego_cv_video( $slug, $c ) {
	$l = rego_cv_yerel_liste();
	if ( empty( $l[ $slug ] ) ) {
		return $c;
	}
	list( $dir, $url ) = rego_cv_dizin();
	foreach ( array( 'video', 'kapak' ) as $k ) {
		$f = $l[ $slug ][ $k ];
		if ( file_exists( $dir . $f ) ) {
			$c[ $k ] = $url . $f . '?v=' . filemtime( $dir . $f );
		} elseif ( 'kapak' === $k ) {
			$c[ $k ] = rego_cv_kaynak( $f );
		}
	}
	if ( ! file_exists( $dir . $l[ $slug ]['video'] ) ) {
		$c['yedek'] = rego_cv_kaynak( $l[ $slug ]['video'] );
	}
	return $c;
}

function rego_cihaz_slug() {
	$yol = trim( (string) wp_parse_url( isset( $_SERVER['REQUEST_URI'] ) ? wp_unslash( $_SERVER['REQUEST_URI'] ) : '', PHP_URL_PATH ), '/' ); // phpcs:ignore
	return preg_match( '#^cihazlar/([a-z0-9-]+)$#', $yol, $m ) ? $m[1] : '';
}

add_action( 'wp_footer', function () {
	if ( is_admin() ) {
		return;
	}
	$slug = rego_cihaz_slug();
	$v    = rego_cihaz_videolari();
	if ( ! $slug || empty( $v[ $slug ] ) ) {
		return;
	}
	$c = rego_cv_video( $slug, $v[ $slug ] );
	?>
<template id="rego-cihaz-video-tpl">
	<section class="rego-cv" aria-labelledby="rego-cv-h">
		<div class="rego-cv-in">
			<div class="rego-cv-yazi">
				<span class="rego-cv-etiket">Video</span>
				<h2 id="rego-cv-h"><?php echo esc_html( $c['ad'] ); ?> iş başında</h2>
				<p>Cihazın gerçek bir uygulamada nasıl tarama yaptığını izleyin. Cihazı kendi parçanızla denemek için ücretsiz demo talep edebilirsiniz.</p>
				<a class="rego-cv-btn" href="<?php echo esc_url( home_url( '/iletisim/' ) ); ?>">Demo talep et</a>
			</div>
			<div class="rego-cv-video">
				<video controls playsinline preload="none"<?php echo $c['kapak'] ? ' poster="' . esc_url( $c['kapak'] ) . '"' : ''; ?>>
					<?php if ( ! empty( $c['yedek'] ) ) : ?><source src="<?php echo esc_url( $c['yedek'] ); ?>" type="video/mp4"><?php endif; ?>
					<source src="<?php echo esc_url( $c['video'] ); ?>" type="video/mp4">
				</video>
				<small>Video: InsVision (üretici)</small>
			</div>
		</div>
	</section>
</template>
<style>
.rego-cv{padding:56px 16px;background:#141515;color:#f2f2f2}
.rego-cv-in{max-width:1180px;margin:0 auto;display:grid;grid-template-columns:minmax(0,5fr) minmax(0,8fr);gap:40px;align-items:center}
.rego-cv-etiket{display:inline-block;font-size:12px;letter-spacing:.12em;text-transform:uppercase;color:#7fb2ff;margin-bottom:10px}
.rego-cv h2{margin:0 0 14px;color:#fff;font-size:clamp(24px,3vw,34px);line-height:1.2}
.rego-cv p{margin:0 0 22px;color:#c9c9c9;line-height:1.6}
.rego-cv-btn{display:inline-block;padding:12px 22px;border-radius:8px;background:#2563eb;color:#fff!important;text-decoration:none;font-weight:600}
.rego-cv-btn:hover{background:#1d4fd8}
.rego-cv-video video{display:block;width:100%;aspect-ratio:16/9;object-fit:cover;background:#000;border-radius:14px;box-shadow:0 18px 40px rgba(0,0,0,.35)}
.rego-cv-video small{display:block;margin-top:8px;color:#8a8a8a;font-size:12px;text-align:right}
@media (max-width:860px){.rego-cv{padding:40px 16px}.rego-cv-in{grid-template-columns:1fr;gap:22px}.rego-cv-video{order:-1}}
</style>
<script>
(function () {
	var tpl = document.getElementById('rego-cihaz-video-tpl');
	if (!tpl || document.querySelector('.rego-cv')) return;
	function bul(metin) {
		var hs = document.querySelectorAll('h2');
		for (var i = 0; i < hs.length; i++) { if (hs[i].textContent.trim().toLocaleLowerCase('tr').indexOf(metin) === 0) return hs[i]; }
		return null;
	}
	// The top-level block that holds a heading (its section, or the child of the main content wrapper).
	function blok(h) {
		var s = h.closest('section'); if (s) return s;
		var main = document.getElementById('icerik') || document.querySelector('main') || document.body, el = h;
		while (el.parentElement && el.parentElement !== main) el = el.parentElement;
		return el;
	}
	var h = bul('teknik özellikler') || bul('diğer cihazlar');
	var node = tpl.content.cloneNode(true);
	// Use the page's own "Demo talep et" link so the button goes where the others do.
	var demo = [].slice.call(document.querySelectorAll('a')).filter(function (x) { return /demo talep/i.test(x.textContent); })[0];
	if (demo) { var bt = node.querySelector('.rego-cv-btn'); bt.href = demo.href; if (demo.getAttribute('data-rego-modal')) bt.setAttribute('data-rego-modal', demo.getAttribute('data-rego-modal')); }
	if (h) { var b = blok(h); b.parentNode.insertBefore(node, b); }
	else { var m = document.getElementById('icerik') || document.querySelector('main'); if (m) m.appendChild(node); }
})();
</script>
	<?php
}, 20 );
