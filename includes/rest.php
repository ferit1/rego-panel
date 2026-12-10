<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Resource definitions: table, writable fields (with sanitizer), and the capability
 * needed to read and to write. Cookie auth + X-WP-Nonce is enforced by WordPress core.
 */
function rego_resources() {
	$text  = 'rego_text';
	$area  = 'rego_textarea';
	$date  = 'rego_clean_date';
	$int   = 'absint';
	return array(
		'musteri' => array(
			'read'   => 'rego_access',
			'write'  => 'rego_musteri_edit',
			'order'  => 'firma ASC',
			'fields' => array(
				'firma' => $text, 'kisi' => $text, 'hitap' => $text, 'email' => 'sanitize_email', 'tel' => $text,
				'sehir' => $text, 'sektor' => $text, 'notlar' => $area,
				'unvan' => $text, 'vergi_dairesi' => $text, 'vergi_no' => $text, 'adres' => $area,
			),
			'required' => array( 'firma' ),
		),
		'proje' => array(
			'read'   => 'rego_access',
			'write'  => 'rego_proje_edit',
			'order'  => 'id DESC',
			'fields' => array(
				'musteri_id' => $int, 'teklif_id' => $int, 'ad' => $text, 'hizmet' => $text,
				'asama' => 'rego_clean_asama', 'teslim' => $date, 'notlar' => $area,
			),
			'required' => array( 'ad' ),
		),
		'teklif' => array(
			'read'   => 'rego_teklif',
			'write'  => 'rego_teklif',
			'order'  => 'tarih DESC, id DESC',
			'fields' => array(
				'musteri_id' => $int, 'firma' => $text, 'kisi' => $text, 'kisi_email' => $text, 'kisi_tel' => $text,
				'hitap' => $text, 'tarih' => $date, 'gonderen_id' => $int, 'durum' => 'rego_clean_durum',
				'gonderen_ad' => $text, 'gonderen_email' => 'sanitize_email', 'gonderen_tel' => $text,
				'kalemler' => 'rego_clean_kalemler', 'kosullar' => 'rego_clean_kosullar', 'kisiler' => 'rego_clean_teklif_kisiler', 'gorseller' => 'rego_clean_gorseller',
				'ek_baslik' => $text, 'ek_metin' => $area, 'ek_yeni_sayfa' => 'rego_clean_bool', 'toplam_goster' => 'rego_clean_bool', 'kase' => 'rego_clean_bool',
				'belge' => 'rego_clean_belge', 'alici_unvan' => $text, 'alici_vd' => $text, 'alici_vn' => $text, 'alici_adres' => $area, 'gecerlilik' => $int,
			),
			'required' => array( 'firma' ),
		),
		'fatura' => array(
			'read'   => 'rego_fatura',
			'write'  => 'rego_fatura',
			'order'  => 'tarih DESC, id DESC',
			'fields' => array(
				'no' => $text, 'musteri_id' => $int, 'teklif_id' => $int, 'tarih' => $date, 'vade' => $date,
				'tutar' => 'rego_clean_money', 'para' => 'rego_clean_para', 'odendi' => 'rego_clean_bool',
				'odeme_tarihi' => $date, 'notlar' => $area,
			),
			'required' => array( 'musteri_id' ),
		),
		'hareket' => array(
			'read'   => 'rego_kasa',
			'write'  => 'rego_kasa',
			'order'  => 'tarih DESC, id DESC',
			'fields' => array(
				'tur' => 'rego_clean_tur', 'tarih' => $date, 'tutar' => 'rego_clean_money', 'para' => 'rego_clean_para',
				'kategori' => $text, 'aciklama' => $text, 'musteri_id' => $int, 'hesap' => $text,
				'durum' => 'rego_clean_odeme', 'odeme_tarihi' => $date, 'tekrar' => 'rego_clean_tekrar', 'notlar' => $area,
			),
			'required' => array( 'tarih', 'tutar' ),
		),
		'kargo' => array(
			'read'   => 'rego_access',
			'write'  => 'rego_access',
			'order'  => 'id DESC',
			'fields' => array(
				'yon' => 'rego_clean_yon', 'musteri_id' => $int, 'proje_id' => $int, 'karsi' => $text, 'icerik' => $text,
				'kargo_firma' => $text, 'takip_no' => $text, 'tarih' => $date, 'durum' => 'rego_clean_kargo_durum',
				'teslim_tarihi' => $date, 'teslim_yeri' => $text, 'teslim_kisi' => $text, 'ucret' => 'rego_clean_money',
				'odeme' => $text, 'notlar' => $area,
			),
			'required' => array( 'yon' ),
		),
		'insta' => array(
			'read'   => 'rego_access',
			'write'  => 'rego_access',
			'order'  => 'id DESC',
			'fields' => array(
				'ad' => $text, 'insta' => 'rego_clean_insta', 'tel' => $text, 'sehir' => $text, 'arac' => $text,
				'urunler' => 'rego_clean_insta_urun', 'urun_diger' => $text, 'fiyat' => 'rego_clean_money', 'para' => 'rego_clean_para',
				'durum' => 'rego_clean_insta_durum', 'tarih' => $date, 'donus_tarihi' => $date, 'notlar' => $area,
			),
			'required' => array(),
		),
		'saha' => array(
			'read'   => 'rego_access',
			'write'  => 'rego_saha_edit',
			'order'  => 'tarih ASC, saat ASC',
			'fields' => array(
				'tarih' => $date, 'saat' => 'rego_clean_time', 'musteri_id' => $int, 'proje_id' => $int,
				'konum' => $text, 'is_tanimi' => $text, 'ekip' => $text, 'durum' => $text,
			),
			'required' => array( 'tarih', 'is_tanimi' ),
		),
	);
}

/* ---------- sanitizers ---------- */
function rego_clean_date( $v ) {
	$v = rego_text( (string) $v );
	return preg_match( '/^\d{4}-\d{2}-\d{2}$/', $v ) ? $v : null;
}
function rego_clean_time( $v ) {
	$v = rego_text( (string) $v );
	return preg_match( '/^\d{2}:\d{2}$/', $v ) ? $v : '';
}
function rego_clean_bool( $v ) {
	return $v ? 1 : 0;
}
function rego_clean_money( $v ) {
	return round( (float) $v, 2 );
}
function rego_clean_para( $v ) {
	return in_array( $v, array( '₺', '$', '€', '£' ), true ) ? $v : '₺';
}
function rego_clean_yon( $v ) {
	return 'giden' === $v ? 'giden' : 'gelen';
}
function rego_clean_kargo_durum( $v ) {
	return in_array( $v, array( 'bekliyor', 'yolda', 'teslim' ), true ) ? $v : 'bekliyor';
}
function rego_clean_insta_durum( $v ) {
	return in_array( $v, array( 'yeni', 'foto', 'fiyat', 'kabul', 'donus', 'uretim', 'teslim', 'iptal' ), true ) ? $v : 'yeni';
}
function rego_clean_insta_urun( $v ) {
	$ok = array( 'dodik', 'spoiler', 'tampon', 'ic', 'diger' );
	$v  = is_array( $v ) ? $v : explode( ',', (string) $v );
	return implode( ',', array_values( array_intersect( $ok, array_map( 'trim', $v ) ) ) );
}
function rego_clean_insta( $v ) {
	return ltrim( preg_replace( '/\s+/', '', rego_text( $v ) ), '@' );
}
function rego_clean_tur( $v ) {
	return 'gelir' === $v ? 'gelir' : 'gider';
}
function rego_clean_odeme( $v ) {
	return 'bekliyor' === $v ? 'bekliyor' : 'odendi';
}
function rego_clean_tekrar( $v ) {
	return in_array( $v, array( 'aylik', 'yillik' ), true ) ? $v : 'yok';
}
function rego_clean_asama( $v ) {
	return in_array( $v, array( 'bekle', 'onay', 'tarama', 'model', 'teslim' ), true ) ? $v : 'onay';
}
function rego_clean_belge( $v ) {
	return 'proforma' === $v ? 'proforma' : 'teklif';
}
function rego_clean_durum( $v ) {
	return in_array( $v, array( 'taslak', 'gonderildi', 'onaylandi', 'reddedildi', 'faturalandi' ), true ) ? $v : 'taslak';
}
function rego_clean_kalemler( $v ) {
	$out = array();
	foreach ( (array) $v as $k ) {
		if ( ! is_array( $k ) ) {
			continue;
		}
		$ad = rego_textarea( $k['ad'] ?? '' );
		if ( '' === trim( $ad ) ) {
			continue;
		}
		$out[] = array(
			'ad'     => $ad,
			'miktar' => (float) ( $k['miktar'] ?? 1 ),
			'birim'  => rego_text( $k['birim'] ?? 'Adet' ),
			'fiyat'  => round( (float) ( $k['fiyat'] ?? 0 ), 2 ),
			'para'   => rego_clean_para( $k['para'] ?? '₺' ),
			'teslim' => rego_text( $k['teslim'] ?? '' ),
		);
	}
	return wp_json_encode( $out, JSON_UNESCAPED_UNICODE );
}
function rego_clean_kisi( $k ) {
	return array(
		'ad'    => rego_text( $k['ad'] ?? '' ),
		'hitap' => in_array( $k['hitap'] ?? '', array( 'Bey', 'Hanım' ), true ) ? $k['hitap'] : 'Bey',
		'gorev' => rego_text( $k['gorev'] ?? '' ),
		'email' => sanitize_email( $k['email'] ?? '' ),
		'tel'   => rego_text( $k['tel'] ?? '' ),
	);
}
function rego_clean_teklif_kisiler( $v ) {
	$out = array();
	foreach ( (array) $v as $k ) {
		if ( is_array( $k ) ) {
			$c = rego_clean_kisi( $k );
			if ( '' !== $c['ad'] ) {
				$out[] = $c;
			}
		}
	}
	return wp_json_encode( $out, JSON_UNESCAPED_UNICODE );
}

