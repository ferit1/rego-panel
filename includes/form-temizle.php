<?php
/**
 * Keeps contact-form messages readable: strips technical fields that the site form
 * stores along with the visitor's answers (reCAPTCHA token, nonces, referer, honeypot…).
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** True when the text looks like a form dump that carries technical fields. */
function rego_form_kirli( $text ) {
	return is_string( $text ) && preg_match( '/(g-recaptcha-response|h-captcha-response|cf-turnstile-response|_wpnonce|_wp_http_referer)\s*:/i', $text );
}

/** Removes "key: value" lines whose key is a technical field. */
function rego_form_temizle( $text ) {
	if ( ! rego_form_kirli( $text ) ) {
		return $text;
	}
	$anahtar = '(?:g-recaptcha-response|h-captcha-response|cf-turnstile-response|recaptcha[a-z0-9_-]*|[a-z0-9_-]*nonce[a-z0-9_-]*|_wp_http_referer|_[a-z0-9_-]+|action|token|[a-z0-9_-]*_token|honeypot|hp_[a-z0-9_-]*|[a-z0-9_-]*_hp)';
	// Paragraph form: <p>key: value</p>
	$text = preg_replace( '#<p>\s*' . $anahtar . '\s*:[^<]*</p>\s*#i', '', $text );
	// Line form: key: value followed by <br>, newline or end of text.
	$text = preg_replace( '#(^|\n|<br\s*/?>)[ \t]*' . $anahtar . '[ \t]*:[^\n<]*(?=\n|<br|<|$)#i', '$1', $text );
	// Tidy the empty lines left behind.
	$text = preg_replace( '#(<br\s*/?>\s*){2,}#i', '<br />', $text );
	$text = preg_replace( "#\n{3,}#", "\n\n", $text );
	$text = preg_replace( '#(<br\s*/?>\s*)+</p>#i', '</p>', $text );
	$text = preg_replace( '#<p>\s*</p>#i', '', $text );
	return trim( $text );
}

/* Messages saved from now on. */
add_filter( 'wp_insert_post_data', function ( $data ) {
	if ( in_array( $data['post_type'], array( 'post', 'page', 'revision', 'attachment', 'nav_menu_item' ), true ) ) {
		return $data;
	}
	$c = wp_unslash( $data['post_content'] );
	if ( rego_form_kirli( $c ) ) {
		$data['post_content'] = wp_slash( rego_form_temizle( $c ) );
	}
	return $data;
}, 99 );

/* Notification e-mails about new messages. */
add_filter( 'wp_mail', function ( $args ) {
	if ( isset( $args['message'] ) && rego_form_kirli( $args['message'] ) ) {
		$args['message'] = rego_form_temizle( $args['message'] );
	}
	return $args;
}, 99 );

/** One-off cleanup of messages that were already saved. */
function rego_form_eski_temizle() {
	global $wpdb;
	$ids = $wpdb->get_col( "SELECT ID FROM {$wpdb->posts} WHERE post_type NOT IN ('post','page','revision','attachment','nav_menu_item') AND ( post_content LIKE '%g-recaptcha-response%' OR post_content LIKE '%cf-turnstile-response%' OR post_content LIKE '%h-captcha-response%' OR post_content LIKE '%_wpnonce%' )" ); // phpcs:ignore
	$n = 0;
	foreach ( $ids as $id ) {
		$p = get_post( $id );
		$c = rego_form_temizle( $p->post_content );
		if ( $c !== $p->post_content ) {
			$wpdb->update( $wpdb->posts, array( 'post_content' => $c ), array( 'ID' => $id ) ); // phpcs:ignore
			clean_post_cache( $id );
			$n++;
		}
	}
	return $n;
}
