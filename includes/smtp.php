<?php
/**
 * E-posta gönderimi: sitenin mailleri (form bildirimi, Gmail kopyası) isteğe bağlı olarak
 * bir e-posta hesabının SMTP sunucusu üzerinden, kullanıcı adı ve şifreyle gönderilir.
 * Şifre tarayıcıya hiç gönderilmez.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function rego_smtp_hazir( $s = null ) {
	$s = $s ? $s : rego_settings();
	return ! empty( $s['smtp_aktif'] ) && ! empty( $s['smtp_host'] ) && ! empty( $s['smtp_kullanici'] ) && ! empty( $s['smtp_sifre'] );
}

add_action( 'phpmailer_init', function ( $m ) {
	$s = rego_settings();
	if ( ! rego_smtp_hazir( $s ) ) {
		return;
	}
	$m->isSMTP();
	$m->Host       = $s['smtp_host'];
	$m->Port       = (int) ( $s['smtp_port'] ? $s['smtp_port'] : 465 );
	$m->SMTPAuth   = true;
	$m->Username   = $s['smtp_kullanici'];
	$m->Password   = $s['smtp_sifre'];
	$g             = isset( $s['smtp_guvenlik'] ) ? $s['smtp_guvenlik'] : 'ssl';
	$m->SMTPSecure = in_array( $g, array( 'ssl', 'tls' ), true ) ? $g : '';
	$m->SMTPAutoTLS = '' !== $m->SMTPSecure;
	$m->Timeout    = 20;
	// most mail servers only accept mail sent "from" the account that logged in
	if ( is_email( $s['smtp_kullanici'] ) ) {
		$ad = $m->FromName ? $m->FromName : 'Rego Technology Web';
		$m->setFrom( $s['smtp_kullanici'], $ad, false );
		$m->Sender = $s['smtp_kullanici'];
	}
} );

add_action( 'rest_api_init', function () {
	register_rest_route( 'rego/v1', '/mail-test', array(
		'methods'             => 'POST',
		'permission_callback' => function () { return current_user_can( 'rego_ayarlar' ); },
		'callback'            => function () {
			$hata = '';
			$yakala = function ( $e ) use ( &$hata ) {
				$hata = $e->get_error_message();
			};
			add_action( 'wp_mail_failed', $yakala );
			$alici = array_unique( array_filter( array( 'technologyrego@gmail.com', wp_get_current_user()->user_email ), 'is_email' ) );
			$s     = rego_settings();
			$yol   = rego_smtp_hazir( $s ) ? 'SMTP (' . $s['smtp_host'] . ')' : 'sunucunun kendi mail gönderimi (SMTP kapalı)';
			try {
				$ok = wp_mail( $alici, 'Rego Panel e-posta testi', "Bu mail Rego Panel'den test için gönderildi.\nGönderim yolu: " . $yol . "\nTarih: " . wp_date( 'd.m.Y H:i' ) );
			} catch ( Throwable $e ) {
				$ok   = false;
				$hata = $e->getMessage();
			}
			remove_action( 'wp_mail_failed', $yakala );
			return array(
				'ok'    => (bool) $ok,
				'sonuc' => $ok
					? 'Gönderildi (' . $yol . '): ' . implode( ', ', $alici ) . '. Birkaç dakika içinde gelmezse Spam klasörüne bakın; hiç gelmiyorsa SMTP ayarını açın.'
					: 'Gönderilemedi (' . $yol . '): ' . ( $hata ? $hata : 'sunucu nedenini bildirmedi' ),
			);
		},
	) );
} );

/* Bilgileri hazır doldur (hosting'in "Posta istemcisi ayarları" sayfasındaki değerler); şifreyi kullanıcı girer. */
add_action( 'init', function () {
	if ( get_option( 'rego_smtp_varsayilan' ) ) {
		return;
	}
	$s = get_option( 'rego_panel_settings', array() );
	if ( ! is_array( $s ) ) {
		return;
	}
	$s += array( 'smtp_host' => '', 'smtp_port' => 0, 'smtp_guvenlik' => '', 'smtp_kullanici' => '' );
	if ( '' === $s['smtp_host'] ) {
		$s['smtp_host'] = 'mail.regotechnology.com';
	}
	if ( ! $s['smtp_port'] ) {
		$s['smtp_port'] = 465;
	}
	if ( '' === $s['smtp_guvenlik'] ) {
		$s['smtp_guvenlik'] = 'ssl';
	}
	if ( '' === $s['smtp_kullanici'] ) {
		$s['smtp_kullanici'] = 'info@regotechnology.com';
	}
	if ( ! isset( $s['smtp_aktif'] ) ) {
		$s['smtp_aktif'] = 1; // takes effect only once the password is entered
	}
	update_option( 'rego_panel_settings', $s, false );
	update_option( 'rego_smtp_varsayilan', 1, false );
} );