/** Replaces a customer's contact list (keeps ids of rows that stay). */
function rego_kisi_sync( $musteri_id, $list ) {
	global $wpdb;
	$t    = rego_t( 'kisi' );
	$keep = array();
	foreach ( array_values( (array) $list ) as $i => $k ) {
		if ( ! is_array( $k ) ) {
			continue;
		}
		$c = rego_clean_kisi( $k );
		if ( '' === $c['ad'] ) {
			continue;
		}
		$c['sira'] = $i;
		$id        = (int) ( $k['id'] ?? 0 );
		if ( $id && $wpdb->get_var( $wpdb->prepare( "SELECT id FROM $t WHERE id = %d AND musteri_id = %d", $id, $musteri_id ) ) ) { // phpcs:ignore
			$wpdb->update( $t, $c, array( 'id' => $id ) );
		} else {
			$c['musteri_id'] = $musteri_id;
			$c['created_at'] = rego_now();
			$wpdb->insert( $t, $c );
			$id = (int) $wpdb->insert_id;
		}
		$keep[] = $id;
	}
	$existing = $wpdb->get_col( $wpdb->prepare( "SELECT id FROM $t WHERE musteri_id = %d", $musteri_id ) ); // phpcs:ignore
	foreach ( $existing as $id ) {
		if ( ! in_array( (int) $id, $keep, true ) ) {
			$wpdb->delete( $t, array( 'id' => (int) $id ) );
		}
	}
	rego_kisi_ozet( $musteri_id );
}

/** Adds the quote's contacts that the customer does not have yet (matched by name). */
function rego_kisi_ekle_eksik( $musteri_id, $kisiler ) {
	global $wpdb;
	$t = rego_t( 'kisi' );
	$names = array_map( 'mb_strtolower', (array) $wpdb->get_col( $wpdb->prepare( "SELECT ad FROM $t WHERE musteri_id = %d", $musteri_id ) ) ); // phpcs:ignore
	$n     = count( $names );
	foreach ( (array) $kisiler as $k ) {
		if ( '' === $k['ad'] || in_array( mb_strtolower( $k['ad'] ), $names, true ) ) {
			continue;
		}
		$wpdb->insert( $t, $k + array( 'musteri_id' => $musteri_id, 'sira' => $n++, 'created_at' => rego_now() ) );
		$names[] = mb_strtolower( $k['ad'] );
	}
	rego_kisi_ozet( $musteri_id );
}

/** Keeps the customer row's first-contact fields in step with the contact list. */
function rego_kisi_ozet( $musteri_id ) {
	global $wpdb;
	$first = $wpdb->get_row( $wpdb->prepare( 'SELECT ad, hitap FROM ' . rego_t( 'kisi' ) . ' WHERE musteri_id = %d ORDER BY sira, id LIMIT 1', $musteri_id ), ARRAY_A ); // phpcs:ignore
	$wpdb->update( rego_t( 'musteri' ), array( 'kisi' => $first ? $first['ad'] : '', 'hitap' => $first ? $first['hitap'] : 'Bey' ), array( 'id' => $musteri_id ) );
}

function rego_kisi_list( $musteri_id = 0 ) {
	global $wpdb;
	$sql  = 'SELECT * FROM ' . rego_t( 'kisi' ) . ( $musteri_id ? $wpdb->prepare( ' WHERE musteri_id = %d', $musteri_id ) : '' ) . ' ORDER BY musteri_id, sira, id';
	$rows = $wpdb->get_results( $sql, ARRAY_A ); // phpcs:ignore
	foreach ( $rows as &$r ) {
		$r['id']         = (int) $r['id'];
		$r['musteri_id'] = (int) $r['musteri_id'];
	}
	return $rows;
}

/** Quote images: only files the panel uploaded itself (uploads/rego-panel/teklif/…). */
function rego_clean_gorseller( $v ) {
	$base = trailingslashit( wp_upload_dir()['basedir'] );
	$out  = array();
	foreach ( (array) $v as $g ) {
		if ( ! is_array( $g ) ) {
			continue;
		}
		$d = ltrim( str_replace( '\\', '/', (string) ( $g['dosya'] ?? '' ) ), '/' );
		if ( ! preg_match( '#^rego-panel/teklif/[A-Za-z0-9/_\-.]+\.(jpe?g|png)$#', $d ) || false !== strpos( $d, '..' ) || ! is_file( $base . $d ) ) {
			continue;
		}
		$out[] = array( 'dosya' => $d, 'aciklama' => rego_text( $g['aciklama'] ?? '' ) );
	}
	return wp_json_encode( $out, JSON_UNESCAPED_UNICODE );
}

function rego_clean_kosullar( $v ) {
	$out = array();
	foreach ( (array) $v as $k ) {
		if ( ! is_array( $k ) ) {
			continue;
		}
		$b = rego_text( $k['baslik'] ?? '' );
		$m = rego_textarea( $k['metin'] ?? '' );
		if ( '' === $b && '' === trim( $m ) ) {
			continue;
		}
		$out[] = array( 'baslik' => $b, 'metin' => $m );
	}
	return wp_json_encode( $out, JSON_UNESCAPED_UNICODE );
}

