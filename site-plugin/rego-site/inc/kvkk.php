<?php
/* KVKK aydınlatma metni sayfası + form doğrulaması (Google reCAPTCHA “Ben robot değilim”) */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* ---------------------------------------------------------------- KVKK page */
add_action( 'init', function () {
	add_post_type_support( 'page', 'excerpt' ); // "Özet" box = the line under the page title on legal pages
} );
function rego_kvkk_page_id() {
	$id = (int) get_option( 'rego_kvkk_page' );
	if ( ! $id && function_exists( 'rego_find_by_key' ) ) {
		$id = rego_find_by_key( 'kvkk' );
	}
	if ( $id && 'page' === get_post_type( $id ) && 'trash' !== get_post_status( $id ) ) {
		return $id;
	}
	return 0;
}

function rego_kvkk_url() {
	$id = rego_kvkk_page_id();
	return $id ? get_permalink( $id ) : home_url( '/kvkk-aydinlatma-metni/' );
}

function rego_kvkk_default_content() {
	$mail = 'info@regotechnology.com';
	$adr  = 'Tabakhane Mah., Mehmet Akif Ersoy Cd. No: 53/A, 54200 Erenler / Sakarya';
	$p    = function ( $t ) {
		return "<!-- wp:paragraph -->\n<p>" . $t . "</p>\n<!-- /wp:paragraph -->\n\n";
	};
	$h    = function ( $t ) {
		return "<!-- wp:heading -->\n<h2 class=\"wp-block-heading\">" . $t . "</h2>\n<!-- /wp:heading -->\n\n";
	};
	$l    = function ( $items ) {
		return "<!-- wp:list -->\n<ul class=\"wp-block-list\">" . implode( '', array_map( function ( $i ) {
			return "<!-- wp:list-item -->\n<li>" . $i . "</li>\n<!-- /wp:list-item -->";
		}, $items ) ) . "</ul>\n<!-- /wp:list -->\n\n";
	};
	return $p( 'Bu metin, 6698 sayılı Kişisel Verilerin Korunması Kanunu’nun (“KVKK”) 10. maddesi uyarınca, web sitemizdeki iletişim ve teklif formları aracılığıyla paylaştığınız kişisel verilerin nasıl işlendiği hakkında sizi bilgilendirmek amacıyla hazırlanmıştır.' )
		. $h( '1. Veri sorumlusu' )
		. $p( 'Rego Technology<br>Adres: ' . $adr . '<br>E-posta: <a href="mailto:' . $mail . '">' . $mail . '</a><br>Telefon: <a href="tel:+908502424263">0850 242 42 63</a>' )
		. $h( '2. İşlenen kişisel veriler' )
		. $p( 'Formu doldurduğunuzda; ad soyad, telefon numarası, e-posta adresi, ilgilendiğiniz hizmet ve mesajınızda paylaştığınız proje bilgileri ile formun gönderildiği tarih, sayfa ve IP adresi işlenir.' )
		. $h( '3. İşleme amaçları' )
		. $l( array( 'Talebinize ve sorularınıza dönüş yapmak,', 'Teklif hazırlamak ve sunmak,', 'Demo, eğitim ve hizmet süreçlerini planlamak,', 'Formun kötüye kullanılmasını (spam) önlemek ve bilgi güvenliğini sağlamak.' ) )
		. $h( '4. Hukuki sebep ve toplama yöntemi' )
		. $p( 'Kişisel verileriniz, web sitemizdeki form aracılığıyla elektronik ortamda toplanır ve KVKK’nın 5/2-c maddesindeki “bir sözleşmenin kurulması veya ifasıyla doğrudan doğruya ilgili olması” ile 5/2-f maddesindeki “veri sorumlusunun meşru menfaatleri için veri işlenmesinin zorunlu olması” hukuki sebeplerine dayanılarak işlenir.' )
		. $h( '5. Aktarım' )
		. $p( 'Verileriniz üçüncü kişilere satılmaz ve pazarlama amacıyla paylaşılmaz. Yalnızca web sitesi barındırma ve e-posta hizmetlerini aldığımız hizmet sağlayıcıların sistemlerinde saklanır; yasal bir yükümlülük olması hâlinde yetkili kamu kurum ve kuruluşlarıyla paylaşılabilir.' )
		. $h( '6. Saklama süresi' )
		. $p( 'Verileriniz, talebinizin sonuçlanması ve ilgili mevzuatta öngörülen süreler boyunca saklanır; bu sürelerin sonunda silinir, yok edilir veya anonim hâle getirilir.' )
		. $h( '7. Haklarınız' )
		. $p( 'KVKK’nın 11. maddesi uyarınca; kişisel verilerinizin işlenip işlenmediğini öğrenme, işlenmişse bilgi talep etme, işlenme amacını ve amacına uygun kullanılıp kullanılmadığını öğrenme, yurt içinde veya yurt dışında aktarıldığı üçüncü kişileri bilme, eksik veya yanlış işlenmişse düzeltilmesini, KVKK’nın 7. maddesindeki şartlar çerçevesinde silinmesini veya yok edilmesini ve bu işlemlerin aktarıldığı üçüncü kişilere bildirilmesini isteme, münhasıran otomatik sistemlerle analiz edilmesi sonucu aleyhinize bir sonuç çıkmasına itiraz etme ve kanuna aykırı işlenmesi sebebiyle zarara uğramanız hâlinde zararın giderilmesini talep etme haklarına sahipsiniz.' )
		. $p( 'Bu haklarınıza ilişkin taleplerinizi, kimliğinizi tespit edici bilgilerle birlikte <a href="mailto:' . $mail . '">' . $mail . '</a> adresine e-posta göndererek ya da yukarıdaki adrese yazılı olarak iletebilirsiniz. Talepleriniz en geç 30 gün içinde ücretsiz olarak sonuçlandırılır.' );
}

