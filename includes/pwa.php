<?php
/**
 * Rego Panel as an installable app (PWA): manifest, a small service worker and app icons.
 * The panel is never cached (it carries per-user security keys); the worker only shows a
 * "no connection" page when the phone is offline.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function rego_pwa_panel_url() {
	$id = function_exists( 'rego_panel_page_id' ) ? rego_panel_page_id() : 0;
	return $id ? get_permalink( $id ) : home_url( '/panel/' );
}

add_action( 'init', function () {
	if ( isset( $_GET['rego-manifest'] ) ) { // phpcs:ignore
		$url   = rego_pwa_panel_url();
		$scope = wp_make_link_relative( trailingslashit( $url ) );
		nocache_headers();
		header( 'Content-Type: application/manifest+json; charset=utf-8' );
		echo wp_json_encode( array(
			'name'             => 'Rego Panel',
			'short_name'       => 'Rego Panel',
			'description'      => 'Rego Technology iş takip paneli',
			'id'               => $scope,
			'start_url'        => $scope,
			'scope'            => $scope,
			'display'          => 'standalone',
			'orientation'      => 'any',
			'background_color' => '#1F4FB8',
			'theme_color'      => '#1F4FB8',
			'lang'             => 'tr',
			'icons'            => array(
				array( 'src' => REGO_PANEL_URL . 'assets/app-192.png', 'sizes' => '192x192', 'type' => 'image/png', 'purpose' => 'any' ),
				array( 'src' => REGO_PANEL_URL . 'assets/app-512.png', 'sizes' => '512x512', 'type' => 'image/png', 'purpose' => 'any' ),
				array( 'src' => REGO_PANEL_URL . 'assets/app-maskable-512.png', 'sizes' => '512x512', 'type' => 'image/png', 'purpose' => 'maskable' ),
			),
		), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE );
		exit;
	}
	if ( isset( $_GET['rego-sw'] ) ) { // phpcs:ignore
		header( 'Content-Type: application/javascript; charset=utf-8' );
		header( 'Service-Worker-Allowed: /' );
		header( 'Cache-Control: no-cache' );
		?>
/* Rego Panel service worker: no caching, only an offline notice for page loads. */
self.addEventListener('install', function () { self.skipWaiting(); });
self.addEventListener('activate', function (e) { e.waitUntil(self.clients.claim()); });
self.addEventListener('fetch', function (e) {
  if (e.request.mode !== 'navigate') return;
  e.respondWith(fetch(e.request).catch(function () {
    return new Response('<!doctype html><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Rego Panel</title><body style="margin:0;display:grid;place-items:center;min-height:100vh;font-family:system-ui,sans-serif;background:#1F4FB8;color:#fff;text-align:center;padding:24px"><div><h1 style="font-size:22px">İnternet bağlantısı yok</h1><p>Bağlantı gelince sayfayı yenileyin.</p><button onclick="location.reload()" style="font:inherit;padding:10px 18px;border:0;border-radius:10px;background:#fff;color:#1F4FB8;font-weight:600">Yenile</button></div></body>', { headers: { 'Content-Type': 'text/html; charset=utf-8' } });
  }));
});
		<?php
		exit;
	}
}, 1 );

/** Tags for the <head> of the panel page. */
function rego_pwa_head() {
	echo '<link rel="manifest" href="' . esc_url( home_url( '/?rego-manifest=1' ) ) . '">' . "\n";
	echo '<meta name="theme-color" content="#1F4FB8">' . "\n";
	echo '<meta name="mobile-web-app-capable" content="yes">' . "\n";
	echo '<meta name="apple-mobile-web-app-capable" content="yes">' . "\n";
	echo '<meta name="apple-mobile-web-app-title" content="Rego Panel">' . "\n";
	echo '<meta name="apple-mobile-web-app-status-bar-style" content="default">' . "\n";
	echo '<link rel="apple-touch-icon" href="' . esc_url( REGO_PANEL_URL . 'assets/app-180.png' ) . '">' . "\n";
}

/** Registers the worker and offers an "install" button where the browser supports it. */
function rego_pwa_footer() {
	$sw    = home_url( '/?rego-sw=1' );
	$scope = wp_make_link_relative( trailingslashit( rego_pwa_panel_url() ) );
	?>
<script>
(function () {
  if ('serviceWorker' in navigator) {
    navigator.serviceWorker.register(<?php echo wp_json_encode( $sw ); ?>, { scope: <?php echo wp_json_encode( $scope ); ?> }).catch(function () {});
  }
  var ip = null;
  window.addEventListener('beforeinstallprompt', function (e) {
    e.preventDefault(); ip = e;
    try { if (localStorage.getItem('rego_app_kapat')) return; } catch (x) {}
    var b = document.createElement('div');
    b.className = 'app-kur';
    b.innerHTML = '<span>Rego Panel’i uygulama olarak yükleyin</span><button type="button" class="btn sm primary">Yükle</button><button type="button" class="btn sm" aria-label="Kapat">✕</button>';
    document.body.appendChild(b);
    var bt = b.querySelectorAll('button');
    bt[0].onclick = function () { ip.prompt(); ip.userChoice.then(function () { b.remove(); ip = null; }); };
    bt[1].onclick = function () { b.remove(); try { localStorage.setItem('rego_app_kapat', '1'); } catch (x) {} };
  });
  window.addEventListener('appinstalled', function () { var b = document.querySelector('.app-kur'); if (b) b.remove(); });
})();
</script>
	<?php
}
