<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function rego_register_types() {
	register_post_type( 'rego_mesaj', array(
		'labels'          => array(
			'name'          => 'Form Mesajları',
			'singular_name' => 'Form Mesajı',
			'menu_name'     => 'Form Mesajları',
			'all_items'     => 'Form Mesajları',
			'edit_item'     => 'Mesaj',
			'not_found'     => 'Henüz mesaj yok.',
		),
		'public'          => false,
		'show_ui'         => true,
		'show_in_menu'    => 'rego-setup',
		'supports'        => array( 'title', 'editor' ),
		'capability_type' => 'post',
		'capabilities'    => array( 'create_posts' => 'do_not_allow' ),
		'map_meta_cap'    => true,
	) );
}
add_action( 'init', 'rego_register_types' );

function rego_form_handler() {
	$lvl = ob_get_level();
	ob_start();
	// honeypot
	if ( ! empty( $_POST['rg_web'] ) ) {
		wp_send_json_success( array( 'msg' => 'Teşekkürler.' ) );
	}
	$ip  = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
	$key = 'rego_rl_' . md5( $ip );
	$n   = (int) get_transient( $key );
	if ( $n >= 5 ) {
		wp_send_json_error( array( 'msg' => 'Çok fazla deneme yaptınız. Lütfen birkaç dakika sonra tekrar deneyin ya da bizi arayın.' ) );
	}
	$human = rego_verify_human( $ip );
	if ( true !== $human ) {
		wp_send_json_error( array( 'msg' => $human, 'cap' => 1 ) );
	}
	set_transient( $key, $n + 1, 10 * MINUTE_IN_SECONDS );

	$fields = isset( $_POST['f'] ) && is_array( $_POST['f'] ) ? wp_unslash( $_POST['f'] ) : array();
	$clean  = array();
	$email  = '';
	$name   = '';
	foreach ( $fields as $label => $val ) {
		$label = sanitize_text_field( $label );
		$val   = sanitize_textarea_field( $val );
		if ( '' === $label ) {
			continue;
		}
		// technical fields (reCAPTCHA answer, nonces, honeypot…) are not part of the message
		if ( preg_match( '/^(g-recaptcha-response|h-captcha-response|cf-turnstile-response|recaptcha|_wp|_wpnonce|nonce|action|token|honeypot|hp_|lang$)/i', $label ) || preg_match( '/(nonce|_token|_hp)$/i', $label ) ) {
			continue;
		}
		$clean[ $label ] = $val;
		if ( ! $email && is_email( $val ) ) {
			$email = $val;
		}
		if ( ! $name && preg_match( '/ad/i', $label ) && ! is_email( $val ) ) {
			$name = $val;
		}
	}
	if ( ! $clean || ! $email ) {
		wp_send_json_error( array( 'msg' => 'Ad soyad ve geçerli bir e-posta adresi girin.' ) );
	}
	$page = isset( $_POST['page'] ) ? esc_url_raw( wp_unslash( $_POST['page'] ) ) : '';
	$body = '';
	foreach ( $clean as $k => $v ) {
		$body .= $k . ': ' . $v . "\n";
	}
	$body .= "\nKVKK Aydınlatma Metni: okundu ve onaylandı (" . current_time( 'd.m.Y H:i' ) . ")";
	$body .= "\nSayfa: " . $page . "\nIP: " . $ip . "\nTarih: " . current_time( 'mysql' );

	$firma = '';
	foreach ( $clean as $k => $v ) {
		if ( ! $firma && preg_match( '/^firma/iu', $k ) && '' !== trim( $v ) ) {
			$firma = trim( $v );
		}
	}
	try {
		wp_insert_post( array(
			'post_type'    => 'rego_mesaj',
			'post_status'  => 'private',
			'post_title'   => ( $name ? $name : $email ) . ( $firma ? ' (' . $firma . ')' : '' ) . ' – ' . current_time( 'd.m.Y H:i' ),
			'post_content' => $body,
		) );
	} catch ( Throwable $e ) {
		// a notification hook failed after the message was saved: the visitor still gets the "received" answer
		error_log( 'rego_form kayıt: ' . $e->getMessage() );
	}

	rego_send_form_mail( $clean, $name, $email, $page );
	while ( ob_get_level() > $lvl ) {
		ob_end_clean();
	}
	wp_send_json_success( array( 'msg' => 'Teşekkürler, mesajınız bize ulaştı. En kısa sürede dönüş yapacağız.' ) );
}
add_action( 'wp_ajax_rego_form', 'rego_form_handler' );
add_action( 'wp_ajax_nopriv_rego_form', 'rego_form_handler' );