/* ---------- routes ---------- */
function rego_panel_register_routes() {
	$ns = 'rego/v1';
	register_rest_route( $ns, '/bootstrap', array(
		'methods' => 'GET', 'callback' => 'rego_api_bootstrap',
		'permission_callback' => function () { return current_user_can( 'rego_access' ); },
	) );
	foreach ( array_keys( rego_resources() ) as $type ) {
		register_rest_route( $ns, "/$type", array(
			'methods' => 'POST', 'callback' => function ( $req ) use ( $type ) { return rego_api_save( $type, 0, $req ); },
			'permission_callback' => function () use ( $type ) { return current_user_can( rego_resources()[ $type ]['write'] ); },
		) );
		register_rest_route( $ns, "/$type/(?P<id>\d+)", array(
			array(
				'methods' => 'PUT,PATCH', 'callback' => function ( $req ) use ( $type ) { return rego_api_save( $type, (int) $req['id'], $req ); },
				'permission_callback' => function () use ( $type ) { return current_user_can( rego_resources()[ $type ]['write'] ); },
			),
			array(
				'methods' => 'DELETE', 'callback' => function ( $req ) use ( $type ) { return rego_api_delete( $type, (int) $req['id'] ); },
				'permission_callback' => function () use ( $type ) { return current_user_can( rego_resources()[ $type ]['write'] ) && current_user_can( 'rego_sil' ); },
			),
		) );
	}
	register_rest_route( $ns, '/teklif/(?P<id>\d+)/kopyala', array(
		'methods' => 'POST', 'callback' => 'rego_api_teklif_kopyala',
		'permission_callback' => function () { return current_user_can( 'rego_teklif' ); },
	) );
	register_rest_route( $ns, '/teklif/(?P<id>\d+)/faturala', array(
		'methods' => 'POST', 'callback' => 'rego_api_teklif_faturala',
		'permission_callback' => function () { return current_user_can( 'rego_teklif' ) && current_user_can( 'rego_fatura' ); },
	) );
	register_rest_route( $ns, '/nonces', array(
		'methods' => 'GET', 'callback' => function () { return array( 'pdf_nonce' => wp_create_nonce( 'rego_teklif_pdf' ) ); },
		'permission_callback' => function () { return current_user_can( 'rego_access' ); },
	) );
	register_rest_route( $ns, '/kase', array(
		array( 'methods' => 'POST', 'callback' => 'rego_api_kase_yukle', 'permission_callback' => function () { return current_user_can( 'rego_ayarlar' ); } ),
		array( 'methods' => 'DELETE', 'callback' => 'rego_api_kase_sil', 'permission_callback' => function () { return current_user_can( 'rego_ayarlar' ); } ),
	) );
	register_rest_route( $ns, '/kase/dondur', array(
		'methods' => 'POST', 'callback' => 'rego_api_kase_dondur', 'permission_callback' => function () { return current_user_can( 'rego_ayarlar' ); },
	) );
	register_rest_route( $ns, '/gorsel', array(
		'methods' => 'POST', 'callback' => 'rego_api_gorsel',
		'permission_callback' => function () { return current_user_can( 'rego_teklif' ); },
	) );
	register_rest_route( $ns, '/ayarlar', array(
		'methods' => 'POST', 'callback' => 'rego_api_ayarlar',
		'permission_callback' => function () { return current_user_can( 'rego_ayarlar' ); },
	) );
	register_rest_route( $ns, '/hazir-kalem', array(
		'methods' => 'POST', 'callback' => 'rego_api_hazir_kalem',
		'permission_callback' => function () { return current_user_can( 'rego_teklif' ); },
	) );
	register_rest_route( $ns, '/sablon', array(
		'methods' => 'POST', 'callback' => 'rego_api_sablon',
		'permission_callback' => function () { return current_user_can( 'rego_teklif' ); },
	) );
	register_rest_route( $ns, '/profil', array(
		'methods' => 'POST', 'callback' => 'rego_api_profil',
		'permission_callback' => function () { return current_user_can( 'rego_access' ); },
	) );
	register_rest_route( $ns, '/kullanici', array(
		'methods' => 'POST', 'callback' => 'rego_api_kullanici',
		'permission_callback' => function () { return current_user_can( 'rego_kullanici' ); },
	) );
	register_rest_route( $ns, '/kullanici/(?P<id>\d+)/bilgi', array(
		'methods' => 'POST', 'callback' => 'rego_api_kullanici_bilgi',
		'permission_callback' => function () { return current_user_can( 'rego_kullanici' ); },
	) );
	register_rest_route( $ns, '/kullanici/(?P<id>\d+)/sifre', array(
		'methods' => 'POST', 'callback' => 'rego_api_kullanici_sifre',
		'permission_callback' => function () { return current_user_can( 'rego_kullanici' ); },
	) );
	register_rest_route( $ns, '/kullanici/(?P<id>\d+)', array(
		'methods' => 'PUT,PATCH', 'callback' => 'rego_api_kullanici_rol',
		'permission_callback' => function () { return current_user_can( 'rego_kullanici' ); },
	) );
}

/** Settings as sent to the browser: the WhatsApp access token never leaves the server. */
function rego_settings_public( $s ) {
	$s['wa_token_var'] = ! empty( $s['wa_token'] );
	$s['wa_token']     = '';
	$s['smtp_sifre_var'] = ! empty( $s['smtp_sifre'] );
	$s['smtp_sifre']     = '';
	$s['kase_url']     = rego_kase_url( $s );
	$s['kase_ozel']    = '' !== rego_kase_ozel( $s );
	return $s;
}

function rego_panel_users() {
	$users  = get_users( array( 'role__in' => array( 'administrator', 'rego_yonetici', 'rego_satis', 'rego_saha' ), 'orderby' => 'display_name', 'fields' => 'all' ) );
	$seen   = array();
	$users  = array_values( array_filter( $users, function ( $u ) use ( &$seen ) {
		if ( isset( $seen[ $u->ID ] ) ) {
			return false;
		}
		$seen[ $u->ID ] = true;
		return true;
	} ) );
	$pasif  = get_users( array( 'meta_key' => 'rego_pasif', 'meta_value' => '1', 'role' => 'subscriber' ) );
	$out    = array_map( 'rego_user_public', $users );
	foreach ( $pasif as $u ) {
		$row        = rego_user_public( $u );
		$row['rol'] = 'pasif';
		$out[]      = $row;
	}
	return $out;
}

function rego_api_bootstrap() {
	global $wpdb;
	$res  = rego_resources();
	$data = array();
	foreach ( $res as $type => $def ) {
		if ( ! current_user_can( $def['read'] ) ) {
			continue;
		}
		$rows          = $wpdb->get_results( 'SELECT * FROM ' . rego_t( $type ) . ' ORDER BY ' . $def['order'], ARRAY_A ); // phpcs:ignore
		$data[ $type ] = array_map( function ( $r ) use ( $type ) { return rego_row( $type, $r ); }, $rows );
	}
	$s = rego_settings();
	if ( ! current_user_can( 'rego_finans' ) ) {
		// Field staff do not see invoice amounts or customer balances.
		unset( $data['fatura'] );
	}
	return array(
		'me'       => rego_user_public( wp_get_current_user() ),
		'caps'     => rego_user_caps(),
		'users'    => rego_panel_users(),
		'settings' => current_user_can( 'rego_teklif' ) || current_user_can( 'rego_ayarlar' ) ? rego_settings_public( $s ) : array(
			'birimler' => $s['birimler'], 'hizmetler' => $s['hizmetler'], 'firma_unvan' => $s['firma_unvan'],
			'kargo_firmalari' => $s['kargo_firmalari'], 'gorevler' => $s['gorevler'],
		),
		'data'     => $data,
		'today'    => rego_today(),
		'pdf_url'  => admin_url( 'admin-post.php?action=rego_teklif_pdf' ),
		'pdf_nonce'=> wp_create_nonce( 'rego_teklif_pdf' ),
		'logout'   => wp_logout_url( rego_panel_url() ),
		'admin'    => current_user_can( 'manage_options' ) ? admin_url() : '',
		'version'  => REGO_PANEL_VERSION,
		'kisi'     => rego_kisi_list(),
		'hatirlatma' => rego_hat_list(),
		'bildirim' => rego_bildirim_payload(),
	);
}

function rego_api_get( $type, $id ) {
	global $wpdb;
	return rego_row( $type, $wpdb->get_row( $wpdb->prepare( 'SELECT * FROM ' . rego_t( $type ) . ' WHERE id = %d', $id ), ARRAY_A ) ); // phpcs:ignore
}

function rego_next_code( $type ) {
	global $wpdb;
	$year = current_time( 'Y' );
	if ( 'teklif' === $type ) {
		$prefix = rego_settings()['teklif_onek'] . '-' . $year . '-';
		$col    = 'no';
	} else {
		$prefix = 'REG-' . substr( $year, 2 ) . '-';
		$col    = 'kod';
	}
	$last = $wpdb->get_var( $wpdb->prepare( "SELECT $col FROM " . rego_t( $type ) . " WHERE $col LIKE %s ORDER BY id DESC LIMIT 1", $wpdb->esc_like( $prefix ) . '%' ) ); // phpcs:ignore
	$n    = $last ? (int) substr( $last, strlen( $prefix ) ) + 1 : 1;
	return $prefix . str_pad( (string) $n, 'teklif' === $type ? 4 : 3, '0', STR_PAD_LEFT );
}