/* KVKK page = Elementor page (key "kvkk"), installed with the other pages; this only keeps the option in sync */
function rego_create_kvkk_page() {
	$id = rego_find_by_key( 'kvkk' );
	if ( $id ) {
		update_option( 'rego_kvkk_page', (int) $id );
	}
	return $id;
}

function rego_is_legal_page() {
	return is_page() && get_post_meta( get_queried_object_id(), '_rego_legal', true ) && 'elementor_canvas' !== get_page_template_slug( get_queried_object_id() );
}

add_filter( 'rego_is_blog_view', function ( $v ) {
	return $v || rego_is_legal_page();
} );

add_filter( 'template_include', function ( $t ) {
	return rego_is_legal_page() ? REGO_SITE_DIR . 'templates/legal.php' : $t;
}, 99 );

/* footer: link to the KVKK page next to the copyright line */
add_filter( 'rego_template_html', function ( $html, $id ) {
	if ( (int) $id !== (int) rego_footer_id() || false !== strpos( $html, 'rg-kvkk-link' ) ) {
		return $html;
	}
	$link = '<a class="rg-kvkk-link" href="' . esc_url( rego_kvkk_url() ) . '">KVKK Aydınlatma Metni</a>';
	$n    = preg_replace( '/(Tüm hakları saklıdır\.?)/u', '$1 ' . $link, $html, 1, $c );
	return $c ? $n : $html;
}, 10, 2 );

/* ---------------------------------------------------------------- human check: Google reCAPTCHA v2 */
function rego_rc_keys() {
	$s = trim( (string) get_option( 'rego_rc_site', '' ) );
	$k = trim( (string) get_option( 'rego_rc_secret', '' ) );
	return ( $s && $k ) ? array( $s, $k ) : array();
}

/** @return true|string true when the sender passed, otherwise the message to show */
function rego_verify_human( $ip ) {
	if ( empty( $_POST['rg_kvkk'] ) ) {
		return 'Devam etmek için KVKK Aydınlatma Metni onay kutusunu işaretleyin.';
	}
	$keys = rego_rc_keys();
	if ( ! $keys ) {
		return true; // reCAPTCHA keys not entered yet: honeypot + rate limit only
	}
	$tok = isset( $_POST['rg_rc'] ) ? sanitize_text_field( wp_unslash( $_POST['rg_rc'] ) ) : '';
	if ( ! $tok ) {
		return 'Lütfen “Ben robot değilim” kutusunu işaretleyin.';
	}
	$r = wp_remote_post( 'https://www.google.com/recaptcha/api/siteverify', array(
		'timeout' => 10,
		'body'    => array( 'secret' => $keys[1], 'response' => $tok, 'remoteip' => $ip ),
	) );
	if ( is_wp_error( $r ) ) {
		error_log( 'rego reCAPTCHA: ' . $r->get_error_message() );
		return 'Doğrulama şu anda yapılamadı. Lütfen tekrar deneyin ya da bizi arayın: 0850 242 42 63';
	}
	$j = json_decode( wp_remote_retrieve_body( $r ), true );
	return ( $j && ! empty( $j['success'] ) ) ? true : 'Doğrulama başarısız oldu. “Ben robot değilim” kutusunu yeniden işaretleyip tekrar gönderin.';
}
