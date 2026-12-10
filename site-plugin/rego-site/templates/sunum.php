<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$rs_ver   = REGO_SITE_VER . '.' . filemtime( REGO_SITE_DIR . 'assets/sunum.js' );
$rs_fonts = rego_sunum_fonts_href();
list( $rs_dir, $rs_url ) = rego_sunum_media_dir();
$rs_locked = post_password_required();
$rs_wrong  = $rs_locked && isset( $_COOKIE[ 'wp-postpass_' . COOKIEHASH ] );
$rs_logo   = file_exists( $rs_dir . '/ba57eb2705f2be6597184235851b8a29.png' ) ? $rs_url . '/ba57eb2705f2be6597184235851b8a29.png' : '';
?><!doctype html>
<html lang="tr">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<meta name="robots" content="noindex, nofollow">
<title>Rego Technology Sunum</title>
<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<?php if ( $rs_fonts ) : ?><link rel="stylesheet" href="<?php echo esc_url( $rs_fonts ); ?>"><?php endif; ?>
<link rel="stylesheet" href="<?php echo esc_url( REGO_SITE_URL . 'assets/sunum.css?v=' . $rs_ver ); ?>">
<?php if ( has_site_icon() ) : ?><link rel="icon" href="<?php echo esc_url( get_site_icon_url( 64 ) ); ?>"><?php endif; ?>
</head>
<body>
<?php if ( $rs_locked ) : ?>
<main class="rs-lock">
	<div class="rs-card">
		<?php if ( $rs_logo ) : ?><img src="<?php echo esc_url( $rs_logo ); ?>" alt="REGO technology"><?php endif; ?>
		<h1>Kurumsal Sunum</h1>
		<p>Bu sunum yalnızca davet edilen kişilere açıktır. Size iletilen şifreyi girin.</p>
		<?php if ( $rs_wrong ) : ?><p class="rs-err" role="alert">Şifre hatalı. Lütfen tekrar deneyin.</p><?php endif; ?>
		<form action="<?php echo esc_url( site_url( 'wp-login.php?action=postpass', 'login_post' ) ); ?>" method="post">
			<input name="post_password" type="password" placeholder="Şifre" aria-label="Şifre" autocomplete="current-password" required autofocus>
			<button type="submit">Sunumu aç</button>
		</form>
		<a href="<?php echo esc_url( home_url( '/' ) ); ?>">regotechnology.com</a>
	</div>
</main>
<?php else : ?>
<?php if ( ! is_dir( $rs_dir ) && current_user_can( 'manage_options' ) ) : ?>
<div style="position:fixed;top:0;left:0;right:0;z-index:20;padding:12px 18px;background:#b32d2e;color:#fff;font:14px/1.4 system-ui,sans-serif">Sunum görselleri bulunamadı: <b>rego-sunum-medya.zip</b> dosyasını cPanel → Dosya Yöneticisi’nde <code>wp-content/uploads</code> klasörüne yükleyip “Ayıkla” deyin. (Bu uyarıyı yalnızca yöneticiler görür.)</div>
<?php endif; ?>
<div id="rs-deck" aria-roledescription="sunum">
	<div id="rs-stage"><?php echo rego_sunum_html(); // phpcs:ignore -- deck markup built by the plugin ?></div>
</div>
<div class="rs-prog" aria-hidden="true"></div>
<div class="rs-hint">← → ile ilerleyin · G: tüm slaytlar · numara + Enter: o slayta git · F: tam ekran</div>
<nav class="rs-bar" aria-label="Sunum kontrolleri">
	<button type="button" data-rs="prev" aria-label="Önceki slayt"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6"/></svg></button>
	<span class="rs-n">1 / 1</span>
	<button type="button" data-rs="next" aria-label="Sonraki slayt"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="m9 18 6-6-6-6"/></svg></button>
	<button type="button" data-rs="grid" aria-label="Tüm slaytlar"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/></svg></button>
	<button type="button" data-rs="full" aria-label="Tam ekran"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M8 3H5a2 2 0 0 0-2 2v3M21 8V5a2 2 0 0 0-2-2h-3M3 16v3a2 2 0 0 0 2 2h3M16 21h3a2 2 0 0 0 2-2v-3"/></svg></button>
</nav>
<script src="<?php echo esc_url( REGO_SITE_URL . 'assets/sunum.js?v=' . $rs_ver ); ?>"></script>
<?php endif; ?>
</body>
</html>