function rego_api_save( $type, $id, WP_REST_Request $req ) {
	global $wpdb;
	$def    = rego_resources()[ $type ];
	$params = $req->get_json_params() ?: $req->get_body_params();
	$row    = array();
	foreach ( $def['fields'] as $f => $clean ) {
		if ( array_key_exists( $f, (array) $params ) ) {
			$row[ $f ] = call_user_func( $clean, $params[ $f ] );
		}
	}

	// Field staff may only move a project through its stages; other project fields stay with the office.
	if ( 'proje' === $type && $id && ! current_user_can( 'rego_finans' ) && ! current_user_can( 'rego_ayarlar' ) ) {
		$row = array_intersect_key( $row, array( 'asama' => 1, 'notlar' => 1 ) );
	}

	if ( 'teklif' === $type && isset( $row['kisiler'] ) ) {
		$ks                = json_decode( $row['kisiler'], true ) ?: array();
		$row['kisi']       = implode( ' / ', array_column( $ks, 'ad' ) );
		$row['kisi_email'] = implode( ' / ', array_filter( array_column( $ks, 'email' ) ) );
		$row['kisi_tel']   = implode( ' / ', array_filter( array_column( $ks, 'tel' ) ) );
	}

	// A quote may name a firm that is not a customer yet: create the customer from the quote's contact.
	if ( 'teklif' === $type && empty( $row['musteri_id'] ) && ! empty( $row['firma'] ) ) {
		$found = $wpdb->get_var( $wpdb->prepare( 'SELECT id FROM ' . rego_t( 'musteri' ) . ' WHERE firma = %s LIMIT 1', $row['firma'] ) ); // phpcs:ignore
		if ( ! $found ) {
			$wpdb->insert( rego_t( 'musteri' ), array(
				'firma' => $row['firma'], 'kisi' => $row['kisi'] ?? '', 'email' => $row['kisi_email'] ?? '',
				'tel' => $row['kisi_tel'] ?? '', 'created_at' => rego_now(), 'created_by' => get_current_user_id(),
			) );
			$found = $wpdb->insert_id;
		}
		$row['musteri_id'] = (int) $found;
	}

	if ( ! $id ) {
		foreach ( $def['required'] as $r ) {
			if ( empty( $row[ $r ] ) ) {
				return new WP_Error( 'rego_eksik', 'Zorunlu alan boş: ' . $r, array( 'status' => 400 ) );
			}
		}
		$row['created_at'] = rego_now();
		if ( in_array( $type, array( 'musteri', 'hareket', 'kargo', 'insta' ), true ) ) {
			$row['created_by'] = get_current_user_id();
		}
		if ( 'hareket' === $type && 'odendi' === ( $row['durum'] ?? 'odendi' ) && empty( $row['odeme_tarihi'] ) ) {
			$row['odeme_tarihi'] = min( $row['tarih'], rego_today() );
		}
		if ( 'teklif' === $type ) {
			$row['no']         = rego_next_code( 'teklif' );
			$row['updated_at'] = rego_now();
			$row['tarih']      = $row['tarih'] ?? rego_today();
			$row['gonderen_id']= $row['gonderen_id'] ?? get_current_user_id();
		}
		if ( 'proje' === $type ) {
			$row['kod'] = rego_next_code( 'proje' );
		}
		if ( 'fatura' === $type ) {
			$row['tarih'] = $row['tarih'] ?? rego_today();
		}
		if ( false === $wpdb->insert( rego_t( $type ), $row ) ) {
			return new WP_Error( 'rego_db', 'Kayıt eklenemedi.', array( 'status' => 500 ) );
		}
		$id = $wpdb->insert_id;
	} else {
		if ( ! rego_api_get( $type, $id ) ) {
			return new WP_Error( 'rego_yok', 'Kayıt bulunamadı.', array( 'status' => 404 ) );
		}
		if ( 'teklif' === $type ) {
			$row['updated_at'] = rego_now();
		}
		if ( 'fatura' === $type && isset( $row['odendi'] ) && $row['odendi'] && empty( $row['odeme_tarihi'] ) ) {
			$row['odeme_tarihi'] = rego_today();
		}
		if ( $row && false === $wpdb->update( rego_t( $type ), $row, array( 'id' => $id ) ) ) {
			return new WP_Error( 'rego_db', 'Kayıt güncellenemedi.', array( 'status' => 500 ) );
		}
	}
	$out = array( 'item' => rego_api_get( $type, $id ) );
	if ( 'hareket' === $type ) {
		$next = rego_hareket_tekrarla( $out['item'] );
		if ( $next ) {
			$out['item']  = rego_api_get( 'hareket', $id );
			$out['extra'] = $next;
		}
	}
	if ( 'musteri' === $type && isset( $params['kisiler'] ) ) {
		rego_kisi_sync( $id, $params['kisiler'] );
		$out['item'] = rego_api_get( 'musteri', $id );
	}
	if ( 'teklif' === $type && ! empty( $out['item']['musteri_id'] ) && ! empty( $out['item']['kisiler'] ) ) {
		rego_kisi_ekle_eksik( $out['item']['musteri_id'], $out['item']['kisiler'] );
	}
	if ( 'musteri' === $type || 'teklif' === $type ) {
		$mid        = 'musteri' === $type ? $id : (int) $out['item']['musteri_id'];
		$out['kisi'] = $mid ? rego_kisi_list( $mid ) : array();
		$out['musteri_id'] = $mid;
	}
	if ( in_array( $type, array( 'saha', 'hareket', 'proje' ), true ) ) {
		$hr = isset( $params['hatirlatma'] ) && is_array( $params['hatirlatma'] ) ? $params['hatirlatma'] : null;
		rego_hat_kaydet_kayit( $type, $out['item'], $hr );
		$out['hatirlatma'] = rego_hat_list();
	}
	if ( 'teklif' === $type ) {
		$out['musteri'] = rego_api_get( 'musteri', $out['item']['musteri_id'] );
	}
	return $out;
}

/** A paid recurring entry opens the next period's pending entry (once). */
function rego_hareket_tekrarla( $h ) {
	global $wpdb;
	if ( ! $h || 'odendi' !== $h['durum'] || 'yok' === $h['tekrar'] || (int) $h['sonraki_id'] ) {
		return null;
	}
	$d = new DateTime( $h['tarih'] );
	$day = (int) $d->format( 'j' );
	$d->modify( 'first day of this month' )->modify( 'aylik' === $h['tekrar'] ? '+1 month' : '+1 year' );
	$d->setDate( (int) $d->format( 'Y' ), (int) $d->format( 'n' ), min( $day, (int) $d->format( 't' ) ) );
	$wpdb->insert( rego_t( 'hareket' ), array(
		'tur' => $h['tur'], 'tarih' => $d->format( 'Y-m-d' ), 'tutar' => $h['tutar'], 'para' => $h['para'],
		'kategori' => $h['kategori'], 'aciklama' => $h['aciklama'], 'musteri_id' => (int) $h['musteri_id'], 'hesap' => $h['hesap'],
		'durum' => 'bekliyor', 'tekrar' => $h['tekrar'], 'created_at' => rego_now(), 'created_by' => get_current_user_id(),
	) );
	$nid = (int) $wpdb->insert_id;
	$wpdb->update( rego_t( 'hareket' ), array( 'sonraki_id' => $nid ), array( 'id' => (int) $h['id'] ) );
	$prev = rego_hat_get_for( 'hareket', (int) $h['id'] );
	if ( $prev && 'ozel' !== $prev['kural'] ) {
		rego_hat_kaydet_kayit( 'hareket', rego_api_get( 'hareket', $nid ), array( 'kural' => $prev['kural'], 'alicilar' => $prev['alicilar'] ) );
	}
	return rego_api_get( 'hareket', $nid );
}

function rego_api_delete( $type, $id ) {
	global $wpdb;
	$wpdb->delete( rego_t( $type ), array( 'id' => $id ) );
	$wpdb->delete( rego_t( 'hatirlatma' ), array( 'kaynak' => $type, 'kaynak_id' => $id, 'durum' => 'bekliyor' ) );
	if ( 'musteri' === $type ) {
		$wpdb->delete( rego_t( 'kisi' ), array( 'musteri_id' => $id ) );
	}
	return array( 'deleted' => $id );
}

function rego_api_teklif_kopyala( WP_REST_Request $req ) {
	global $wpdb;
	$t = $wpdb->get_row( $wpdb->prepare( 'SELECT * FROM ' . rego_t( 'teklif' ) . ' WHERE id = %d', (int) $req['id'] ), ARRAY_A ); // phpcs:ignore
	if ( ! $t ) {
		return new WP_Error( 'rego_yok', 'Teklif bulunamadı.', array( 'status' => 404 ) );
	}
	unset( $t['id'] );
	$t['no']          = rego_next_code( 'teklif' );
	$t['tarih']       = rego_today();
	$t['durum']       = 'taslak';
	$t['gonderen_id'] = get_current_user_id();
	$t['created_at']  = $t['updated_at'] = rego_now();
	if ( 'proforma' === $req->get_param( 'belge' ) ) {
		// "Proforma olarak kopyala": same lines, buyer details from the customer record.
		$t['belge'] = 'proforma';
		$m = $t['musteri_id'] ? $wpdb->get_row( $wpdb->prepare( 'SELECT * FROM ' . rego_t( 'musteri' ) . ' WHERE id = %d', (int) $t['musteri_id'] ), ARRAY_A ) : null; // phpcs:ignore
		if ( $m ) {
			$t['alici_unvan'] = $t['alici_unvan'] ? $t['alici_unvan'] : (string) ( $m['unvan'] ?? '' );
			$t['alici_vd']    = $t['alici_vd'] ? $t['alici_vd'] : (string) ( $m['vergi_dairesi'] ?? '' );
			$t['alici_vn']    = $t['alici_vn'] ? $t['alici_vn'] : (string) ( $m['vergi_no'] ?? '' );
			$t['alici_adres'] = $t['alici_adres'] ? $t['alici_adres'] : (string) ( $m['adres'] ?? '' );
		}
	}
	$wpdb->insert( rego_t( 'teklif' ), $t );
	return array( 'item' => rego_api_get( 'teklif', $wpdb->insert_id ) );
}