function rego_form_recipients() {
	return array_filter( array_map( 'trim', explode( ',', get_option( 'rego_form_email', 'info@regotechnology.com' ) ) ), 'is_email' );
}

/** From address on the site's own domain (mail from other domains is often marked as spam). */
function rego_mail_from() {
	$host = wp_parse_url( home_url(), PHP_URL_HOST );
	$host = preg_replace( '/^www\./', '', (string) $host );
	foreach ( rego_form_recipients() as $r ) {
		if ( $host && substr( strtolower( $r ), -strlen( '@' . $host ) ) === '@' . strtolower( $host ) ) {
			return $r;
		}
	}
	return 'wordpress@' . $host;
}

function rego_send_form_mail( $fields, $name, $email, $page ) {
	$rows = '';
	foreach ( $fields as $k => $v ) {
		$rows .= '<tr><td style="padding:10px 14px;border-bottom:1px solid #eee;color:#666;font-size:13px;white-space:nowrap;vertical-align:top">' . esc_html( $k ) . '</td><td style="padding:10px 14px;border-bottom:1px solid #eee;font-size:15px;color:#111">' . nl2br( esc_html( $v ) ) . '</td></tr>';
	}
	$html  = '<div style="font-family:Arial,sans-serif;max-width:620px;margin:0 auto">';
	$html .= '<p style="margin:0 0 6px;font-size:12px;letter-spacing:.1em;text-transform:uppercase;color:#3FBF95;font-weight:bold">Web sitesi formu</p>';
	$html .= '<h2 style="margin:0 0 16px;font-size:20px;color:#111">' . esc_html( $name ? $name : $email ) . ' size yazdı</h2>';
	$html .= '<table style="width:100%;border-collapse:collapse;border:1px solid #eee">' . $rows . '</table>';
	$html .= '<p style="margin:16px 0 0;font-size:13px;color:#888">Gönderildiği sayfa: ' . esc_html( $page ) . '<br>Tarih: ' . esc_html( current_time( 'd.m.Y H:i' ) ) . '<br>KVKK Aydınlatma Metni: gönderen tarafından onaylandı.<br>Yanıtla dediğinizde mesaj doğrudan ' . esc_html( $email ) . ' adresine gider.</p></div>';
	$from    = rego_mail_from();
	$headers = array(
		'Content-Type: text/html; charset=UTF-8',
		'From: Rego Technology Web <' . $from . '>',
		'Reply-To: ' . ( $name ? $name : $email ) . ' <' . $email . '>',
	);
	try {
		return wp_mail( rego_form_recipients(), 'Yeni teklif talebi: ' . ( $name ? $name : $email ) . ( ! empty( $fields['Firma'] ) ? ' (' . $fields['Firma'] . ')' : '' ), $html, $headers );
	} catch ( Throwable $e ) {
		error_log( 'rego_form mail: ' . $e->getMessage() );
		return false;
	}
}

/* settings page: send a test e-mail */
add_action( 'admin_post_rego_test_mail', function () {
	if ( ! current_user_can( 'manage_options' ) || ! check_admin_referer( 'rego_test_mail' ) ) {
		wp_die( 'Yetki yok' );
	}
	global $phpmailer;
	$ok  = rego_send_form_mail( array( 'Ad soyad' => 'Test Gönderimi', 'Mesaj' => 'Bu bir deneme e-postasıdır. Bu e-postayı görüyorsanız formdan gelen talepler de size ulaşır.' ), 'Test Gönderimi', get_option( 'admin_email' ), admin_url() );
	$err = ( ! $ok && isset( $phpmailer ) && ! empty( $phpmailer->ErrorInfo ) ) ? $phpmailer->ErrorInfo : '';
	wp_safe_redirect( add_query_arg( array( 'page' => 'rego-settings', 'rego_mail' => $ok ? 'ok' : 'fail', 'rego_err' => rawurlencode( substr( $err, 0, 200 ) ) ), admin_url( 'admin.php' ) ) );
	exit;
} );