/** Records an invoice per currency for an approved quote (KDV added); e-invoicing stays in the separate system. */
function rego_api_teklif_faturala( WP_REST_Request $req ) {
	global $wpdb;
	$t = rego_api_get( 'teklif', (int) $req['id'] );
	if ( ! $t ) {
		return new WP_Error( 'rego_yok', 'Teklif bulunamadı.', array( 'status' => 404 ) );
	}
	$p     = (array) $req->get_json_params();
	$kdv   = isset( $p['kdv'] ) ? (float) $p['kdv'] : 20;
	$vade  = rego_clean_date( $p['vade'] ?? '' ) ?: gmdate( 'Y-m-d', strtotime( rego_today() . ' +15 days' ) );
	$items = array();
	foreach ( $t['toplamlar'] as $para => $tutar ) {
		$wpdb->insert( rego_t( 'fatura' ), array(
			'no' => rego_text( $p['no'] ?? '' ), 'musteri_id' => $t['musteri_id'], 'teklif_id' => $t['id'],
			'tarih' => rego_today(), 'vade' => $vade, 'tutar' => round( $tutar * ( 1 + $kdv / 100 ), 2 ),
			'para' => $para, 'odendi' => 0, 'created_at' => rego_now(),
		) );
		$items[] = rego_api_get( 'fatura', $wpdb->insert_id );
	}
	$wpdb->update( rego_t( 'teklif' ), array( 'durum' => 'faturalandi', 'updated_at' => rego_now() ), array( 'id' => $t['id'] ) );
	return array( 'items' => $items, 'teklif' => rego_api_get( 'teklif', $t['id'] ) );
}

function rego_api_ayarlar( WP_REST_Request $req ) {
	$p = (array) $req->get_json_params();
	$s = rego_settings();
	foreach ( array( 'firma_unvan', 'vergi_no', 'telefon', 'email', 'web', 'teklif_baslik', 'teklif_onek', 'teyit_alt', 'proforma_baslik' ) as $k ) {
		if ( isset( $p[ $k ] ) ) {
			$s[ $k ] = rego_text( $p[ $k ] );
		}
	}
	foreach ( array( 'adres', 'giris_metni', 'kdv_notu', 'teyit_metni', 'proforma_notu', 'banka_bilgileri' ) as $k ) {
		if ( isset( $p[ $k ] ) ) {
			$s[ $k ] = rego_textarea( $p[ $k ] );
		}
	}
	if ( isset( $p['proforma_gecerlilik'] ) ) {
		$s['proforma_gecerlilik'] = max( 0, min( 365, (int) $p['proforma_gecerlilik'] ) );
	}
	foreach ( array( 'birimler', 'hizmetler', 'gider_kategorileri', 'gelir_kategorileri', 'hesaplar', 'gorevler', 'kargo_firmalari' ) as $k ) {
		if ( isset( $p[ $k ] ) ) {
			$s[ $k ] = array_values( array_filter( array_map( 'rego_text', (array) $p[ $k ] ) ) );
		}
	}
	if ( isset( $p['sablonlar'] ) ) {
		$s['sablonlar'] = rego_clean_sablonlar( $p['sablonlar'] );
	}
	if ( isset( $p['kdv_orani'] ) ) {
		$s['kdv_orani'] = max( 0, min( 100, (float) $p['kdv_orani'] ) ) ?: 20;
	}
	if ( isset( $p['hazir_kalemler'] ) ) {
		$s['hazir_kalemler'] = rego_clean_hazir( $p['hazir_kalemler'] );
	}
	if ( isset( $p['hazirlayanlar'] ) ) {
		$h = array();
		foreach ( (array) $p['hazirlayanlar'] as $x ) {
			$ad = rego_text( $x['ad'] ?? '' );
			if ( '' !== $ad ) {
				$h[] = array( 'ad' => $ad, 'email' => sanitize_email( $x['email'] ?? '' ), 'tel' => rego_text( $x['tel'] ?? '' ) );
			}
		}
		$s['hazirlayanlar'] = $h;
	}
	foreach ( array( 'wa_phone_id', 'wa_sablon', 'wa_dil', 'wa_surum' ) as $k ) {
		if ( isset( $p[ $k ] ) ) {
			$s[ $k ] = rego_text( $p[ $k ] );
		}
	}
	if ( isset( $p['wa_aktif'] ) ) {
		$s['wa_aktif'] = empty( $p['wa_aktif'] ) ? 0 : 1;
	}
	if ( ! empty( $p['wa_token'] ) ) {
		$tok = trim( rego_text( $p['wa_token'] ) );
		// Meta access tokens start with "EA"; anything else is usually a browser-autofilled password.
		if ( 0 === strpos( $tok, 'EA' ) && strlen( $tok ) > 40 ) {
			$s['wa_token'] = $tok;
		}
	}
	if ( isset( $s['wa_phone_id'] ) && '' !== $s['wa_phone_id'] && ! ctype_digit( (string) $s['wa_phone_id'] ) ) {
		$s['wa_phone_id'] = '';
	}
	foreach ( array( 'smtp_host', 'smtp_kullanici', 'smtp_guvenlik' ) as $k ) {
		if ( isset( $p[ $k ] ) ) {
			$s[ $k ] = trim( rego_text( $p[ $k ] ) );
		}
	}
	if ( isset( $p['smtp_port'] ) ) {
		$s['smtp_port'] = (int) $p['smtp_port'];
	}
	if ( isset( $p['smtp_aktif'] ) ) {
		$s['smtp_aktif'] = empty( $p['smtp_aktif'] ) ? 0 : 1;
	}
	if ( isset( $p['smtp_sifre'] ) && '' !== (string) $p['smtp_sifre'] ) {
		$s['smtp_sifre'] = (string) $p['smtp_sifre']; // kept as typed: passwords may contain any character
	}
	if ( ! empty( $p['smtp_sifre_sil'] ) ) {
		$s['smtp_sifre'] = '';
	}
	if ( ! empty( $p['wa_token_sil'] ) ) {
		$s['wa_token'] = '';
	}
	update_option( 'rego_panel_settings', $s, false );
	return array( 'settings' => rego_settings_public( $s ) );
}

function rego_clean_hazir( $list ) {
	$out = array();
	foreach ( (array) $list as $k ) {
		if ( ! is_array( $k ) ) {
			continue;
		}
		$ad = rego_textarea( $k['ad'] ?? '' );
		if ( '' === trim( $ad ) ) {
			continue;
		}
		$out[] = array(
			'ad'     => $ad,
			'birim'  => rego_text( $k['birim'] ?? 'Adet' ),
			'fiyat'  => round( (float) ( $k['fiyat'] ?? 0 ), 2 ),
			'para'   => rego_clean_para( $k['para'] ?? '€' ),
			'teslim' => rego_text( $k['teslim'] ?? '' ),
		);
	}
	return $out;
}

/** Adds (or updates by name) one ready-made quote line; open to everyone who writes quotes. */
function rego_api_hazir_kalem( WP_REST_Request $req ) {
	$new = rego_clean_hazir( array( (array) $req->get_json_params() ) );
	if ( ! $new ) {
		return new WP_Error( 'rego_eksik', 'Kalemin adı boş.', array( 'status' => 400 ) );
	}
	$s    = rego_settings();
	$list = array_values( array_filter( (array) $s['hazir_kalemler'], function ( $x ) use ( $new ) {
		return mb_strtolower( trim( $x['ad'] ) ) !== mb_strtolower( trim( $new[0]['ad'] ) );
	} ) );
	$list[]              = $new[0];
	$s['hazir_kalemler'] = $list;
	update_option( 'rego_panel_settings', $s, false );
	return array( 'hazir_kalemler' => $list );
}

function rego_clean_sablonlar( $list ) {
	$out = array();
	foreach ( (array) $list as $sb ) {
		if ( empty( $sb['ad'] ) ) {
			continue;
		}
		$out[] = array(
			'ad'            => rego_text( $sb['ad'] ),
			'kosullar'      => json_decode( rego_clean_kosullar( $sb['kosullar'] ?? array() ), true ),
			'ek_baslik'     => rego_text( $sb['ek_baslik'] ?? '' ),
			'ek_metin'      => rego_textarea( $sb['ek_metin'] ?? '' ),
			'ek_yeni_sayfa' => empty( $sb['ek_yeni_sayfa'] ) ? 0 : 1,
		);
	}
	return $out;
}

/** Saves the terms of a quote as a reusable template (adds or replaces by name). */
function rego_api_sablon( WP_REST_Request $req ) {
	$p   = (array) $req->get_json_params();
	$new = rego_clean_sablonlar( array( $p ) );
	if ( ! $new ) {
		return new WP_Error( 'rego_eksik', 'Şablon adı gerekli.', array( 'status' => 400 ) );
	}
	$s    = rego_settings();
	$list = array_values( array_filter( $s['sablonlar'], function ( $x ) use ( $new ) { return $x['ad'] !== $new[0]['ad']; } ) );
	$list[]         = $new[0];
	$s['sablonlar'] = $list;
	update_option( 'rego_panel_settings', $s, false );
	return array( 'sablonlar' => $list );
}

function rego_api_profil( WP_REST_Request $req ) {
	$p   = (array) $req->get_json_params();
	$uid = get_current_user_id();
	$upd = array( 'ID' => $uid );
	if ( ! empty( $p['ad'] ) ) {
		$upd['display_name'] = rego_text( $p['ad'] );
	}
	if ( ! empty( $p['email'] ) && is_email( $p['email'] ) ) {
		$owner = email_exists( $p['email'] );
		if ( $owner && (int) $owner !== $uid ) {
			return new WP_Error( 'rego_email', 'Bu e-posta başka bir kullanıcıda kayıtlı.', array( 'status' => 400 ) );
		}
		$upd['user_email'] = sanitize_email( $p['email'] );
	}
	if ( ! empty( $p['sifre'] ) ) {
		if ( strlen( $p['sifre'] ) < 8 ) {
			return new WP_Error( 'rego_sifre', 'Şifre en az 8 karakter olmalı.', array( 'status' => 400 ) );
		}
		$upd['user_pass'] = $p['sifre'];
	}
	$r = wp_update_user( $upd );
	if ( is_wp_error( $r ) ) {
		return $r;
	}
	if ( isset( $p['tel'] ) ) {
		update_user_meta( $uid, 'rego_tel', rego_text( $p['tel'] ) );
	}
	if ( ! empty( $p['sifre'] ) ) {
		wp_set_auth_cookie( $uid, true );
	}
	return array( 'me' => rego_user_public( get_user_by( 'id', $uid ) ), 'users' => rego_panel_users() );
}

/** True when the account has no site role beyond the panel roles (so panel managers may change it). */
function rego_panel_only_user( $u ) {
	$roles = array_diff( (array) $u->roles, array( 'rego_yonetici', 'rego_satis', 'rego_saha', 'subscriber' ) );
	return empty( $roles );
}

function rego_api_kullanici( WP_REST_Request $req ) {
	$p     = (array) $req->get_json_params();
	$rol   = in_array( $p['rol'] ?? '', array( 'rego_yonetici', 'rego_satis', 'rego_saha' ), true ) ? $p['rol'] : 'rego_saha';
	$mail  = sanitize_email( $p['email'] ?? '' );
	$ad    = rego_text( $p['ad'] ?? '' );
	$tel   = rego_text( $p['tel'] ?? '' );
	$sifre = (string) ( $p['sifre'] ?? '' );
	if ( ! is_email( $mail ) ) {
		return new WP_Error( 'rego_email', 'Geçerli bir e-posta adresi girin.', array( 'status' => 400 ) );
	}
	if ( '' !== $sifre && strlen( $sifre ) < 8 ) {
		return new WP_Error( 'rego_sifre', 'Şifre en az 8 karakter olmalı.', array( 'status' => 400 ) );
	}

	// The address may already belong to a site user (or to an earlier attempt that stopped half way): give it panel access.
	$existing = email_exists( $mail );
	if ( $existing ) {
		$u = get_user_by( 'id', $existing );
		if ( in_array( 'administrator', (array) $u->roles, true ) ) {
			return new WP_Error( 'rego_email', 'Bu e-posta bir site yöneticisine ait; zaten panele tam erişimi var.', array( 'status' => 400 ) );
		}
		if ( ! rego_panel_only_user( $u ) ) {
			return new WP_Error( 'rego_email', 'Bu e-posta sitede başka bir rolle kayıtlı. Rolünü WordPress yönetiminden değiştirin.', array( 'status' => 400 ) );
		}
		$u->set_role( $rol );
		delete_user_meta( $u->ID, 'rego_pasif' );
		$upd = array( 'ID' => $u->ID );
		if ( $ad ) {
			$upd['display_name'] = $ad;
		}
		if ( '' !== $sifre ) {
			$upd['user_pass'] = $sifre;
		}
		wp_update_user( $upd );
		if ( $tel ) {
			update_user_meta( $u->ID, 'rego_tel', $tel );
		}
		return array( 'users' => rego_panel_users(), 'mesaj' => 'Bu e-posta zaten kayıtlıydı; kullanıcıya panel yetkisi verildi.' . ( '' !== $sifre ? ' Belirlediğiniz şifreyle giriş yapabilir.' : '' ) );
	}

	$login = sanitize_user( strstr( $mail, '@', true ), true );
	$base  = $login ?: 'kullanici';
	$i     = 1;
	while ( username_exists( $login ) ) {
		$login = $base . ( ++$i );
	}
	try {
		$uid = wp_insert_user( array(
			'user_login'   => $login,
			'user_email'   => $mail,
			'display_name' => $ad ?: $login,
			'first_name'   => $ad,
			'user_pass'    => '' !== $sifre ? $sifre : wp_generate_password( 20 ),
			'role'         => $rol,
		) );
	} catch ( \Throwable $e ) {
		$uid = email_exists( $mail );
		if ( ! $uid ) {
			return new WP_Error( 'rego_kullanici', 'Kullanıcı oluşturulamadı: ' . $e->getMessage(), array( 'status' => 500 ) );
		}
	}
	if ( is_wp_error( $uid ) ) {
		return $uid;
	}
	update_user_meta( $uid, 'rego_tel', $tel );
	update_user_meta( $uid, 'show_admin_bar_front', 'false' );

	if ( '' !== $sifre ) {
		return array( 'users' => rego_panel_users(), 'mesaj' => 'Kullanıcı eklendi. Belirlediğiniz şifreyi kendisine iletin.' );
	}
	// Invitation e-mail. Some hosts disable PHP mail(), which makes WordPress throw instead of returning false.
	$sent = false;
	try {
		wp_new_user_notification( $uid, null, 'user' );
		$sent = true;
	} catch ( \Throwable $e ) {
		$sent = false;
	}
	return array(
		'users' => rego_panel_users(),
		'mesaj' => $sent ? 'Kullanıcı eklendi, davet e-postası gönderildi.' : 'Kullanıcı eklendi ancak siteniz e-posta gönderemedi. Kullanıcılar listesinden “Şifre ver” ile şifresini belirleyin.',
	);
}

/** Panel managers can correct another user's display name and phone (site administrators only their own). */
function rego_api_kullanici_bilgi( WP_REST_Request $req ) {
	$uid = (int) $req['id'];
	$p   = (array) $req->get_json_params();
	$u   = get_user_by( 'id', $uid );
	if ( ! $u || ( $uid !== get_current_user_id() && ! rego_panel_only_user( $u ) ) ) {
		return new WP_Error( 'rego_yetki', 'Bu kullanıcının bilgileri panelden değiştirilemez.', array( 'status' => 400 ) );
	}
	$ad = rego_text( $p['ad'] ?? '' );
	if ( '' === $ad ) {
		return new WP_Error( 'rego_eksik', 'Ad soyad gerekli.', array( 'status' => 400 ) );
	}
	wp_update_user( array( 'ID' => $uid, 'display_name' => $ad ) );
	if ( isset( $p['tel'] ) ) {
		update_user_meta( $uid, 'rego_tel', rego_text( $p['tel'] ) );
	}
	return array( 'users' => rego_panel_users(), 'me' => rego_user_public( wp_get_current_user() ) );
}

/** Lets a panel manager set a password for a panel user (useful when the site cannot send e-mail). */
function rego_api_kullanici_sifre( WP_REST_Request $req ) {
	$uid = (int) $req['id'];
	$p   = (array) $req->get_json_params();
	$u   = get_user_by( 'id', $uid );
	if ( ! $u || ( $uid !== get_current_user_id() && ! rego_panel_only_user( $u ) ) ) {
		return new WP_Error( 'rego_yetki', 'Bu kullanıcının şifresi panelden değiştirilemez.', array( 'status' => 400 ) );
	}
	$sifre = (string) ( $p['sifre'] ?? '' );
	if ( strlen( $sifre ) < 8 ) {
		return new WP_Error( 'rego_sifre', 'Şifre en az 8 karakter olmalı.', array( 'status' => 400 ) );
	}
	wp_set_password( $sifre, $uid );
	if ( $uid === get_current_user_id() ) {
		wp_set_auth_cookie( $uid, true );
	}
	return array( 'ok' => true );
}

function rego_api_kullanici_rol( WP_REST_Request $req ) {
	$uid = (int) $req['id'];
	$p   = (array) $req->get_json_params();
	$u   = get_user_by( 'id', $uid );
	if ( ! $u || ! rego_panel_only_user( $u ) ) {
		return new WP_Error( 'rego_yetki', 'Site yöneticilerinin rolü panelden değiştirilemez.', array( 'status' => 400 ) );
	}
	if ( $uid === get_current_user_id() ) {
		return new WP_Error( 'rego_yetki', 'Kendi rolünüzü değiştiremezsiniz.', array( 'status' => 400 ) );
	}
	$rol = $p['rol'] ?? '';
	if ( 'pasif' === $rol ) {
		$u->set_role( 'subscriber' );
		update_user_meta( $uid, 'rego_pasif', '1' );
		WP_Session_Tokens::get_instance( $uid )->destroy_all();
	} elseif ( in_array( $rol, array( 'rego_yonetici', 'rego_satis', 'rego_saha' ), true ) ) {
		$u->set_role( $rol );
		delete_user_meta( $uid, 'rego_pasif' );
	}
	return array( 'users' => rego_panel_users() );
}

/** Uploads one quote image: stored under uploads/rego-panel/teklif, resized to at most 1600 px, saved as JPG or PNG. */
function rego_api_gorsel( WP_REST_Request $req ) {
	$files = $req->get_file_params();
	if ( empty( $files['dosya'] ) || ! empty( $files['dosya']['error'] ) ) {
		return new WP_Error( 'rego_gorsel', 'Dosya alınamadı. Görsel çok büyük olabilir (sunucu sınırı).', array( 'status' => 400 ) );
	}
	require_once ABSPATH . 'wp-admin/includes/file.php';
	$dir = function ( $u ) {
		$sub          = '/rego-panel/teklif' . $u['subdir'];
		$u['path']    = $u['basedir'] . $sub;
		$u['url']     = $u['baseurl'] . $sub;
		$u['subdir']  = $sub;
		return $u;
	};
	add_filter( 'upload_dir', $dir );
	$f = $files['dosya'];
	$f['name'] = strtolower( wp_generate_password( 14, false ) ) . '.' . strtolower( preg_replace( '/[^A-Za-z0-9]/', '', pathinfo( $f['name'], PATHINFO_EXTENSION ) ) );
	$res = wp_handle_upload( $f, array(
		'test_form' => false,
		'mimes'     => array( 'jpg|jpeg|jpe' => 'image/jpeg', 'png' => 'image/png', 'webp' => 'image/webp', 'gif' => 'image/gif' ),
	) );
	remove_filter( 'upload_dir', $dir );
	if ( isset( $res['error'] ) ) {
		return new WP_Error( 'rego_gorsel', 'Görsel yüklenemedi: ' . $res['error'], array( 'status' => 400 ) );
	}
	$path = $res['file'];
	$ed   = wp_get_image_editor( $path );
	if ( ! is_wp_error( $ed ) ) {
		$size = $ed->get_size();
		if ( $size['width'] > 1600 || $size['height'] > 1600 ) {
			$ed->resize( 1600, 1600, false );
		}
		$ext  = strtolower( pathinfo( $path, PATHINFO_EXTENSION ) );
		$to   = in_array( $ext, array( 'png' ), true ) ? $path : preg_replace( '/\.[^.]+$/', '.jpg', $path );
		$ed->set_quality( 82 );
		$saved = $ed->save( $to, 'png' === $ext ? 'image/png' : 'image/jpeg' );
		if ( ! is_wp_error( $saved ) ) {
			if ( $saved['path'] !== $path ) {
				wp_delete_file( $path );
			}
			$path = $saved['path'];
		}
	}
	$ext = strtolower( pathinfo( $path, PATHINFO_EXTENSION ) );
	if ( ! in_array( $ext, array( 'jpg', 'jpeg', 'png' ), true ) ) {
		wp_delete_file( $path );
		return new WP_Error( 'rego_gorsel', 'Bu görsel biçimi PDF için çevrilemedi. JPG ya da PNG yükleyin.', array( 'status' => 400 ) );
	}
	$up   = wp_upload_dir();
	$rel  = ltrim( str_replace( wp_normalize_path( $up['basedir'] ), '', wp_normalize_path( $path ) ), '/' );
	return array( 'dosya' => $rel, 'url' => trailingslashit( $up['baseurl'] ) . $rel, 'aciklama' => '' );
}

/** Company stamp & signature image used at the bottom of quote PDFs (Ayarlar). */
function rego_api_kase_yukle( WP_REST_Request $req ) {
	$files = $req->get_file_params();
	if ( empty( $files['dosya'] ) || ! empty( $files['dosya']['error'] ) || ! is_uploaded_file( $files['dosya']['tmp_name'] ) ) {
		return new WP_Error( 'rego_kase', 'Dosya alınamadı.', array( 'status' => 400 ) );
	}
	if ( ! function_exists( 'imagecreatefromstring' ) ) {
		return new WP_Error( 'rego_kase', 'Sunucuda görsel işleme (GD) yok.', array( 'status' => 500 ) );
	}
	$im = @imagecreatefromstring( file_get_contents( $files['dosya']['tmp_name'] ) );
	if ( ! $im ) {
		return new WP_Error( 'rego_kase', 'Görsel okunamadı. JPG ya da PNG yükleyin.', array( 'status' => 400 ) );
	}
	// Phone photos often carry their rotation only in EXIF.
	if ( function_exists( 'exif_read_data' ) ) {
		$ex = @exif_read_data( $files['dosya']['tmp_name'] );
		$or = is_array( $ex ) ? (int) ( $ex['Orientation'] ?? 1 ) : 1;
		$deg = array( 3 => 180, 6 => -90, 8 => 90 );
		if ( isset( $deg[ $or ] ) ) {
			$im = imagerotate( $im, $deg[ $or ], 0 );
		}
	}
	$out = rego_kase_isle( $im );
	if ( is_wp_error( $out ) ) {
		return $out;
	}
	$up  = wp_upload_dir();
	$dir = trailingslashit( $up['basedir'] ) . 'rego-panel/kase';
	wp_mkdir_p( $dir );
	$s   = rego_settings();
	$eski = rego_kase_ozel( $s );
	$rel = 'rego-panel/kase/kase-' . strtolower( wp_generate_password( 8, false ) ) . '.png';
	if ( ! imagepng( $out, trailingslashit( $up['basedir'] ) . $rel ) ) {
		return new WP_Error( 'rego_kase', 'Görsel kaydedilemedi.', array( 'status' => 500 ) );
	}
	imagedestroy( $out );
	if ( $eski ) {
		wp_delete_file( trailingslashit( $up['basedir'] ) . $eski );
	}
	$s['kase_dosya'] = $rel;
	update_option( 'rego_panel_settings', $s );
	return array( 'kase_url' => rego_kase_url( $s ), 'kase_ozel' => true );
}
function rego_api_kase_sil() {
	$s   = rego_settings();
	$eski = rego_kase_ozel( $s );
	if ( $eski ) {
		wp_delete_file( trailingslashit( wp_upload_dir()['basedir'] ) . $eski );
	}
	$s['kase_dosya'] = '';
	update_option( 'rego_panel_settings', $s );
	return array( 'kase_url' => rego_kase_url( $s ), 'kase_ozel' => false );
}

/**
 * Turns a photo/scan of a stamp (and signature) into a tight, transparent PNG:
 * paper is measured locally (photos are never evenly lit), ink is what is clearly darker or more
 * coloured than the paper around it, and the picture is cropped to the main block of ink
 * (card edges, shadows and specks fall away).
 */
function rego_kase_isle( $im ) {
	$w  = imagesx( $im );
	$h  = imagesy( $im );
	$k  = min( 1, 1400 / max( $w, $h ) );
	$nw = max( 1, (int) round( $w * $k ) );
	$nh = max( 1, (int) round( $h * $k ) );
	$src = imagecreatetruecolor( $nw, $nh );
	imagefill( $src, 0, 0, imagecolorallocate( $src, 255, 255, 255 ) );
	imagecopyresampled( $src, $im, 0, 0, 0, 0, $nw, $nh, $w, $h );
	imagedestroy( $im );
	// Local paper colour: shrink hard, then scale back up (a cheap large blur).
	$bw = max( 2, (int) round( $nw / 24 ) );
	$bh = max( 2, (int) round( $nh / 24 ) );
	$sm = imagecreatetruecolor( $bw, $bh );
	imagecopyresampled( $sm, $src, 0, 0, 0, 0, $bw, $bh, $nw, $nh );
	// Ink pulls the small image darker; lift each cell to the lightest of its neighbours.
	$cells = array();
	for ( $y = 0; $y < $bh; $y++ ) {
		for ( $x = 0; $x < $bw; $x++ ) {
			$cells[ $y ][ $x ] = imagecolorat( $sm, $x, $y );
		}
	}
	for ( $y = 0; $y < $bh; $y++ ) {
		for ( $x = 0; $x < $bw; $x++ ) {
			$best = $cells[ $y ][ $x ];
			$bl   = -1;
			for ( $dy = -1; $dy <= 1; $dy++ ) {
				for ( $dx = -1; $dx <= 1; $dx++ ) {
					if ( isset( $cells[ $y + $dy ][ $x + $dx ] ) ) {
						$c = $cells[ $y + $dy ][ $x + $dx ];
						$l = ( ( $c >> 16 ) & 0xFF ) + ( ( $c >> 8 ) & 0xFF ) + ( $c & 0xFF );
						if ( $l > $bl ) { $bl = $l; $best = $c; }
					}
				}
			}
			imagesetpixel( $sm, $x, $y, $best );
		}
	}
	$bg = imagecreatetruecolor( $nw, $nh );
	imagecopyresampled( $bg, $sm, 0, 0, 0, 0, $nw, $nh, $bw, $bh );
	imagedestroy( $sm );

	$op   = array();
	$colc = array_fill( 0, $nw, 0 );
	for ( $y = 0; $y < $nh; $y++ ) {
		for ( $x = 0; $x < $nw; $x++ ) {
			$c  = imagecolorat( $src, $x, $y );
			$p  = imagecolorat( $bg, $x, $y );
			$r  = ( $c >> 16 ) & 0xFF; $g = ( $c >> 8 ) & 0xFF; $b = $c & 0xFF;
			$pr = ( $p >> 16 ) & 0xFF; $pg = ( $p >> 8 ) & 0xFF; $pb = $p & 0xFF;
			$d  = ( $pr + $pg + $pb - $r - $g - $b ) / 3;
			$sa = ( max( $r, $g, $b ) - min( $r, $g, $b ) ) - ( max( $pr, $pg, $pb ) - min( $pr, $pg, $pb ) );
			$o  = max( min( 1, max( 0, ( $d - 32 ) / 50 ) ), min( 1, max( 0, ( $sa - 22 ) / 40 ) ) );
			$op[ $y * $nw + $x ] = $o;
			if ( $o > 0.5 ) {
				$colc[ $x ]++;
			}
		}
	}
	// Largest block of ink, column-wise first, then row-wise inside those columns.
	$block = function ( $counts, $min, $gap ) {
		$best = null; $cur = null; $last = -1;
		foreach ( $counts as $i => $n ) {
			if ( $n < $min ) {
				continue;
			}
			if ( null === $cur || $i - $last > $gap ) {
				if ( $cur && ( ! $best || $cur[2] > $best[2] ) ) { $best = $cur; }
				$cur = array( $i, $i, 0 );
			}
			$cur[1] = $i; $cur[2] += $n; $last = $i;
		}
		if ( $cur && ( ! $best || $cur[2] > $best[2] ) ) { $best = $cur; }
		return $best;
	};
	$cx = $block( $colc, 2, (int) max( 8, $nw * 0.06 ) );
	if ( ! $cx ) {
		imagedestroy( $src ); imagedestroy( $bg );
		return new WP_Error( 'rego_kase', 'Görselde kaşe ya da imza bulunamadı. Beyaz kâğıt üzerinde, net bir fotoğraf yükleyin.', array( 'status' => 400 ) );
	}
	$rowc = array_fill( 0, $nh, 0 );
	for ( $y = 0; $y < $nh; $y++ ) {
		for ( $x = $cx[0]; $x <= $cx[1]; $x++ ) {
			if ( $op[ $y * $nw + $x ] > 0.5 ) { $rowc[ $y ]++; }
		}
	}
	$cy  = $block( $rowc, 2, (int) max( 8, $nh * 0.06 ) );
	$pad = 8;
	$x0  = max( 0, $cx[0] - $pad ); $x1 = min( $nw - 1, $cx[1] + $pad );
	$y0  = max( 0, $cy[0] - $pad ); $y1 = min( $nh - 1, $cy[1] + $pad );
	$cw  = $x1 - $x0 + 1;
	$ch  = $y1 - $y0 + 1;
	$out = imagecreatetruecolor( $cw, $ch );
	imagealphablending( $out, false );
	imagesavealpha( $out, true );
	for ( $y = 0; $y < $ch; $y++ ) {
		for ( $x = 0; $x < $cw; $x++ ) {
			$o = $op[ ( $y + $y0 ) * $nw + $x + $x0 ];
			if ( $o < 0.04 ) {
				imagesetpixel( $out, $x, $y, imagecolorallocatealpha( $out, 255, 255, 255, 127 ) );
				continue;
			}
			$c = imagecolorat( $src, $x + $x0, $y + $y0 );
			$p = imagecolorat( $bg, $x + $x0, $y + $y0 );
			$rgb = array();
			foreach ( array( 16, 8, 0 ) as $sh ) {
				$v = ( $c >> $sh ) & 0xFF;
				$q = ( $p >> $sh ) & 0xFF;
				// Remove the paper showing through faint ink so edges keep the ink colour.
				$rgb[] = (int) max( 0, min( 255, ( $v - ( 1 - $o ) * $q ) / $o ) );
			}
			imagesetpixel( $out, $x, $y, imagecolorallocatealpha( $out, $rgb[0], $rgb[1], $rgb[2], (int) round( 127 * ( 1 - $o ) ) ) );
		}
	}
	imagedestroy( $src );
	imagedestroy( $bg );
	return $out;
}

/** Rotates the uploaded stamp 90° clockwise (photos taken sideways). */
function rego_api_kase_dondur() {
	$s   = rego_settings();
	$rel = rego_kase_ozel( $s );
	$up  = wp_upload_dir();
	$src = $rel ? trailingslashit( $up['basedir'] ) . $rel : REGO_PANEL_DIR . 'assets/kase.png';
	$im  = @imagecreatefrompng( $src );
	if ( ! $im ) {
		return new WP_Error( 'rego_kase', 'Kaşe görseli açılamadı.', array( 'status' => 500 ) );
	}
	imagealphablending( $im, false );
	imagesavealpha( $im, true );
	$r = imagerotate( $im, -90, imagecolorallocatealpha( $im, 255, 255, 255, 127 ) );
	imagedestroy( $im );
	imagealphablending( $r, false );
	imagesavealpha( $r, true );
	wp_mkdir_p( trailingslashit( $up['basedir'] ) . 'rego-panel/kase' );
	$yeni = 'rego-panel/kase/kase-' . strtolower( wp_generate_password( 8, false ) ) . '.png';
	if ( ! imagepng( $r, trailingslashit( $up['basedir'] ) . $yeni ) ) {
		return new WP_Error( 'rego_kase', 'Görsel kaydedilemedi.', array( 'status' => 500 ) );
	}
	imagedestroy( $r );
	if ( $rel ) {
		wp_delete_file( trailingslashit( $up['basedir'] ) . $rel );
	}
	$s['kase_dosya'] = $yeni;
	update_option( 'rego_panel_settings', $s );
	return array( 'kase_url' => rego_kase_url( $s ), 'kase_ozel' => true );
}
